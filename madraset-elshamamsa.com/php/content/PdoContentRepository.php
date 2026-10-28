<?php
declare(strict_types=1);
namespace MadrasetElShamamsa\Content;
require_once __DIR__.'/ContentRepository.php';
require_once __DIR__.'/ContentSchema.php';

/** MySQL implementation. No DDL, role provisioning, external delivery or legacy writes. */
final class PdoContentRepository implements ContentRepository
{
    public function __construct(private \PDO $db) {}

    private function query(string $sql, array $parameters = []): \PDOStatement
    {
        $statement = $this->db->prepare($sql);
        $statement->execute($parameters);
        return $statement;
    }

    public function ready(): void
    {
        if ($this->db->getAttribute(\PDO::ATTR_DRIVER_NAME) !== 'mysql') throw new ContentException('MySQL content storage required', 503);
        if ((int)$this->query('SELECT version FROM cm_schema WHERE id=1')->fetchColumn() !== 1) throw new ContentException('Content schema unavailable', 503);
        $names = ['BasicInfo','sessions','cm_schema','cm_editorial_accounts','cm_items','cm_revisions','cm_audit','cm_publication_events','cm_delivery_work'];
        $rows = $this->query('SELECT TABLE_NAME,ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('.implode(',', array_fill(0, count($names), '?')).')', $names)->fetchAll(\PDO::FETCH_KEY_PAIR);
        // Windows MySQL may report "basicinfo" when lower_case_table_names=1.
        $rows = array_change_key_case($rows, CASE_LOWER);
        foreach ($names as $name) {
            if (strtolower($rows[strtolower($name)] ?? '') !== 'innodb') throw new ContentException('Transactional content storage unavailable', 503);
        }
    }

    public function transaction(callable $fn): mixed
    {
        if ($this->db->inTransaction()) throw new ContentException('Nested content transaction refused', 503);
        $this->db->beginTransaction();
        try {
            $result = $fn();
            $this->db->commit();
            return $result;
        } catch (\Throwable $error) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $error;
        }
    }

    public function access(int $actor, string $session, bool $lock = false): ?array
    {
        $suffix = $lock ? ' FOR UPDATE' : '';
        // Recheck the real opaque session, even if SessionManager cached its earlier read.
        if (!$this->query('SELECT session_id FROM sessions WHERE session_id=? AND user_id=? AND revoked=0 AND expires_at>NOW()'.$suffix, [$session,$actor])->fetchColumn()) {
            throw new ContentException('Unauthorized', 401);
        }
        // Permission administration must lock/update the same grant row. Teacher roles confer nothing.
        return $this->query('SELECT e.role FROM cm_editorial_accounts e JOIN BasicInfo b ON b.UserID=e.user_id WHERE e.user_id=? AND e.active=1'.$suffix, [$actor])->fetch(\PDO::FETCH_ASSOC) ?: null;
    }

    public function listItems(string $after, int $limit): array
    {
        $limit = max(1, min($limit, 25));
        $rows = $this->query('SELECT i.*,r.title,r.status FROM cm_items i JOIN cm_revisions r ON r.item_id=i.id AND r.id=i.head_revision_id WHERE i.id>? ORDER BY i.id LIMIT '.$limit, [$after])->fetchAll(\PDO::FETCH_ASSOC);
        return array_map([$this,'itemTypes'], $rows);
    }

    public function item(string $id, bool $lock = false): ?array
    {
        $row = $this->query('SELECT id,type,url,legacy_system,legacy_id,version,head_revision_id,published_revision_id,created_at,updated_at FROM cm_items WHERE id=?'.($lock ? ' FOR UPDATE' : ''), [$id])->fetch(\PDO::FETCH_ASSOC);
        return $row ? $this->itemTypes($row) : null;
    }

    private function itemTypes(array $row): array
    {
        unset($row['url_hash']);
        foreach (['legacy_id','version','head_revision_id','published_revision_id'] as $key) {
            $row[$key] = $row[$key] === null ? null : (int)$row[$key];
        }
        return $row;
    }

    public function revision(string $item, int $id): ?array
    {
        $row = $this->query('SELECT * FROM cm_revisions WHERE item_id=? AND id=?', [$item,$id])->fetch(\PDO::FETCH_ASSOC);
        if (!$row) return null;
        $document = json_decode($row['document_json'], true, 64, JSON_THROW_ON_ERROR);
        if (!is_array($document) || !hash_equals($row['content_hash'], ContentSchema::fingerprint($document))) throw new ContentException('Content integrity check failed', 503);
        ContentSchema::validate($document);
        if ($document['id'] !== $item) throw new ContentException('Content identity check failed', 503);
        unset($row['document_json']);
        $row['document'] = $document;
        foreach (['id','author_id','submitted_by','approved_by','restored_from'] as $key) $row[$key] = $row[$key] === null ? null : (int)$row[$key];
        return $row;
    }

    public function history(string $item): array
    {
        return $this->query('SELECT id,title,status,author_id,submitted_by,approved_by,restored_from,created_at,submitted_at,approved_at,content_hash FROM cm_revisions WHERE item_id=? ORDER BY id DESC LIMIT 25', [$item])->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function auditTrail(string $item): array
    {
        $rows = $this->query('SELECT id,actor_id,action,revision_id,details_json,created_at FROM cm_audit WHERE item_id=? ORDER BY id DESC LIMIT 25', [$item])->fetchAll(\PDO::FETCH_ASSOC);
        foreach ($rows as &$row) {
            $row['details'] = json_decode($row['details_json'], true, 16, JSON_THROW_ON_ERROR);
            unset($row['details_json']);
        }
        unset($row);
        return $rows;
    }

    public function deliveries(string $item): array
    {
        return $this->query('SELECT e.id AS event_id,e.revision_id,e.generation,w.destination,w.status,w.attempts,w.next_attempt_at,w.lease_until FROM cm_publication_events e JOIN cm_delivery_work w ON w.event_id=e.id WHERE e.item_id=? ORDER BY e.id DESC,w.destination LIMIT 30', [$item])->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function createItem(array $document): void
    {
        $path = parse_url($document['url'], PHP_URL_PATH) ?: '/';
        $this->query('INSERT INTO cm_items (id,type,url,url_hash,legacy_system,legacy_id,version,created_at,updated_at) VALUES (?,?,?,?,?,?,0,UTC_TIMESTAMP(),UTC_TIMESTAMP())', [$document['id'],$document['type'],$document['url'],hash('sha256',$path),$document['legacy']['system'],$document['legacy']['id']]);
    }

    public function insertRevision(array $document, int $actor, ?int $restoredFrom = null): int
    {
        $this->query("INSERT INTO cm_revisions (item_id,title,document_json,content_hash,status,author_id,restored_from,created_at) VALUES (?,?,?,?,'draft',?,?,UTC_TIMESTAMP())", [$document['id'],$document['title'],json_encode($document, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),ContentSchema::fingerprint($document),$actor,$restoredFrom]);
        return (int)$this->db->lastInsertId();
    }

    public function setHead(string $item, int $revision): void
    {
        $this->query('UPDATE cm_items SET head_revision_id=?,version=version+1,updated_at=UTC_TIMESTAMP() WHERE id=?', [$revision,$item]);
    }

    public function setSubmitted(int $id, int $actor): void
    {
        $this->query("UPDATE cm_revisions SET status='submitted',submitted_by=?,submitted_at=UTC_TIMESTAMP() WHERE id=? AND status='draft'", [$actor,$id]);
    }

    public function setApproved(int $id, int $actor): void
    {
        $this->query("UPDATE cm_revisions SET status='approved',approved_by=?,approved_at=UTC_TIMESTAMP() WHERE id=? AND status='submitted'", [$actor,$id]);
    }

    public function bumpVersion(string $item): void
    {
        $this->query('UPDATE cm_items SET version=version+1,updated_at=UTC_TIMESTAMP() WHERE id=?', [$item]);
    }

    public function recordPublication(string $item, int $revision, int $generation): int
    {
        $updated = $this->query('UPDATE cm_items SET published_revision_id=?,version=version+1,updated_at=UTC_TIMESTAMP() WHERE id=? AND head_revision_id=? AND version=?', [$revision,$item,$revision,$generation-1]);
        if ($updated->rowCount() !== 1) throw new ContentException('Publication conflict', 409);
        $this->query("INSERT INTO cm_publication_events (item_id,revision_id,generation,event_type,created_at) VALUES (?,?,?,'publish',UTC_TIMESTAMP())", [$item,$revision,$generation]);
        $event = (int)$this->db->lastInsertId();
        foreach (['git','algolia','ask_zico'] as $destination) {
            $this->query("INSERT INTO cm_delivery_work (event_id,destination,status,attempts,next_attempt_at) VALUES (?,?,'pending',0,UTC_TIMESTAMP())", [$event,$destination]);
        }
        return $event;
    }

    public function appendAudit(int $actor, string $action, string $item, int $revision, array $details): void
    {
        $this->query('INSERT INTO cm_audit (actor_id,action,item_id,revision_id,details_json,created_at) VALUES (?,?,?,?,?,UTC_TIMESTAMP())', [$actor,$action,$item,$revision,json_encode($details, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)]);
    }
}

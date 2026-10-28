<?php
declare(strict_types=1);
namespace MadrasetElShamamsa\Content;
require_once __DIR__.'/ContentRepository.php';
require_once __DIR__.'/ContentAuthorization.php';

/** All mutation checks and audit writes share the repository's transaction. */
final class ContentWorkflow
{
    public function __construct(private ContentRepository $repository, private int $actor, private string $session)
    {
        ContentSchema::number($actor);
        if ($session === '' || strlen($session) > 64) throw new ContentException('Unauthorized', 401);
    }

    private function role(bool $lock = false): string
    {
        return ContentAuthorization::role($this->repository->access($this->actor, $this->session, $lock));
    }

    public function listing(string $after = ''): array
    {
        if ($after !== '') ContentSchema::id($after);
        $role = $this->role();
        return ['role'=>$role, 'items'=>$this->repository->listItems($after, 25)];
    }

    public function read(string $id, ?int $revision = null): array
    {
        ContentSchema::id($id);
        if ($revision !== null) ContentSchema::number($revision);
        $this->role();
        $item = $this->repository->item($id);
        if (!$item) throw new ContentException('Content not found', 404);
        $result = $this->view($item, $revision);
        $result['history'] = $this->repository->history($id);
        $result['audit'] = $this->repository->auditTrail($id);
        $result['delivery'] = $this->repository->deliveries($id);
        return $result;
    }

    public function save(array $document, int $expectedVersion): array
    {
        ContentSchema::validate($document);
        ContentSchema::number($expectedVersion, true);
        return $this->repository->transaction(function () use ($document, $expectedVersion): array {
            $this->role(true);
            $item = $this->repository->item($document['id'], true);
            $action = 'save';
            if (!$item) {
                if ($expectedVersion !== 0) throw new ContentException('Content version conflict', 409);
                $this->repository->createItem($document);
                $action = 'create';
            } else {
                $this->version($item, $expectedVersion);
                if ($item['type'] !== $document['type'] || $item['url'] !== $document['url']
                    || $item['legacy_system'] !== $document['legacy']['system'] || (int)$item['legacy_id'] !== $document['legacy']['id']) {
                    throw new ContentException('Identity and legacy mappings cannot change through draft edits', 409);
                }
            }
            $revision = $this->repository->insertRevision($document, $this->actor);
            $this->repository->setHead($document['id'], $revision);
            $this->repository->appendAudit($this->actor, $action, $document['id'], $revision, ['expectedVersion'=>$expectedVersion]);
            return $this->view($this->repository->item($document['id']));
        });
    }

    public function transition(string $action, string $id, int $revisionId, int $expectedVersion, ?string $overrideReason = null): array
    {
        if (!in_array($action, ['submit','approve','publish','restore'], true)) {
            throw new ContentException('Unsupported transition; withdrawal is not available', 422);
        }
        ContentSchema::id($id); ContentSchema::number($revisionId); ContentSchema::number($expectedVersion);
        if ($overrideReason !== null && $action !== 'approve') throw new ContentException('Override applies only to approval', 422);
        return $this->repository->transaction(function () use ($action, $id, $revisionId, $expectedVersion, $overrideReason): array {
            $role = $this->role(true);
            $item = $this->repository->item($id, true);
            if (!$item) throw new ContentException('Content not found', 404);
            $revision = $this->repository->revision($id, $revisionId);
            if (!$revision) throw new ContentException('Revision not found', 404);
            if ($action === 'publish') {
                ContentAuthorization::publisher($role);
                // A retry of the already active head cannot enqueue duplicate work.
                if ((int)$item['head_revision_id'] === $revisionId && (int)$item['published_revision_id'] === $revisionId) {
                    return $this->view($item) + ['changed'=>false];
                }
            }
            $this->version($item, $expectedVersion);
            if ($action !== 'restore' && (int)$item['head_revision_id'] !== $revisionId) throw new ContentException('Revision is no longer the editing head', 409);
            $details = ['expectedVersion'=>$expectedVersion];
            switch ($action) {
                case 'restore':
                    ContentSchema::validate($revision['document']);
                    $details['restoredFrom'] = $revisionId;
                    $revisionId = $this->repository->insertRevision($revision['document'], $this->actor, $revisionId);
                    $this->repository->setHead($id, $revisionId);
                    break;
                case 'submit':
                    if ($revision['status'] !== 'draft') throw new ContentException('Draft revision required', 409);
                    $this->repository->setSubmitted($revisionId, $this->actor);
                    $this->repository->bumpVersion($id);
                    break;
                case 'approve':
                    ContentAuthorization::publisher($role);
                    if ($revision['status'] !== 'submitted') throw new ContentException('Submitted revision required', 409);
                    ContentAuthorization::approve($role, $this->actor, $revision, $overrideReason);
                    $this->repository->setApproved($revisionId, $this->actor);
                    $this->repository->bumpVersion($id);
                    if ($overrideReason !== null) $details['overrideReason'] = $overrideReason;
                    break;
                case 'publish':
                    if ($revision['status'] !== 'approved') throw new ContentException('Approved revision required', 409);
                    ContentSchema::validate($revision['document']);
                    $details['eventId'] = $this->repository->recordPublication($id, $revisionId, (int)$item['version'] + 1);
                    break;
            }
            $this->repository->appendAudit($this->actor, $action, $id, $revisionId, $details);
            return $this->view($this->repository->item($id)) + ['changed'=>true];
        });
    }

    private function version(array $item, int $expected): void
    {
        if ((int)$item['version'] !== $expected) throw new ContentException('Content version conflict; reload before retrying', 409);
        if ($expected >= 2147483647) throw new ContentException('Content version limit reached', 409);
    }

    private function view(array $item, ?int $revision = null): array
    {
        $row = $this->repository->revision($item['id'], $revision ?? (int)$item['head_revision_id']);
        if (!$row) throw new ContentException('Revision not found', 404);
        return ['item'=>$item, 'revision'=>$row];
    }
}

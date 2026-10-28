<?php
declare(strict_types=1);
namespace MadrasetElShamamsa\Content;

interface ContentRepository
{
    public function ready(): void;
    public function transaction(callable $fn): mixed;
    /** Revalidate session/account and optionally lock session and editorial grant. */
    public function access(int $actor, string $session, bool $lock = false): ?array;
    public function listItems(string $after, int $limit): array;
    public function item(string $id, bool $lock = false): ?array;
    public function revision(string $item, int $id): ?array;
    public function history(string $item): array;
    public function auditTrail(string $item): array;
    public function deliveries(string $item): array;
    public function createItem(array $document): void;
    public function insertRevision(array $document, int $actor, ?int $restoredFrom = null): int;
    public function setHead(string $item, int $revision): void;
    public function setSubmitted(int $id, int $actor): void;
    public function setApproved(int $id, int $actor): void;
    public function bumpVersion(string $item): void;
    public function recordPublication(string $item, int $revision, int $generation): int;
    public function appendAudit(int $actor, string $action, string $item, int $revision, array $details): void;
}

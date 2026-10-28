<?php
declare(strict_types=1);
namespace MadrasetElShamamsa\Content;
require_once __DIR__.'/ContentException.php';
require_once __DIR__.'/ContentSchema.php';

final class ContentAuthorization
{
    public static function role(?array $grant): string
    {
        if (!$grant || !in_array($grant['role'] ?? null, ['editor','publisher','administrator'], true)) {
            throw new ContentException('Editorial access required', 403);
        }
        return $grant['role'];
    }

    public static function publisher(string $role): void
    {
        if (!in_array($role, ['publisher','administrator'], true)) throw new ContentException('Publishing permission required', 403);
    }

    /** Overrides only self-approval, never submission, validation or stale-version checks. */
    public static function approve(string $role, int $actor, array $revision, ?string $reason): void
    {
        self::publisher($role);
        $self = $actor === (int)$revision['author_id'] || $actor === (int)$revision['submitted_by'];
        if ($reason !== null) {
            ContentSchema::text($reason, 2000, true);
            if (strlen(trim($reason)) < 10) throw new ContentException('Override reason must be at least 10 bytes', 422);
            if ($role !== 'administrator') throw new ContentException('Administrator override required', 403);
        }
        if ($self && ($role !== 'administrator' || $reason === null)) {
            throw new ContentException('Self-approval requires an explicit administrator override', 403);
        }
    }
}

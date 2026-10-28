<?php
declare(strict_types=1);
namespace MadrasetElShamamsa\Content;

final class ContentConfiguration
{
    public const MAX_REQUEST_BYTES = 1100000;

    /** Intentionally opt-in; no fallback to a demo identity or local file store. */
    public static function enabled(): bool
    {
        return getenv('CONTENT_FOUNDATION_ENABLED') === '1';
    }
}

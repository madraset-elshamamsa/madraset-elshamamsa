<?php
declare(strict_types=1);
namespace MadrasetElShamamsa\Content;
require_once __DIR__.'/ContentException.php';

/** Application-owned semantic documents. Validation never upgrades or rewrites text. */
final class ContentSchema
{
    public const TONES = ['info','warning','danger','primary','success'];

    public static function videoUrl(mixed $value): string
    {
        self::url($value);
        $parts = parse_url($value);
        if ($parts === false || ($parts['scheme'] ?? '') !== 'https'
            || !in_array($parts['host'] ?? '', ['www.youtube.com','youtube.com'], true)
            || isset($parts['port']) || isset($parts['fragment'])
            || !preg_match('~^/embed/[A-Za-z0-9_-]{11}$~D', $parts['path'] ?? '')) {
            self::invalid('HTTPS YouTube embed URL required');
        }
        return $value;
    }
    /** MySQL JSON may reorder object keys. Lists and UTF-8 bytes remain significant. */
    public static function fingerprint(array $document): string
    {
        $sort = static function (mixed $value) use (&$sort): mixed {
            if (!is_array($value)) return $value;
            if (!array_is_list($value)) ksort($value, SORT_STRING);
            foreach ($value as $key => $child) $value[$key] = $sort($child);
            return $value;
        };
        return hash('sha256', json_encode($sort($document), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
    }

    private static function invalid(string $message): never
    {
        throw new ContentException($message, 422);
    }

    public static function fields(array $value, array $required, array $optional = []): void
    {
        foreach ($required as $key) {
            if (!array_key_exists($key, $value)) self::invalid('Missing field: '.$key);
        }
        foreach ($value as $key => $_) {
            if (!in_array($key, $required, true) && !in_array($key, $optional, true)) {
                self::invalid('Unsupported field: '.$key);
            }
        }
    }

    public static function text(mixed $value, int $max = 100000, bool $nonempty = false): string
    {
        if (!is_string($value) || strlen($value) > $max || preg_match('//u', $value) !== 1
            || preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $value)
            || ($nonempty && trim($value) === '')) self::invalid('Invalid UTF-8 text');
        return $value;
    }

    public static function id(mixed $value): string
    {
        if (!is_string($value) || !preg_match('/^[a-z][a-z0-9-]{0,79}$/D', $value)) {
            self::invalid('Invalid content or block identity');
        }
        return $value;
    }

    public static function number(mixed $value, bool $zero = false): int
    {
        if (!is_int($value) || $value < ($zero ? 0 : 1) || $value > 2147483647) {
            self::invalid('Invalid integer');
        }
        return $value;
    }

    public static function url(mixed $value): string
    {
        self::text($value, 2048, true);
        if (preg_match('/[\s<>"\\\\]/u', $value) || preg_match('/%(?:0[0-9a-f]|1[0-9a-f]|7f|5c)/i', $value)) {
            self::invalid('Unsafe URL');
        }
        if (str_starts_with($value, '/') && !str_starts_with($value, '//')) return $value;
        if (preg_match('/^#[a-z][a-z0-9-]{0,79}$/D', $value)) return $value;
        $parts = parse_url($value);
        if ($parts !== false && filter_var($value, FILTER_VALIDATE_URL)
            && strtolower($parts['scheme'] ?? '') === 'https' && !isset($parts['user']) && !isset($parts['pass'])) return $value;
        self::invalid('HTTPS, local path or block anchor required');
    }

    public static function validate(array $document): array
    {
        self::fields($document, ['schemaVersion','id','type','title','url','legacy','metadata','blocks']);
        if (!in_array($document['schemaVersion'], [1,2], true) || !in_array($document['type'], ['article','hymn'], true)) {
            self::invalid('Unsupported content schema or type');
        }
        $version = $document['schemaVersion'];
        self::id($document['id']);
        self::text($document['title'], 500, true);
        self::url($document['url']);
        $url = parse_url($document['url']);
        if ($url === false || isset($url['fragment']) || isset($url['query'])
            || (!str_starts_with($document['url'], '/') && !in_array(strtolower($url['host'] ?? ''), ['madraset-elshamamsa.com','www.madraset-elshamamsa.com'], true))) {
            self::invalid('Canonical URL must identify a website page');
        }
        if (!is_array($document['legacy'])) self::invalid('Legacy mapping required');
        self::fields($document['legacy'], ['system','id']);
        if ($document['legacy']['system'] !== ($document['type'] === 'hymn' ? 'al7an' : 'wa3za')) {
            self::invalid('Unsupported legacy mapping for this type');
        }
        self::number($document['legacy']['id']);
        if (!is_array($document['metadata'])) self::invalid('Metadata required');
        self::fields($document['metadata'], ['library','source','keywords'], $version === 1
            ? ['authors','topics'] : ['authors','topics','speakers','summary','imageUrl','sourceDate']);
        self::text($document['metadata']['library'], 200, true);
        self::text($document['metadata']['source'], 4000);
        foreach (['keywords','authors','topics','speakers'] as $key) {
            if (!array_key_exists($key, $document['metadata'])) continue;
            $values = $document['metadata'][$key];
            if (!is_array($values) || !array_is_list($values) || count($values) > 50) self::invalid('Invalid metadata list');
            foreach ($values as $value) self::text($value, $version === 2 && $key === 'keywords' ? 4000 : 200, true);
        }
        if ($version === 2) {
            if (array_key_exists('summary', $document['metadata'])) self::text($document['metadata']['summary'], 4000);
            if (array_key_exists('imageUrl', $document['metadata'])) {
                self::url($document['metadata']['imageUrl']);
                if (str_starts_with($document['metadata']['imageUrl'], '#')) self::invalid('Image URL required');
            }
            if (array_key_exists('sourceDate', $document['metadata'])) {
                $date = self::text($document['metadata']['sourceDate'], 10, true);
                $parsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);
                if (!$parsed || $parsed->format('Y-m-d') !== $date) self::invalid('Source date must be a valid YYYY-MM-DD date');
            }
        }
        $blocks = $document['blocks'];
        if (!is_array($blocks) || !array_is_list($blocks) || count($blocks) < 1 || count($blocks) > 500) {
            self::invalid('Between 1 and 500 blocks required');
        }
        $seen = []; $nodes = 0; $passages = 0;
        foreach ($blocks as $block) {
            if (!is_array($block)) self::invalid('Invalid block');
            self::id($block['id'] ?? null);
            if (isset($seen[$block['id']])) self::invalid('Duplicate block anchor');
            $seen[$block['id']] = true;
            switch ($block['type'] ?? null) {
                case 'heading':
                    self::fields($block, ['id','type','level','text']);
                    if (!in_array($block['level'], [2,3], true)) self::invalid('Heading level must be 2 or 3');
                    self::text($block['text'], 1000, true);
                    break;
                case 'prose':
                    self::fields($block, ['id','type','content']);
                    self::node($block['content'], 'root', 0, $nodes, $version);
                    break;
                case 'callout':
                    if ($version === 1) {
                        self::fields($block, ['id','type','tone','text']);
                        if (!in_array($block['tone'], ['info','warning'], true)) self::invalid('Unsupported callout');
                        self::text($block['text']);
                    } else {
                        self::fields($block, ['id','type','tone','presentation','content']);
                        if (!in_array($block['tone'], self::TONES, true)
                            || !in_array($block['presentation'], ['note','alert'], true)) self::invalid('Unsupported callout');
                        self::node($block['content'], 'root', 0, $nodes, $version);
                    }
                    break;
                case 'media':
                    self::fields($block, ['id','type','kind','url','alt']);
                    if (!in_array($block['kind'], $version === 1 ? ['image','audio'] : ['image','audio','video'], true)) self::invalid('Unsupported media');
                    self::url($block['url']);
                    if (str_starts_with($block['url'], '#')) self::invalid('Media URL required');
                    if ($block['kind'] === 'video') self::videoUrl($block['url']);
                    self::text($block['alt'], 2000, true);
                    break;
                case 'passage':
                    if ($document['type'] !== 'hymn') self::invalid('Passages belong to hymns');
                    self::fields($block, ['id','type','arabic','coptic','pronunciation','sourceEncoding'], ['translations']);
                    foreach (['arabic','coptic','pronunciation'] as $key) self::text($block[$key]);
                    if ($block['arabic'] === '' && $block['coptic'] === '' && $block['pronunciation'] === '') self::invalid('Empty passage');
                    self::text($block['sourceEncoding'], 100, true);
                    if (array_key_exists('translations', $block)) {
                        if (!is_array($block['translations']) || !array_is_list($block['translations']) || count($block['translations']) > 20) self::invalid('Invalid translations');
                        $languages = [];
                        foreach ($block['translations'] as $translation) {
                            if (!is_array($translation)) self::invalid('Invalid translation');
                            self::fields($translation, ['language','text']);
                            if (!is_string($translation['language']) || !preg_match('/^[a-z]{2,3}(?:-[A-Za-z0-9]{2,8})*$/D', $translation['language']) || isset($languages[strtolower($translation['language'])])) self::invalid('Invalid or duplicate translation language');
                            $languages[strtolower($translation['language'])] = true;
                            self::text($translation['text']);
                        }
                    }
                    $passages++;
                    break;
                default: self::invalid('Unsupported block type');
            }
        }
        if ($document['type'] === 'hymn' && $passages === 0) self::invalid('Hymn requires an aligned passage');
        if (strlen(json_encode($document, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)) > 1000000) self::invalid('Document too large');
        return $document;
    }

    private static function node(mixed $node, string $parent, int $depth, int &$count, int $version): void
    {
        if (!is_array($node) || $depth > 12 || ++$count > 20000) self::invalid('Prose structure limit');
        $allowed = match ($parent) {
            'root' => ['doc'],
            'doc' => ['paragraph','heading','bulletList','orderedList','blockquote','horizontalRule'],
            'paragraph','heading' => ['text','hardBreak'],
            'bulletList','orderedList' => ['listItem'],
            'listItem','blockquote' => ['paragraph','bulletList','orderedList','blockquote'],
            default => [],
        };
        $type = $node['type'] ?? null;
        if (!in_array($type, $allowed, true)) self::invalid('Unsupported prose node');
        if ($type === 'text') {
            self::fields($node, ['type','text'], ['marks']);
            self::text($node['text']);
            if (array_key_exists('marks', $node)) {
                if (!is_array($node['marks']) || !array_is_list($node['marks']) || count($node['marks']) > ($version === 1 ? 3 : 4)) self::invalid('Invalid text marks');
                $marks = [];
                foreach ($node['marks'] as $mark) {
                    if (!is_array($mark) || !in_array($mark['type'] ?? null, $version === 1 ? ['bold','italic','link'] : ['bold','italic','link','emphasis'], true) || isset($marks[$mark['type']])) self::invalid('Unsupported or duplicate mark');
                    $marks[$mark['type']] = true;
                    self::fields($mark, in_array($mark['type'], ['link','emphasis'], true) ? ['type','attrs'] : ['type']);
                    if ($mark['type'] === 'emphasis') {
                        if (!is_array($mark['attrs'])) self::invalid('Emphasis attributes required');
                        self::fields($mark['attrs'], ['tone']);
                        if (!in_array($mark['attrs']['tone'], self::TONES, true)) self::invalid('Unsupported emphasis tone');
                    }
                    if ($mark['type'] === 'link') {
                        if (!is_array($mark['attrs'])) self::invalid('Link attributes required');
                        self::fields($mark['attrs'], ['href']); self::url($mark['attrs']['href']);
                    }
                }
            }
            return;
        }
        if (in_array($type, ['hardBreak','horizontalRule'], true)) {
            self::fields($node, ['type']); return;
        }
        self::fields($node, ['type','content'], in_array($type, ['heading','orderedList'], true) ? ['attrs'] : []);
        if ($type === 'heading' || array_key_exists('attrs', $node)) {
            if (!is_array($node['attrs'] ?? null)) self::invalid('Prose attributes required');
            self::fields($node['attrs'], [$type === 'heading' ? 'level' : 'start']);
            if ($type === 'heading' && !in_array($node['attrs']['level'], [2,3], true)) self::invalid('Invalid heading level');
            if ($type === 'orderedList') self::number($node['attrs']['start']);
        }
        if (!is_array($node['content']) || !array_is_list($node['content'])) self::invalid('Prose children required');
        if (in_array($type, ['doc','bulletList','orderedList','listItem','blockquote'], true) && !$node['content']) self::invalid('Empty prose container');
        foreach ($node['content'] as $child) self::node($child, $type, $depth + 1, $count, $version);
    }
}

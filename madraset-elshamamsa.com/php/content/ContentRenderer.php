<?php
declare(strict_types=1);
namespace MadrasetElShamamsa\Content;
require_once __DIR__.'/ContentSchema.php';

/** Template-owned markup only. Teaching text is escaped, never interpreted as HTML. */
final class ContentRenderer
{
    public static function escape(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    private static function lines(string $text): string
    {
        return nl2br(self::escape($text), false);
    }

    public static function outline(array $document): string
    {
        ContentSchema::validate($document);
        $html = '<nav aria-label="ترتيب المحتوى"><ul class="list-unstyled">';
        foreach ($document['blocks'] as $block) {
            if ($block['type'] !== 'heading') continue;
            $html .= '<li class="my-2"><a href="#'.self::escape($block['id']).'">'.self::escape($block['text']).'</a></li>';
        }
        return $html.'</ul></nav>';
    }

    public static function body(array $document): string
    {
        ContentSchema::validate($document);
        $html = '';
        foreach ($document['blocks'] as $block) {
            $body = match ($block['type']) {
                'heading' => '<h'.$block['level'].' class="my-4">'.self::escape($block['text']).'</h'.$block['level'].'>',
                'prose' => self::node($block['content']),
                'callout' => $document['schemaVersion'] === 1
                    ? '<div class="note '.($block['tone'] === 'warning' ? 'note-warning' : 'note-info').' my-3">'.self::lines($block['text']).'</div>'
                    : '<div class="'.$block['presentation'].' '.$block['presentation'].'-'.$block['tone'].' my-3">'.self::node($block['content'], true).'</div>',
                'media' => $block['kind'] === 'image'
                    ? '<img class="img-fluid my-3" loading="lazy" src="'.self::escape($block['url']).'" alt="'.self::escape($block['alt']).'">'
                    : ($block['kind'] === 'video'
                        ? '<figure><figcaption>'.self::escape($block['alt']).'</figcaption><button type="button" class="btn btn-outline-primary my-3" data-content-video="'.self::escape($block['url']).'" data-video-title="'.self::escape($block['alt']).'">تحميل تسجيل الفيديو</button></figure>'
                        : '<figure><figcaption>'.self::escape($block['alt']).'</figcaption><audio controls preload="none" src="'.self::escape($block['url']).'"></audio></figure>'),
                'passage' => self::passage($block),
            };
            $html .= '<section id="'.self::escape($block['id']).'" class="my-3 text-readable">'.$body.'</section>';
        }
        return $html;
    }

    private static function node(array $node, bool $lineBreaks = false): string
    {
        if ($node['type'] === 'text') {
            $html = $lineBreaks ? self::lines($node['text']) : self::escape($node['text']);
            foreach ($node['marks'] ?? [] as $mark) {
                $html = match ($mark['type']) {
                    'bold' => '<strong>'.$html.'</strong>',
                    'italic' => '<em>'.$html.'</em>',
                    'link' => '<a href="'.self::escape($mark['attrs']['href']).'" rel="noreferrer">'.$html.'</a>',
                    'emphasis' => '<span class="text-'.$mark['attrs']['tone'].'">'.$html.'</span>',
                };
            }
            return $html;
        }
        if ($node['type'] === 'hardBreak') return '<br>';
        if ($node['type'] === 'horizontalRule') return '<hr>';
        $children = implode('', array_map(static fn(array $child): string => self::node($child, $lineBreaks), $node['content']));
        if ($node['type'] === 'doc') return $children;
        $tag = match ($node['type']) {
            'paragraph'=>'p', 'heading'=>'h'.$node['attrs']['level'],
            'bulletList'=>'ul', 'orderedList'=>'ol', 'listItem'=>'li', 'blockquote'=>'blockquote',
        };
        $attrs = $node['type'] === 'orderedList' ? ' start="'.($node['attrs']['start'] ?? 1).'"' : '';
        return '<'.$tag.$attrs.'>'.$children.'</'.$tag.'>';
    }

    private static function passage(array $block): string
    {
        $html = '<div class="row la7n-verses mx-auto">';
        foreach (['arabic'=>['ar','العربية'], 'pronunciation'=>['ar','النطق'], 'coptic'=>['cop','القبطية']] as $key=>$language) {
            if ($block[$key] === '') continue;
            // Encoding is provenance, never a request to guess/transliterate Coptic.
            // Legacy-font source stays labelled until a reviewed Unicode mapping exists.
            $html .= '<div class="col-12 col-md p-3 border rounded mb-3" data-content-language="'.$key.'"><p class="small text-muted">'.$language[1].'</p><div lang="'.$language[0].'" dir="'.($key === 'coptic' ? 'ltr' : 'rtl').'">'.self::lines($block[$key]).'</div></div>';
        }
        foreach ($block['translations'] ?? [] as $translation) {
            $html .= '<div class="col-12 p-3 border rounded mb-3" lang="'.self::escape($translation['language']).'" dir="auto">'.self::lines($translation['text']).'</div>';
        }
        return $html.'</div><p class="small text-muted" dir="auto">'.self::escape($block['sourceEncoding']).'</p>';
    }
}

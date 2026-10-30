<?php
declare(strict_types=1);
namespace MadrasetElShamamsa\Content;
require_once __DIR__.'/ContentSchema.php';

/** Explicit draft preparation only; never writes storage or changes a saved revision. */
final class ContentDocumentAdapter
{
    public static function upgrade(array $document): array
    {
        ContentSchema::validate($document);
        if ($document['schemaVersion'] === 2) return $document;
        $document['schemaVersion'] = 2;
        foreach ($document['blocks'] as &$block) {
            if ($block['type'] !== 'callout') continue;
            $block['presentation'] = 'note';
            $block['content'] = ['type'=>'doc','content'=>[
                ['type'=>'paragraph','content'=>[['type'=>'text','text'=>$block['text']]]],
            ]];
            unset($block['text']);
        }
        unset($block);
        return ContentSchema::validate($document);
    }
}

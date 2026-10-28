<?php
declare(strict_types=1);
use MadrasetElShamamsa\Content\{ContentException,ContentSchema,ContentWorkflow};
require_once __DIR__.'/common.php';

content_api(['POST'], static function (ContentWorkflow $workflow, array $input): array {
    ContentSchema::fields($input, ['action','itemId','revisionId','expectedVersion'], ['overrideReason']);
    if (!is_string($input['action']) || (array_key_exists('overrideReason', $input) && !is_string($input['overrideReason']))) throw new ContentException('Invalid transition', 422);
    return $workflow->transition($input['action'], ContentSchema::id($input['itemId']), ContentSchema::number($input['revisionId']), ContentSchema::number($input['expectedVersion']), $input['overrideReason'] ?? null);
});

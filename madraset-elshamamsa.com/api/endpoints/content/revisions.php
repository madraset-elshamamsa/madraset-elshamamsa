<?php
declare(strict_types=1);
use MadrasetElShamamsa\Content\{ContentException,ContentSchema,ContentWorkflow};
require_once __DIR__.'/common.php';

content_api(['POST'], static function (ContentWorkflow $workflow, array $input): array {
    ContentSchema::fields($input, ['document','expectedVersion']);
    if (!is_array($input['document'])) throw new ContentException('Document required', 422);
    return $workflow->save($input['document'], ContentSchema::number($input['expectedVersion'], true));
});

<?php
declare(strict_types=1);
use MadrasetElShamamsa\Content\{ContentSchema,ContentWorkflow};
require_once __DIR__.'/common.php';

content_api(['GET'], static function (ContentWorkflow $workflow): array {
    ContentSchema::fields($_GET, [], ['itemId','revisionId','after']);
    if (isset($_GET['itemId'])) {
        if (isset($_GET['after'])) throw new \MadrasetElShamamsa\Content\ContentException('Use itemId or after', 422);
        return $workflow->read(ContentSchema::id($_GET['itemId']), isset($_GET['revisionId']) ? content_query_number($_GET['revisionId']) : null);
    }
    if (isset($_GET['revisionId'])) throw new \MadrasetElShamamsa\Content\ContentException('itemId required', 422);
    $after = $_GET['after'] ?? '';
    if (!is_string($after)) throw new \MadrasetElShamamsa\Content\ContentException('Invalid cursor', 422);
    $result = $workflow->listing($after);
    CSRF::init();
    $token = CSRF::getToken('content-editorial');
    if (!$token || !CSRF::validateToken($token, 'content-editorial', false)) $token = CSRF::generateToken('content-editorial');
    return $result + ['csrfToken'=>$token];
});

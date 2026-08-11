<?php

require_once __DIR__ . '/../php/ask_zico_worker_client.php';

$baseUrl = rtrim(getenv('ASK_ZICO_STUB_URL') ?: 'http://ask-zico-contract-stub:8790', '/');
$token = getenv('ASK_ZICO_STUB_PROXY_TOKEN') ?: 'stub-proxy-token';

function assert_contract(bool $condition, string $message): void
{
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
}

$message = ask_zico_worker_request(
    $baseUrl . '/api/assistant/message',
    $token,
    [
        'message' => 'كيف أبدأ؟',
        'conversation_id' => 'madraset-integration',
        'actor_id' => 'integration-actor',
        'network_id' => 'integration-network',
    ]
);
assert_contract($message['status'] === 200, 'message endpoint status');
$messageBody = json_decode($message['body'], true);
assert_contract(is_array($messageBody), 'message endpoint JSON');
assert_contract(($messageBody['conversation_id'] ?? null) === 'madraset-integration', 'conversation ID forwarding');
assert_contract(isset($messageBody['citations'][0]['url']), 'message contract citations');

$quota = ask_zico_worker_request(
    $baseUrl . '/api/assistant/quota-status',
    $token,
    ['actor_id' => 'integration-actor', 'network_id' => 'integration-network']
);
assert_contract($quota['status'] === 200, 'quota endpoint status');
assert_contract((json_decode($quota['body'], true)['assistant_available'] ?? null) === true, 'quota response contract');

$feedback = ask_zico_worker_request(
    $baseUrl . '/api/assistant/feedback',
    $token,
    [
        'session_id' => 'integration-session',
        'message_id' => 'integration-message',
        'rating' => 'up',
        'created_at' => '2026-08-09T00:00:00.000Z',
    ]
);
assert_contract($feedback['status'] === 200, 'feedback endpoint status');
assert_contract((json_decode($feedback['body'], true)['ok'] ?? null) === true, 'feedback response contract');

$unauthorized = ask_zico_worker_request(
    $baseUrl . '/api/assistant/message',
    'wrong-token',
    ['message' => 'test']
);
assert_contract($unauthorized['status'] === 401, 'invalid token is rejected');

$invalid = ask_zico_worker_request(
    $baseUrl . '/api/assistant/message',
    $token,
    ['message' => '']
);
assert_contract($invalid['status'] === 400, 'invalid payload is rejected');

$mismatch = ask_zico_validate_contract_response(
    200,
    '{}',
    ['x-ask-zico-contract-version' => '2.0.0'],
    ASK_ZICO_CONTRACT_VERSION
);
assert_contract($mismatch['status'] === 502, 'contract version mismatch fails closed');
assert_contract(
    (json_decode($mismatch['body'], true)['error'] ?? null) === 'contract_version_mismatch',
    'contract mismatch error is stable'
);

$unavailable = ask_zico_worker_request(
    'http://127.0.0.1:1/api/assistant/message',
    $token,
    ['message' => 'test']
);
assert_contract($unavailable['status'] === 502, 'unavailable upstream maps to 502');

fwrite(STDOUT, "Ask Zico contract integration passed.\n");

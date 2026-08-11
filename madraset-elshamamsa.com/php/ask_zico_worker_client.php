<?php

const ASK_ZICO_CONTRACT_VERSION = '1.0.0';

/**
 * Send a JSON request to the standalone Ask Zico Worker and enforce its API contract.
 *
 * @return array{status:int,body:string,headers:array<string,string>}
 */
function ask_zico_worker_request(
    string $url,
    string $token,
    array $payload,
    string $expectedContractVersion = ASK_ZICO_CONTRACT_VERSION
): array {
    $body = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    if ($body === false) {
        return ask_zico_local_error('invalid_request', 400);
    }

    $requestHeaders = [
        'Content-Type: application/json',
        'Accept: application/json',
        'x-assistant-proxy-token: ' . $token,
    ];

    if (function_exists('curl_init')) {
        $responseHeaders = [];
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => $requestHeaders,
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER => false,
            CURLOPT_TIMEOUT => 45,
            CURLOPT_HEADERFUNCTION => static function ($curl, string $header) use (&$responseHeaders): int {
                $length = strlen($header);
                $trimmed = trim($header);
                if ($trimmed === '') {
                    return $length;
                }
                if (preg_match('/^HTTP\//i', $trimmed)) {
                    $responseHeaders = [];
                    return $length;
                }
                $separator = strpos($trimmed, ':');
                if ($separator !== false) {
                    $name = strtolower(trim(substr($trimmed, 0, $separator)));
                    $responseHeaders[$name] = trim(substr($trimmed, $separator + 1));
                }
                return $length;
            },
        ]);
        $responseBody = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);

        if (!is_string($responseBody)) {
            return ask_zico_local_error('worker_request_failed', 502);
        }
        return ask_zico_validate_contract_response(
            $status ?: 502,
            $responseBody,
            $responseHeaders,
            $expectedContractVersion
        );
    }

    $context = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => implode("\r\n", $requestHeaders),
            'content' => $body,
            'timeout' => 45,
            'ignore_errors' => true,
        ],
    ]);
    $responseBody = file_get_contents($url, false, $context);
    if (!is_string($responseBody)) {
        return ask_zico_local_error('worker_request_failed', 502);
    }

    $status = 502;
    $responseHeaders = [];
    if (isset($http_response_header) && is_array($http_response_header)) {
        foreach ($http_response_header as $header) {
            if (preg_match('/^HTTP\/\S+\s+(\d+)/', $header, $matches)) {
                $status = (int) $matches[1];
                $responseHeaders = [];
                continue;
            }
            $separator = strpos($header, ':');
            if ($separator !== false) {
                $name = strtolower(trim(substr($header, 0, $separator)));
                $responseHeaders[$name] = trim(substr($header, $separator + 1));
            }
        }
    }

    return ask_zico_validate_contract_response(
        $status,
        $responseBody,
        $responseHeaders,
        $expectedContractVersion
    );
}

/** @return array{status:int,body:string,headers:array<string,string>} */
function ask_zico_validate_contract_response(
    int $status,
    string $body,
    array $headers,
    string $expectedContractVersion
): array {
    $actualVersion = $headers['x-ask-zico-contract-version'] ?? '';
    if (!hash_equals($expectedContractVersion, $actualVersion)) {
        return ask_zico_local_error('contract_version_mismatch', 502);
    }
    return ['status' => $status, 'body' => $body, 'headers' => $headers];
}

/** @return array{status:int,body:string,headers:array<string,string>} */
function ask_zico_local_error(string $error, int $status): array
{
    return [
        'status' => $status,
        'body' => json_encode(['error' => $error], JSON_UNESCAPED_SLASHES),
        'headers' => [],
    ];
}

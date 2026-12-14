<?php

class AiHttp
{
    public static function postJson(string $url, array $headers, array $body, int $timeout): array
    {
        if (!function_exists('curl_init')) {
            throw new AiProviderException('curl unavailable', null, true);
        }

        $started = microtime(true);
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($body, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            CURLOPT_HTTPHEADER => array_merge(['Content-Type: application/json'], $headers),
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_CONNECTTIMEOUT => min(10, $timeout),
        ]);
        $response = curl_exec($ch);
        $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = (string)curl_error($ch);
        $errno = (int)curl_errno($ch);
        curl_close($ch);

        $latencyMs = (int)round((microtime(true) - $started) * 1000);
        if ($response === false) {
            $timeoutReason = in_array($errno, [CURLE_OPERATION_TIMEDOUT, CURLE_PARTIAL_FILE], true);
            throw new AiProviderException($timeoutReason ? 'timeout' : 'network error', null, true);
        }
        if ($status === 400) {
            throw new AiProviderException('bad request', 400, false);
        }
        if ($status === 401 || $status === 403) {
            throw new AiProviderException('unauthorized or forbidden', $status, true);
        }
        if ($status === 429) {
            throw new AiProviderException('rate limit or quota exceeded', 429, true);
        }
        if ($status >= 500) {
            throw new AiProviderException('provider server error', $status, true);
        }
        if ($status < 200 || $status >= 300) {
            throw new AiProviderException('unexpected HTTP status', $status, true);
        }

        $decoded = json_decode((string)$response, true);
        if (!is_array($decoded)) {
            throw new AiProviderException('invalid provider response', $status, true);
        }
        $providerError = $decoded['error'] ?? null;
        $quotaText = strtolower(is_array($providerError) || is_string($providerError)
            ? json_encode($providerError, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
            : '');
        if (str_contains($quotaText, 'quota') || str_contains($quotaText, 'insufficient_quota') || str_contains($quotaText, 'billing')) {
            throw new AiProviderException('quota exceeded', 429, true);
        }
        return ['body' => $decoded, 'latency_ms' => $latencyMs];
    }
}

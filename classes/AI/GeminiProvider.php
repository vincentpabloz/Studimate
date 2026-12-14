<?php

class GeminiProvider implements AiProviderInterface
{
    public function __construct(
        private readonly string $apiKey,
        private readonly string $model,
        private readonly string $baseUrl,
        private readonly int $timeout,
        private readonly bool $enabled = true
    ) {}

    public function name(): string
    {
        return 'gemini';
    }

    public function isEnabled(): bool
    {
        return $this->enabled && $this->apiKey !== '' && $this->model !== '';
    }

    public function generate(string $prompt): array
    {
        $url = rtrim($this->baseUrl, '/') . '/v1beta/models/' . rawurlencode($this->model) . ':generateContent';
        $result = AiHttp::postJson($url, ['x-goog-api-key: ' . $this->apiKey], [
            'contents' => [['role' => 'user', 'parts' => [['text' => $prompt]]]],
            'generationConfig' => ['temperature' => 0.25, 'maxOutputTokens' => 8192, 'responseMimeType' => 'application/json'],
        ], $this->timeout);

        $text = '';
        foreach ($result['body']['candidates'][0]['content']['parts'] ?? [] as $part) {
            if (is_string($part['text'] ?? null)) {
                $text .= $part['text'];
            }
        }
        $text = trim($text);
        if ($text === '') {
            throw new AiProviderException('empty response', null, true);
        }
        return ['text' => $text, 'provider' => $this->name(), 'latency_ms' => $result['latency_ms']];
    }
}

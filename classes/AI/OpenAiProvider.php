<?php

class OpenAiProvider implements AiProviderInterface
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
        return 'openai';
    }

    public function isEnabled(): bool
    {
        return $this->enabled && $this->apiKey !== '' && $this->model !== '';
    }

    public function generate(string $prompt): array
    {
        $url = rtrim($this->baseUrl, '/') . '/chat/completions';
        $result = AiHttp::postJson($url, ['Authorization: Bearer ' . $this->apiKey], [
            'model' => $this->model,
            'messages' => [['role' => 'user', 'content' => $prompt]],
            'temperature' => 0.25,
            'response_format' => ['type' => 'json_object'],
        ], $this->timeout);

        $text = trim((string)($result['body']['choices'][0]['message']['content'] ?? ''));
        if ($text === '') {
            throw new AiProviderException('empty response', null, true);
        }
        return ['text' => $text, 'provider' => $this->name(), 'latency_ms' => $result['latency_ms']];
    }
}

<?php

class HuggingFaceProvider implements AiProviderInterface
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
        return 'huggingface';
    }

    public function isEnabled(): bool
    {
        return $this->enabled && $this->apiKey !== '' && $this->model !== '';
    }

    public function generate(string $prompt): array
    {
        $url = rtrim($this->baseUrl, '/') . '/models/' . trim($this->model, '/');
        $result = AiHttp::postJson($url, ['Authorization: Bearer ' . $this->apiKey], [
            'inputs' => $prompt,
            'parameters' => ['return_full_text' => false, 'temperature' => 0.25, 'max_new_tokens' => 4096],
        ], $this->timeout);

        $text = '';
        if (isset($result['body']['generated_text']) && is_string($result['body']['generated_text'])) {
            $text = $result['body']['generated_text'];
        } elseif (isset($result['body'][0]['generated_text']) && is_string($result['body'][0]['generated_text'])) {
            $text = $result['body'][0]['generated_text'];
        }
        $text = trim($text);
        if ($text === '') {
            throw new AiProviderException('empty response', null, true);
        }
        return ['text' => $text, 'provider' => $this->name(), 'latency_ms' => $result['latency_ms']];
    }
}

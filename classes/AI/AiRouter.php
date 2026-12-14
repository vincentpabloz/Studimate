<?php

class AiRouter
{
    public function __construct(
        private readonly array $providers,
        private readonly AiCircuitBreaker $circuitBreaker,
        private readonly AiResponseCache $cache,
        private readonly int $cooldownSeconds = 60
    ) {}

    public function generate(string $prompt, ?string $jsonType = null): array
    {
        $cacheKey = hash('sha256', json_encode([
            'prompt' => $prompt,
            'json_type' => $jsonType,
        ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
        $cached = $this->cache->get($cacheKey);
        if ($cached !== null && is_string($cached['text'] ?? null)) {
            return ['text' => $cached['text'], 'provider' => $cached['provider'], 'latency_ms' => 0, 'cached' => true];
        }

        $failures = [];
        foreach ($this->providers as $provider) {
            if (!$provider instanceof AiProviderInterface) {
                continue;
            }
            if (!$provider->isEnabled()) {
                continue;
            }
            $name = $provider->name();
            if (!$this->circuitBreaker->isAvailable($name)) {
                $failures[$name] = 'circuit open';
                error_log(json_encode(['component' => 'studiMate_ai', 'provider' => $name, 'failure' => 'circuit open'], JSON_UNESCAPED_SLASHES));
                continue;
            }

            $started = microtime(true);
            try {
                $response = $provider->generate($prompt);
                $text = trim((string)($response['text'] ?? ''));
                if ($text === '') {
                    throw new AiProviderException('empty response', null, true);
                }
                if ($jsonType !== null) {
                    $validationError = null;
                    $validated = $this->validateJson($jsonType, $text, $validationError);
                    if ($validated === null) {
                        throw new AiProviderException('invalid JSON: ' . $validationError, null, true);
                    }
                    $text = $validated;
                }
            } catch (AiProviderException $error) {
                $failures[$name] = $error->reason;
                error_log(json_encode([
                    'component' => 'studiMate_ai',
                    'provider' => $name,
                    'latency_ms' => (int)round((microtime(true) - $started) * 1000),
                    'failure' => $error->reason,
                ], JSON_UNESCAPED_SLASHES));
                if ($error->httpStatus === 400) {
                    throw new RuntimeException('provider request rejected');
                }
                $this->circuitBreaker->recordFailure($name, 3, $this->cooldownSeconds);
                continue;
            }

            $latencyMs = (int)($response['latency_ms'] ?? round((microtime(true) - $started) * 1000));
            $this->circuitBreaker->recordSuccess($name);
            error_log(json_encode([
                'component' => 'studiMate_ai',
                'provider' => $name,
                'latency_ms' => $latencyMs,
                'failure' => null,
            ], JSON_UNESCAPED_SLASHES));
            $this->cache->set($cacheKey, ['text' => $text, 'provider' => $name]);
            return ['text' => $text, 'provider' => $name, 'latency_ms' => $latencyMs, 'cached' => false];
        }

        throw new RuntimeException('all providers unavailable');
    }

    private function validateJson(string $jsonType, string $text, ?string &$error): ?string
    {
        $trimmed = trim($text);
        $data = json_decode($trimmed, true);
        if (!is_array($data) || json_last_error() !== JSON_ERROR_NONE) {
            $error = 'response is not valid JSON';
            return null;
        }

        if (in_array($jsonType, ['quiz', 'flashcard', 'explanation'], true)) {
            $validationError = null;
            $validated = validateStudyOutput($jsonType, $trimmed, 25, false, $validationError);
            if ($validated === null) {
                $error = $validationError;
                return null;
            }
            return $validated;
        }

        $error = null;
        return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }

    public function health(array $enabledProviderNames): array
    {
        $status = [];
        foreach ($this->providers as $provider) {
            $name = $provider->name();
            $status[$name] = [
                'enabled' => $provider->isEnabled(),
                'status' => $provider->isEnabled() && $this->circuitBreaker->isAvailable($name) ? 'healthy' : 'unavailable',
            ] + $this->circuitBreaker->status($name);
        }
        return $status;
    }
}

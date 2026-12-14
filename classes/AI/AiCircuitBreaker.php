<?php

class AiCircuitBreaker
{
    private string $file;

    public function __construct(string $directory)
    {
        if (!is_dir($directory)) {
            mkdir($directory, 0700, true);
        }
        $this->file = rtrim($directory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'ai-circuit.json';
    }

    private function readStates(): array
    {
        $data = is_file($this->file) ? json_decode((string)file_get_contents($this->file), true) : null;
        return is_array($data) ? $data : [];
    }

    private function writeStates(array $states): void
    {
        file_put_contents($this->file, json_encode($states, JSON_UNESCAPED_UNICODE), LOCK_EX);
    }

    public function isAvailable(string $provider): bool
    {
        $states = $this->readStates();
        $state = $states[$provider] ?? null;
        return !is_array($state) || (int)($state['opened_until'] ?? 0) <= time();
    }

    public function status(string $provider): array
    {
        $states = $this->readStates();
        $state = $states[$provider] ?? [];
        $remaining = max(0, (int)($state['opened_until'] ?? 0) - time());
        return [
            'circuit' => $remaining > 0 ? 'open' : 'closed',
            'cooldown_seconds' => $remaining,
            'consecutive_failures' => (int)($state['failures'] ?? 0),
        ];
    }

    public function recordSuccess(string $provider): void
    {
        $states = $this->readStates();
        $states[$provider] = ['failures' => 0, 'opened_until' => 0];
        $this->writeStates($states);
    }

    public function recordFailure(string $provider, int $threshold = 3, int $cooldownSeconds = 60): void
    {
        $states = $this->readStates();
        $state = $states[$provider] ?? ['failures' => 0, 'opened_until' => 0];
        $failures = (int)($state['failures'] ?? 0) + 1;
        $states[$provider] = [
            'failures' => $failures,
            'opened_until' => $failures >= $threshold ? time() + $cooldownSeconds : 0,
        ];
        $this->writeStates($states);
    }
}

<?php

class AiRateLimiter
{
    public function __construct(private readonly string $directory)
    {
        if (!is_dir($directory)) {
            mkdir($directory, 0700, true);
        }
    }

    public function allow(int $userId, int $limit, int $windowSeconds = 60): bool
    {
        $path = rtrim($this->directory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'user-' . $userId . '.json';
        $now = time();
        $state = is_file($path) ? json_decode((string)file_get_contents($path), true) : null;
        $timestamps = is_array($state['timestamps'] ?? null) ? $state['timestamps'] : [];
        $timestamps = array_values(array_filter($timestamps, static fn($timestamp) => (int)$timestamp > $now - $windowSeconds));
        if (count($timestamps) >= $limit) {
            return false;
        }
        $timestamps[] = $now;
        file_put_contents($path, json_encode(['timestamps' => $timestamps]), LOCK_EX);
        return true;
    }
}

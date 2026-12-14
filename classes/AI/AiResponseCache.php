<?php

class AiResponseCache
{
    public function __construct(private readonly string $directory, private readonly int $ttlSeconds)
    {
        if (!is_dir($directory)) {
            mkdir($directory, 0700, true);
        }
    }

    private function path(string $key): string
    {
        return rtrim($this->directory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . hash('sha256', $key) . '.json';
    }

    public function get(string $key): ?array
    {
        $path = $this->path($key);
        if (!is_file($path)) {
            return null;
        }
        $data = json_decode((string)file_get_contents($path), true);
        if (!is_array($data) || (int)($data['expires_at'] ?? 0) < time()) {
            @unlink($path);
            return null;
        }
        return $data;
    }

    public function set(string $key, array $value): void
    {
        $value['expires_at'] = time() + $this->ttlSeconds;
        file_put_contents($this->path($key), json_encode($value, JSON_UNESCAPED_UNICODE), LOCK_EX);
    }
}

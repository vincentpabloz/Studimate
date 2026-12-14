<?php

interface AiProviderInterface
{
    public function name(): string;

    public function isEnabled(): bool;

    public function generate(string $prompt): array;
}

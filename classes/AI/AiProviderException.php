<?php

class AiProviderException extends RuntimeException
{
    public function __construct(
        public readonly string $reason,
        public readonly ?int $httpStatus = null,
        public readonly bool $shouldRetry = true
    ) {
        parent::__construct($reason);
    }
}

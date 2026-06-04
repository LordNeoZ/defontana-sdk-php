<?php

declare(strict_types=1);

namespace Defontana\Sdk;

final class Config
{
    public const DEFAULT_BASE_URL = 'https://api.defontana.com';

    public function __construct(
        public readonly string $client,
        public readonly string $company,
        public readonly string $user,
        public readonly string $password,
        public readonly string $baseUrl = self::DEFAULT_BASE_URL,
        public readonly int $timeout = 60,
        public readonly int $connectTimeout = 15,
        public readonly bool $verifyTls = true,
        public readonly ?string $userAgent = null,
    ) {
    }

    public function withBaseUrl(string $baseUrl): self
    {
        return new self(
            $this->client,
            $this->company,
            $this->user,
            $this->password,
            rtrim($baseUrl, '/'),
            $this->timeout,
            $this->connectTimeout,
            $this->verifyTls,
            $this->userAgent,
        );
    }

    public function getUserAgent(): string
    {
        return $this->userAgent ?? 'defontana-sdk-php/1.0';
    }
}

<?php

declare(strict_types=1);

namespace Defontana\Sdk\Exception;

class ApiException extends DefontanaException
{
    /**
     * @param array<string,mixed>|null $response Decoded JSON body when available.
     */
    public function __construct(
        string $message,
        public readonly int $statusCode = 0,
        public readonly ?array $response = null,
        public readonly ?string $rawBody = null,
        public readonly ?string $endpoint = null,
        public readonly ?string $method = null,
    ) {
        parent::__construct($message, $statusCode);
    }
}

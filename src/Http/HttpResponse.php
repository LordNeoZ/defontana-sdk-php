<?php

declare(strict_types=1);

namespace Defontana\Sdk\Http;

use Defontana\Sdk\Exception\ApiException;

final class HttpResponse
{
    public function __construct(
        public readonly int $statusCode,
        public readonly string $body,
        public readonly string $method,
        public readonly string $path,
    ) {
    }

    public function isSuccess(): bool
    {
        return $this->statusCode >= 200 && $this->statusCode < 300;
    }

    /**
     * @return array<string,mixed>|list<mixed>
     */
    public function json(): array
    {
        if ($this->body === '') {
            return [];
        }
        try {
            $decoded = json_decode($this->body, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new ApiException(
                "Respuesta no es JSON válido: {$e->getMessage()}",
                $this->statusCode,
                null,
                $this->body,
                $this->path,
                $this->method,
            );
        }
        if (!is_array($decoded)) {
            return ['value' => $decoded];
        }
        return $decoded;
    }

    /**
     * Lanza ApiException si la respuesta no fue 2xx o si el cuerpo trae success=false.
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function assertOk(): array
    {
        $data = $this->isSuccess() || $this->body !== '' ? $this->json() : [];

        if (!$this->isSuccess()) {
            $msg = $this->extractMessage($data) ?? "HTTP {$this->statusCode} en {$this->method} {$this->path}";
            throw new ApiException(
                $msg,
                $this->statusCode,
                is_array($data) ? $data : null,
                $this->body,
                $this->path,
                $this->method,
            );
        }

        // La API de Defontana es inconsistente: algunos endpoints devuelven success=false
        // con message=null aunque la operación fue exitosa (vienen los datos correctos).
        // Solo tratamos success=false como error si viene acompañado de un mensaje real.
        if (is_array($data) && array_key_exists('success', $data) && $data['success'] === false) {
            $msg = $this->extractMessage($data);
            if ($msg !== null && $msg !== '') {
                throw new ApiException(
                    $msg,
                    $this->statusCode,
                    $data,
                    $this->body,
                    $this->path,
                    $this->method,
                );
            }
        }

        return $data;
    }

    /**
     * @param array<string,mixed>|list<mixed> $data
     */
    private function extractMessage(array $data): ?string
    {
        foreach (['message', 'Message', 'exceptionMessage', 'error', 'error_description'] as $k) {
            if (isset($data[$k]) && is_string($data[$k]) && $data[$k] !== '') {
                return $data[$k];
            }
        }
        return null;
    }
}

<?php

declare(strict_types=1);

namespace Defontana\Sdk\Service;

use Defontana\Sdk\Auth\AuthManager;
use Defontana\Sdk\Exception\ApiException;
use Defontana\Sdk\Http\HttpClient;
use Defontana\Sdk\Model\AbstractModel;

abstract class AbstractService
{
    public function __construct(
        protected readonly HttpClient $http,
        protected readonly AuthManager $auth,
    ) {
    }

    /**
     * @param array<string,mixed>                       $query
     * @param array<string,mixed>|AbstractModel|null    $body  Acepta un DTO o un array.
     *
     * @return array<string,mixed>|list<mixed>
     */
    protected function call(string $method, string $path, array $query = [], array|AbstractModel|null $body = null): array
    {
        $payload = $body instanceof AbstractModel ? $body->toArray() : $body;

        $headers = [
            'Authorization' => 'Bearer ' . $this->auth->getToken(),
        ];

        $response = $this->http->request($method, $path, $query, $headers, $payload);

        // Si el token expiró en el servidor (401), intentamos un re-login una sola vez.
        if ($response->statusCode === 401) {
            $this->auth->login();
            $headers['Authorization'] = 'Bearer ' . $this->auth->getToken();
            $response = $this->http->request($method, $path, $query, $headers, $payload);
        }

        return $response->assertOk();
    }

    /**
     * Filtra valores null de un arreglo de parámetros (para query string).
     *
     * @param array<string,mixed> $params
     *
     * @return array<string,mixed>
     */
    protected function filterParams(array $params): array
    {
        return array_filter($params, static fn ($v) => $v !== null);
    }

    /**
     * @param array<string,mixed> $params
     * @param list<string>        $required
     */
    protected function requireParams(array $params, array $required, string $methodName): void
    {
        $missing = [];
        foreach ($required as $key) {
            if (!array_key_exists($key, $params) || $params[$key] === null || $params[$key] === '') {
                $missing[] = $key;
            }
        }
        if ($missing !== []) {
            throw new ApiException(
                sprintf('Faltan parámetros requeridos en %s: %s', $methodName, implode(', ', $missing))
            );
        }
    }
}

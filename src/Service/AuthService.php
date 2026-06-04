<?php

declare(strict_types=1);

namespace Defontana\Sdk\Service;

use Defontana\Sdk\Auth\AuthManager;
use Defontana\Sdk\Http\HttpClient;

/**
 * Wrapper amigable sobre el endpoint /api/Auth y utilidades del token.
 *
 * No hereda de AbstractService porque sus llamadas no requieren un Bearer previo.
 */
final class AuthService
{
    public function __construct(
        private readonly HttpClient $http,
        private readonly AuthManager $auth,
    ) {
    }

    /**
     * @return array{access_token: string, expires_in: int, token_type: string, success: bool, message: ?string}
     */
    public function login(): array
    {
        $this->auth->login();
        return [
            'access_token' => (string) $this->auth->getAccessToken(),
            'expires_in' => max(0, (int) $this->auth->getExpiresAt() - time()),
            'token_type' => 'Bearer',
            'success' => true,
            'message' => null,
        ];
    }

    /**
     * Login alternativo vía email/password. No actualiza el AuthManager — devuelve el resultado crudo.
     *
     * @return array<string,mixed>
     */
    public function emailLogin(string $email, string $password, ?string $client = null, ?string $company = null, ?string $user = null): array
    {
        $query = array_filter([
            'email' => $email,
            'password' => $password,
            'client' => $client,
            'company' => $company,
            'user' => $user,
        ], static fn ($v) => $v !== null);

        return $this->http->request('GET', '/api/Auth/EmailLogin', $query)->assertOk();
    }

    /**
     * Recupera un token a partir de una sesión existente.
     *
     * @return array<string,mixed>
     */
    public function regainToken(string $client, string $company, string $user, string $session): array
    {
        return $this->http->request('GET', '/api/Auth/RegainToken', [
            'client' => $client,
            'company' => $company,
            'user' => $user,
            'session' => $session,
        ])->assertOk();
    }

    /**
     * Verifica si la sesión sigue vigente. Requiere un token Bearer.
     *
     * @return array<string,mixed>
     */
    public function check(): array
    {
        $headers = ['Authorization' => 'Bearer ' . $this->auth->getToken()];
        return $this->http->request('GET', '/api/Auth/check', [], $headers)->assertOk();
    }

    public function getAccessToken(): ?string
    {
        return $this->auth->getAccessToken();
    }

    public function getExpiresAt(): ?int
    {
        return $this->auth->getExpiresAt();
    }

    public function isTokenValid(): bool
    {
        return $this->auth->isTokenValid();
    }

    public function clearToken(): void
    {
        $this->auth->clearToken();
    }

    public function setToken(string $token, int $expiresIn): void
    {
        $this->auth->setToken($token, $expiresIn);
    }
}

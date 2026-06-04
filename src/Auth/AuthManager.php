<?php

declare(strict_types=1);

namespace Defontana\Sdk\Auth;

use Defontana\Sdk\Config;
use Defontana\Sdk\Exception\AuthException;
use Defontana\Sdk\Http\HttpClient;

/**
 * Gestiona el ciclo de vida del token JWT contra /api/Auth.
 *
 * El API entrega access_token + expires_in (segundos). El manager guarda el token
 * en memoria, calcula su expiración con un margen de seguridad y se autentica
 * de nuevo cuando es necesario. No persiste a disco — eso queda a discreción del usuario.
 */
final class AuthManager
{
    private ?string $accessToken = null;
    private ?int $expiresAt = null;
    private int $safetyMargin = 60;

    public function __construct(
        private readonly Config $config,
        private readonly HttpClient $http,
    ) {
    }

    public function getToken(): string
    {
        if (!$this->isTokenValid()) {
            $this->login();
        }
        return (string) $this->accessToken;
    }

    public function isTokenValid(): bool
    {
        if ($this->accessToken === null || $this->expiresAt === null) {
            return false;
        }
        return time() < ($this->expiresAt - $this->safetyMargin);
    }

    /**
     * Fuerza un nuevo login, descartando el token actual.
     */
    public function login(): void
    {
        $resp = $this->http->request('GET', '/api/Auth', [
            'client' => $this->config->client,
            'company' => $this->config->company,
            'user' => $this->config->user,
            'password' => $this->config->password,
        ]);

        $data = $resp->json();

        $success = (bool) ($data['success'] ?? false);
        $token = $data['access_token'] ?? null;

        if (!$success || !is_string($token) || $token === '') {
            $msg = $data['message'] ?? "Autenticación fallida (HTTP {$resp->statusCode})";
            throw new AuthException(is_string($msg) ? $msg : 'Autenticación fallida');
        }

        $this->accessToken = $token;
        $expiresIn = (int) ($data['expires_in'] ?? 3600);
        $this->expiresAt = time() + $expiresIn;
    }

    /**
     * Permite restaurar un token previamente obtenido (útil para reutilizarlo entre requests).
     */
    public function setToken(string $token, int $expiresIn): void
    {
        $this->accessToken = $token;
        $this->expiresAt = time() + $expiresIn;
    }

    public function clearToken(): void
    {
        $this->accessToken = null;
        $this->expiresAt = null;
    }

    public function getAccessToken(): ?string
    {
        return $this->accessToken;
    }

    public function getExpiresAt(): ?int
    {
        return $this->expiresAt;
    }
}

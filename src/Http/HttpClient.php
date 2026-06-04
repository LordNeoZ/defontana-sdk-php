<?php

declare(strict_types=1);

namespace Defontana\Sdk\Http;

use Defontana\Sdk\Config;
use Defontana\Sdk\Exception\ApiException;
use Defontana\Sdk\Exception\NetworkException;

final class HttpClient
{
    public function __construct(private readonly Config $config)
    {
    }

    /**
     * @param array<string,mixed>      $query
     * @param array<string,string>     $headers
     * @param array<string,mixed>|null $body  JSON-encoded automatically when present.
     */
    public function request(
        string $method,
        string $path,
        array $query = [],
        array $headers = [],
        ?array $body = null,
    ): HttpResponse {
        $method = strtoupper($method);
        $url = $this->buildUrl($path, $query);

        $ch = curl_init();
        $defaultHeaders = [
            'Accept: application/json',
            'User-Agent: ' . $this->config->getUserAgent(),
        ];

        $payload = null;
        if ($body !== null) {
            $payload = json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            if ($payload === false) {
                throw new ApiException('No se pudo serializar el cuerpo a JSON: ' . json_last_error_msg());
            }
            $defaultHeaders[] = 'Content-Type: application/json';
        }

        foreach ($headers as $key => $value) {
            $defaultHeaders[] = $key . ': ' . $value;
        }

        $options = [
            CURLOPT_URL => $url,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER => false,
            CURLOPT_HTTPHEADER => $defaultHeaders,
            CURLOPT_TIMEOUT => $this->config->timeout,
            CURLOPT_CONNECTTIMEOUT => $this->config->connectTimeout,
            CURLOPT_SSL_VERIFYPEER => $this->config->verifyTls,
            CURLOPT_SSL_VERIFYHOST => $this->config->verifyTls ? 2 : 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 3,
        ];

        if ($payload !== null) {
            $options[CURLOPT_POSTFIELDS] = $payload;
        }

        curl_setopt_array($ch, $options);

        $raw = curl_exec($ch);
        if ($raw === false) {
            $err = curl_error($ch);
            $errno = curl_errno($ch);
            curl_close($ch);
            throw new NetworkException("Error de red ({$errno}) al llamar {$method} {$url}: {$err}");
        }

        $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);

        return new HttpResponse($status, (string) $raw, $method, $path);
    }

    /**
     * @param array<string,mixed> $query
     */
    private function buildUrl(string $path, array $query): string
    {
        $base = rtrim($this->config->baseUrl, '/');
        $path = '/' . ltrim($path, '/');
        $url = $base . $path;

        if ($query !== []) {
            $clean = [];
            foreach ($query as $k => $v) {
                if ($v === null) {
                    continue;
                }
                if (is_bool($v)) {
                    $clean[$k] = $v ? 'true' : 'false';
                } else {
                    $clean[$k] = $v;
                }
            }
            if ($clean !== []) {
                $url .= '?' . http_build_query($clean);
            }
        }

        return $url;
    }
}

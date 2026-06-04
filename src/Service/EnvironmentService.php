<?php

declare(strict_types=1);

namespace Defontana\Sdk\Service;

/**
 * Servicio Environment: 1 endpoint.
 *
 * Generado automáticamente desde el OpenAPI spec de Defontana.
 */
final class EnvironmentService extends AbstractService
{
    /**
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function list(): array
    {
        $query = [];
        return $this->call('GET', '/api/Environment', $query);
    }
}

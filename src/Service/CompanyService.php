<?php

declare(strict_types=1);

namespace Defontana\Sdk\Service;

/**
 * Servicio Company: 1 endpoint.
 *
 * Generado automáticamente desde el OpenAPI spec de Defontana.
 */
final class CompanyService extends AbstractService
{
    /**
     * Permite recuperar información de la empresa.
     *
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function list(): array
    {
        $query = [];
        return $this->call('GET', '/api/Company', $query);
    }
}

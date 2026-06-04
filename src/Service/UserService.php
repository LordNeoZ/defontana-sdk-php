<?php

declare(strict_types=1);

namespace Defontana\Sdk\Service;

/**
 * Servicio User: 2 endpoints.
 *
 * Generado automáticamente desde el OpenAPI spec de Defontana.
 */
final class UserService extends AbstractService
{
    /**
     * Obtiene la información de un usuario.
     *
     * @param string $UserId  ID de Usuario
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function get(string $UserId): array
    {
        $query = $this->filterParams([
            'UserId' => $UserId,
        ]);
        return $this->call('GET', '/api/User/Get', $query);
    }

    /**
     * Permite consultar el listado de usuarios de una empresa.
     *
     * @param int $ItemsPerPage  Elementos por página
     * @param int $Page  Página a consultar (comienza en 0)
     * @param string|null $Filter  Parámetro opcional para filtrar por nombre, rut, correo e ID de usuario
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function list(int $ItemsPerPage, int $Page, ?string $Filter = null): array
    {
        $query = $this->filterParams([
            'ItemsPerPage' => $ItemsPerPage,
            'Page' => $Page,
            'Filter' => $Filter,
        ]);
        return $this->call('GET', '/api/User/List', $query);
    }
}

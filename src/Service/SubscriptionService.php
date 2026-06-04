<?php

declare(strict_types=1);

namespace Defontana\Sdk\Service;

/**
 * Servicio Subscription: 4 endpoints.
 *
 * Generado automáticamente desde el OpenAPI spec de Defontana.
 */
final class SubscriptionService extends AbstractService
{
    /**
     * Permite suscribirse a notificaciones de cambio de stock, indicando una URL en la cual recibir un listado de códigos de artículo que han modificado su stock recientemente
     *
     * @param string $Url  URL de recepción de notificaciones de cambio de stock
     * @param string $Secret  Cadena de validacion a ocupar para validar el JWT recibido en la notificación
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function stock(string $Url, string $Secret): array
    {
        $query = $this->filterParams([
            'Url' => $Url,
            'Secret' => $Secret,
        ]);
        return $this->call('GET', '/api/Subscription/Stock', $query);
    }

    /**
     * Permite suscribirse a notificaciones de modificaciones de documentos de inventario, indicando una URL en la cual recibir un listado de la información de los documentos-
     *
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function inventory(): array
    {
        $query = [];
        return $this->call('GET', '/api/Subscription/Inventory', $query);
    }

    /**
     * Permite suscribirse a notificaciones de modificaciones de pedidos, indicando una URL en la cual recibir el número y estado del pedido cuando haya sido creado/modificado.
     *
     * @param string $Url  URL de recepción de notificaciones de modificacion de pedido
     * @param string $Secret  Cadena de validacion a ocupar para validar el JWT recibido en la notificación
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function order(string $Url, string $Secret): array
    {
        $query = $this->filterParams([
            'Url' => $Url,
            'Secret' => $Secret,
        ]);
        return $this->call('GET', '/api/Subscription/Order', $query);
    }

    /**
     * Permite suscribirse a notificaciones de cambio de Productos, indicando una URL en la cual recibir un listado de códigos de artículo que han modificado su producto recientemente
     *
     * @param string $Url  URL de recepción de notificaciones de cambio de stock
     * @param string $Secret  Cadena de validacion a ocupar para validar el JWT recibido en la notificación
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function product(string $Url, string $Secret): array
    {
        $query = $this->filterParams([
            'Url' => $Url,
            'Secret' => $Secret,
        ]);
        return $this->call('GET', '/api/Subscription/Product', $query);
    }
}

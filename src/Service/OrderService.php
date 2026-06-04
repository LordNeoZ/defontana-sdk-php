<?php

declare(strict_types=1);

namespace Defontana\Sdk\Service;

use Defontana\Sdk\Model\Order\DispatchOrderInput;
use Defontana\Sdk\Model\Order\InvoiceOrderInput;
use Defontana\Sdk\Model\Order\OrderInput;
use Defontana\Sdk\Model\Order\OrderUpdateInput;

/**
 * Servicio Order: 11 endpoints.
 *
 * Generado automáticamente desde el OpenAPI spec de Defontana.
 */
final class OrderService extends AbstractService
{
    /**
     * Permite consultar información sobre un pedido
     *
     * @param int $number  Número de pedido
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function get(int $number): array
    {
        $query = $this->filterParams([
            'number' => $number,
        ]);
        return $this->call('GET', '/api/Order/Get', $query);
    }

    /**
     * Permite consultar información sobre un pedido
     *
     * @param string $number  Número de pedido
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function delete(string $number): array
    {
        $query = $this->filterParams([
            'number' => $number,
        ]);
        return $this->call('GET', '/api/Order/Delete', $query);
    }

    /**
     * Permite consultar un listado de pedidos
     *
     * @param string $FromDate  Fecha desde la cual se consultarán resultados
     * @param string $ToDate  Fecha hasta la cual se consultarán resultados
     * @param int $ItemsPerPage  Cantidad de resultados por página
     * @param int $PageNumber  Página a consultar (comienza en 0)
     * @param string|null $Status  Estado de los pedidos que se consultarán
     * @param int|null $fromNumber  Número desde el cual consultar pedidos (opcional)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function list(string $FromDate, string $ToDate, int $ItemsPerPage, int $PageNumber, ?string $Status = null, ?int $fromNumber = null): array
    {
        $query = $this->filterParams([
            'FromDate' => $FromDate,
            'ToDate' => $ToDate,
            'Status' => $Status,
            'ItemsPerPage' => $ItemsPerPage,
            'PageNumber' => $PageNumber,
            'fromNumber' => $fromNumber,
        ]);
        return $this->call('GET', '/api/Order/List', $query);
    }

    /**
     * Permite guardar pedidos asociados a la empresa.
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Order\OrderInput $body  Body JSON (Api.Defontana.Models.Order.OrderInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveOrder(array|OrderInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Order/SaveOrder', $query, $body);
    }

    /**
     * Permite modificar pedidos asociados a la empresa.
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Order\OrderUpdateInput $body  Body JSON (Api.Defontana.Models.Order.OrderUpdateInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function updateOrder(array|OrderUpdateInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Order/UpdateOrder', $query, $body);
    }

    /**
     * Permite aprobar comercialmente un pedido
     *
     * @param string $orderNumber
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function approveCommercially(string $orderNumber): array
    {
        $query = $this->filterParams([
            'orderNumber' => $orderNumber,
        ]);
        return $this->call('GET', '/api/Order/ApproveCommercially', $query);
    }

    /**
     * Permite aprobar financieramente un pedido
     *
     * @param string $orderNumber
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function approveFinancially(string $orderNumber): array
    {
        $query = $this->filterParams([
            'orderNumber' => $orderNumber,
        ]);
        return $this->call('GET', '/api/Order/ApproveFinancially', $query);
    }

    /**
     * Permite obtener el base64 del PDF de un pedido, en un formato de impresión estándar.
     *
     * @param int $folio  Folio
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getOrderStandardPDFDocumentBase64(int $folio): array
    {
        $query = $this->filterParams([
            'folio' => $folio,
        ]);
        return $this->call('GET', '/api/Order/GetOrderStandardPDFDocumentBase64', $query);
    }

    /**
     * Permite generar una guia de despacho asociada a un pedido
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Order\DispatchOrderInput $body  Body JSON (Api.Defontana.Models.Order.DispatchOrderInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function dispatchOrder(array|DispatchOrderInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Order/DispatchOrder', $query, $body);
    }

    /**
     * Permite facturar un pedido despachado previamente
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Order\InvoiceOrderInput $body  Body JSON (Api.Defontana.Models.Order.InvoiceOrderInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function invoiceOrder(array|InvoiceOrderInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Order/InvoiceOrder', $query, $body);
    }

    /**
     * Permite obtener las ordenes de compra asociadas a un pedido
     *
     * @param int $Number
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getAssociatedPurchaseOrder(int $Number): array
    {
        $query = $this->filterParams([
            'Number' => $Number,
        ]);
        return $this->call('GET', '/api/Order/GetAssociatedPurchaseOrder', $query);
    }
}

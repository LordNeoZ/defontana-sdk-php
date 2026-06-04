<?php

declare(strict_types=1);

namespace Defontana\Sdk\Service;

use Defontana\Sdk\Model\Pricing\PricingInput;

/**
 * Servicio Pricing: 4 endpoints.
 *
 * Generado automáticamente desde el OpenAPI spec de Defontana.
 */
final class PricingService extends AbstractService
{
    /**
     * Permite guardar cotizaciones asociadas a la empresa.
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Pricing\PricingInput $body  Body JSON (Api.Defontana.Models.Pricing.PricingInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function savePricing(array|PricingInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Pricing/SavePricing', $query, $body);
    }

    /**
     * Permite consultar los detalles de una cotización
     *
     * @param int $number  Número de la cotización
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getPricing(int $number): array
    {
        $query = $this->filterParams([
            'number' => $number,
        ]);
        return $this->call('GET', '/api/Pricing/GetPricing', $query);
    }

    /**
     * Permite consultar un listado de cotizaciones
     *
     * @param string $FromDate  Fecha desde la cual se consultarán resultados
     * @param string $ToDate  Fecha hasta la cual se consultarán resultados
     * @param int $ItemsPerPage  Cantidad de resultados por página
     * @param int $PageNumber  Página a consultar (comienza en 1)
     * @param int|null $Status  Estado de las cotizaciones 0 = Todos , 1 = Pendiente , 2 = Aprobados , 3 = Rechazados
     * @param int|null $fromNumber  Número desde el cual consultar cotización (opcional)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function list(string $FromDate, string $ToDate, int $ItemsPerPage, int $PageNumber, ?int $Status = null, ?int $fromNumber = null): array
    {
        $query = $this->filterParams([
            'FromDate' => $FromDate,
            'ToDate' => $ToDate,
            'Status' => $Status,
            'ItemsPerPage' => $ItemsPerPage,
            'PageNumber' => $PageNumber,
            'fromNumber' => $fromNumber,
        ]);
        return $this->call('GET', '/api/Pricing/List', $query);
    }

    /**
     * Permite cambiar el estado de una cotización (pendiente, aprobado, rechazado)
     *
     * @param int $number  Número de la cotización
     * @param int $state  Estado al cual se desea cambiar la cotización (1 = Aprobar , 2 = Rechazar , 3 = Pendiente)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function changeState(int $number, int $state): array
    {
        $query = $this->filterParams([
            'number' => $number,
            'state' => $state,
        ]);
        return $this->call('POST', '/api/Pricing/ChangeState', $query);
    }
}

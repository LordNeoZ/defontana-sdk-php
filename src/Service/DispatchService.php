<?php

declare(strict_types=1);

namespace Defontana\Sdk\Service;

use Defontana\Sdk\Model\Dispatch\DispatchGuideInputData;
use Defontana\Sdk\Model\Dispatch\SaleSaveInput;

/**
 * Servicio Dispatch: 3 endpoints.
 *
 * Generado automáticamente desde el OpenAPI spec de Defontana.
 */
final class DispatchService extends AbstractService
{
    /**
     * Permite ingresar guías de despacho (método no recomendado)
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Dispatch\SaleSaveInput $body  Body JSON (Nova.NetCore.Models.Dispatch.SaleSaveInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function insertDocument(array|SaleSaveInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Dispatch/InsertDocument', $query, $body);
    }

    /**
     * Permite ingresar guías de despacho (método recomendado)
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Dispatch\DispatchGuideInputData $body  Body JSON (Api.Defontana.Models.Dispatch.DispatchGuideInputData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function save(array|DispatchGuideInputData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Dispatch/Save', $query, $body);
    }

    /**
     * Permite ingresar guías de despacho, generando en forma asíncrona (y sin manejo de errores) su documento de inventario
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Dispatch\DispatchGuideInputData $body  Body JSON (Api.Defontana.Models.Dispatch.DispatchGuideInputData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveAsyncStockMovement(array|DispatchGuideInputData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Dispatch/SaveAsyncStockMovement', $query, $body);
    }
}

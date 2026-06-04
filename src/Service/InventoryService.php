<?php

declare(strict_types=1);

namespace Defontana\Sdk\Service;

use Defontana\Sdk\Model\Inventory\InventoryListInput;
use Defontana\Sdk\Model\Inventory\StockSaveApiInput;
use Defontana\Sdk\Model\Inventory\StockSaveInput;
use Defontana\Sdk\Model\Inventory\StockUpdateApiInput;

/**
 * Servicio Inventory: 13 endpoints.
 *
 * Generado automáticamente desde el OpenAPI spec de Defontana.
 */
final class InventoryService extends AbstractService
{
    /**
     * Permite ingresar un documento de inventario
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Inventory\StockSaveInput $body  Body JSON (Nova.NetCore.Models.Inventory.StockSaveInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function insertDocument(array|StockSaveInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Inventory/InsertDocument', $query, $body);
    }

    /**
     * Permite ingresar un documento de inventario (metodo simplificado)
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Inventory\StockSaveApiInput $body  Body JSON (Api.Defontana.Models.Inventory.StockSaveApiInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function insert(array|StockSaveApiInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Inventory/Insert', $query, $body);
    }

    /**
     * Permite ingresar un documento de inventario sin centralizacion
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Inventory\StockSaveApiInput $body  Body JSON (Api.Defontana.Models.Inventory.StockSaveApiInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function insertSkipCentralization(array|StockSaveApiInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Inventory/InsertSkipCentralization', $query, $body);
    }

    /**
     * Permite obtener los datos de un documento de inventario
     *
     * @param string|null $DocumentTypeId  Código de tipo de documento a consultar
     * @param float|null $Folio  Número del documento a consultar
     * @param int|null $FiscalYear  Año fiscal del documento
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getDocument(?string $DocumentTypeId = null, ?float $Folio = null, ?int $FiscalYear = null): array
    {
        $query = $this->filterParams([
            'DocumentTypeId' => $DocumentTypeId,
            'Folio' => $Folio,
            'FiscalYear' => $FiscalYear,
        ]);
        return $this->call('GET', '/api/Inventory/GetDocument', $query);
    }

    /**
     * Permite eliminar los datos de un documento de inventario
     *
     * @param string|null $DocumentTypeId  Código de tipo de documento
     * @param int|null $Folio  Número del documento a consultar
     * @param int|null $FiscalYear  Año fiscal del documento
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function delete(?string $DocumentTypeId = null, ?int $Folio = null, ?int $FiscalYear = null): array
    {
        $query = $this->filterParams([
            'DocumentTypeId' => $DocumentTypeId,
            'Folio' => $Folio,
            'FiscalYear' => $FiscalYear,
        ]);
        return $this->call('GET', '/api/Inventory/Delete', $query);
    }

    /**
     * Permite modificar un documento de inventario
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Inventory\StockUpdateApiInput $body  Body JSON (Api.Defontana.Models.Inventory.StockUpdateApiInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function updateDocument(array|StockUpdateApiInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Inventory/UpdateDocument', $query, $body);
    }

    /**
     * Permite modificar un documento de inventario sin centralización
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Inventory\StockUpdateApiInput $body  Body JSON (Api.Defontana.Models.Inventory.StockUpdateApiInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function updateDocumentSkipCentralization(array|StockUpdateApiInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Inventory/UpdateDocumentSkipCentralization', $query, $body);
    }

    /**
     * Permite obtener los datos de un documento de inventario a través de su ID de documento externo
     *
     * @param string|null $ExternalDocumentID  ID de documento externo a consultar
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getDocumentByExternalDocumentID(?string $ExternalDocumentID = null): array
    {
        $query = $this->filterParams([
            'ExternalDocumentID' => $ExternalDocumentID,
        ]);
        return $this->call('GET', '/api/Inventory/GetDocumentByExternalDocumentID', $query);
    }

    /**
     * Permite obtener un listado de documentos de inventario
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Inventory\InventoryListInput $body  Body JSON (Api.Defontana.Models.Inventory.InventoryListInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function list(array|InventoryListInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Inventory/List', $query, $body);
    }

    /**
     * Permite obtener los documentos de inventario modificados para las empresas suscritas
     *
     * @param string|null $fromDate  Número de lote a consultar
     * @param string|null $toDate  Código del articulo a consultar
     * @param int|null $itemsPerPage  Items por pagina
     * @param int|null $pageNumber  Número de pagina(inicia en 0)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getModifiedDocuments(?string $fromDate = null, ?string $toDate = null, ?int $itemsPerPage = null, ?int $pageNumber = null): array
    {
        $query = $this->filterParams([
            'fromDate' => $fromDate,
            'toDate' => $toDate,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Inventory/GetModifiedDocuments', $query);
    }

    /**
     * Permite obtener la información de los lotes de la empresa.
     *
     * @param string|null $batchNumber  Número de lote a consultar
     * @param string|null $productID  Código del articulo a consultar
     * @param string|null $storageID  Código de la bodega a consultar
     * @param int|null $itemsPerPage  Items por pagina
     * @param int|null $pageNumber  Número de pagina(inicia en 0)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getBatchesInfo(?string $batchNumber = null, ?string $productID = null, ?string $storageID = null, ?int $itemsPerPage = null, ?int $pageNumber = null): array
    {
        $query = $this->filterParams([
            'batchNumber' => $batchNumber,
            'productID' => $productID,
            'storageID' => $storageID,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Inventory/GetBatchesInfo', $query);
    }

    /**
     * Permite obtener información sobre el stock futuro de los productos de una empresa
     *
     * @param int $ItemsPerPage
     * @param int $Page
     * @param string|null $ProductCode
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getFutureStockInfo(int $ItemsPerPage, int $Page, ?string $ProductCode = null): array
    {
        $query = $this->filterParams([
            'ItemsPerPage' => $ItemsPerPage,
            'Page' => $Page,
            'ProductCode' => $ProductCode,
        ]);
        return $this->call('GET', '/api/Inventory/GetFutureStockInfo', $query);
    }

    /**
     * Permite obtener el listado de tipos de movimientos de inventario asociados a la empresa
     *
     * @param int $itemsPerPage  Items por página (inicia en 1)
     * @param int $pageNumber  Página de búsqueda (inicia en 1)
     * @param string|null $code  Código de tipo de movimiento de inventario
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getTypeInventoryInfo(int $itemsPerPage, int $pageNumber, ?string $code = null): array
    {
        $query = $this->filterParams([
            'code' => $code,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Inventory/GetTypeInventoryInfo', $query);
    }
}

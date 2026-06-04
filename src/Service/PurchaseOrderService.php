<?php

declare(strict_types=1);

namespace Defontana\Sdk\Service;

use Defontana\Sdk\Model\PurchaseOrder\InsertLegayReceptionDocumentInput;
use Defontana\Sdk\Model\PurchaseOrder\InsertReceptionDocumentInput;
use Defontana\Sdk\Model\PurchaseOrder\ProviderInputData;
use Defontana\Sdk\Model\PurchaseOrder\PurchaseOrderInput;
use Defontana\Sdk\Model\PurchaseOrder\RelatePurchaseDocumentInput;
use Defontana\Sdk\Model\PurchaseOrder\UpdateLegacyReceptionDocumentInput;
use Defontana\Sdk\Model\PurchaseOrder\UpdatePurchaseOrderInput;

/**
 * Servicio PurchaseOrder: 23 endpoints.
 *
 * Generado automáticamente desde el OpenAPI spec de Defontana.
 */
final class PurchaseOrderService extends AbstractService
{
    /**
     * Permite obtener un listado de órdenes de compra ingresadas al sistema
     *
     * @param string $FromDate  Fecha mínima desde la que se desea filtrar resultados
     * @param string $ToDate  Fecha máxima hasta la que se desea filtrar resultados
     * @param int $ItemsPerPage  Cantidad de elementos por página (máximo 100)
     * @param int $Page  Página a consultar (comienza en 0)
     * @param string|null $ProviderNameOrLegalCode  Filtro opcional para indicar rut o nombre de proveedor
     * @param int|null $Status  Estado de la orden de compra (0 = TODOS, 1 = INGRESADO, 2 = APROBADO, 3 = PARCIALMENTE RECEPCIONADO, 4 = COMPLETAMENTE RECEPCIONADO, 5 = CERRADO, 6 = ANULADO, 7 = APROBADO o PARCIALMENTE RECEPCIONADO, 8 = APROBADO COMERCIALMENTE, 9 = APROBADO FINANCIERAMENTE)
     * @param int|null $FromNumber  Indica un n° mínimo de las órdenes a obtener (opcional)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function list(string $FromDate, string $ToDate, int $ItemsPerPage, int $Page, ?string $ProviderNameOrLegalCode = null, ?int $Status = null, ?int $FromNumber = null): array
    {
        $query = $this->filterParams([
            'FromDate' => $FromDate,
            'ToDate' => $ToDate,
            'ItemsPerPage' => $ItemsPerPage,
            'Page' => $Page,
            'ProviderNameOrLegalCode' => $ProviderNameOrLegalCode,
            'Status' => $Status,
            'FromNumber' => $FromNumber,
        ]);
        return $this->call('GET', '/api/PurchaseOrder/List', $query);
    }

    /**
     * Permite obtener los datos en detalle de una orden de compra
     *
     * @param int $Number  Número de orden de compra
     * @param string|null $Series  Serie (opcional)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function get(int $Number, ?string $Series = null): array
    {
        $query = $this->filterParams([
            'Series' => $Series,
            'Number' => $Number,
        ]);
        return $this->call('GET', '/api/PurchaseOrder/Get', $query);
    }

    /**
     * Permite obtener el pdf de una orden de compra en un formato estandar
     *
     * @param int $Number  Número de orden de compra
     * @param string|null $Series  Serie (opcional)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getPurchaseOrderPDFDocumentBase64(int $Number, ?string $Series = null): array
    {
        $query = $this->filterParams([
            'Series' => $Series,
            'Number' => $Number,
        ]);
        return $this->call('GET', '/api/PurchaseOrder/GetPurchaseOrderPDFDocumentBase64', $query);
    }

    /**
     * Permite obtener el pdf de una orden de compra en un formato personalizado
     *
     * @param int $Number  Número de orden de compra
     * @param string|null $Series  Serie (opcional)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getPurchaseOrderCustomPDFDocumentBase64(int $Number, ?string $Series = null): array
    {
        $query = $this->filterParams([
            'Series' => $Series,
            'Number' => $Number,
        ]);
        return $this->call('GET', '/api/PurchaseOrder/GetPurchaseOrderCustomPDFDocumentBase64', $query);
    }

    /**
     * Permite obtener los documento de inventario asociados a una orden de compra.
     *
     * @param int $Number  Número de orden de compra
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getReceptionDocuments(int $Number): array
    {
        $query = $this->filterParams([
            'Number' => $Number,
        ]);
        return $this->call('GET', '/api/PurchaseOrder/GetReceptionDocuments', $query);
    }

    /**
     * Permite dejar activo un Proveedor de la empresa
     *
     * @param string $fileID
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function activateProvider(string $fileID): array
    {
        $query = $this->filterParams([
            'fileID' => $fileID,
        ]);
        return $this->call('GET', '/api/PurchaseOrder/ActivateProvider', $query);
    }

    /**
     * Permite insertar ordenes de compra
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\PurchaseOrder\PurchaseOrderInput $body  Body JSON (Api.Defontana.Models.PurchaseOrder.PurchaseOrderInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function insertPurchaseOrder(array|PurchaseOrderInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/PurchaseOrder/InsertPurchaseOrder', $query, $body);
    }

    /**
     * Permite actualizar los datos de una orden de compra
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\PurchaseOrder\UpdatePurchaseOrderInput $body  Body JSON (Api.Defontana.Models.PurchaseOrder.UpdatePurchaseOrderInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function updatePurchaseOrder(array|UpdatePurchaseOrderInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/PurchaseOrder/UpdatePurchaseOrder', $query, $body);
    }

    /**
     * Permite ingresar un documento de recepción
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\PurchaseOrder\InsertReceptionDocumentInput $body  Body JSON (Api.Defontana.Models.PurchaseOrder.InsertReceptionDocumentInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function insertReceptionDocument(array|InsertReceptionDocumentInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/PurchaseOrder/InsertReceptionDocument', $query, $body);
    }

    /**
     * Permite ingresar un documento de recepción (LEGACY)
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\PurchaseOrder\InsertLegayReceptionDocumentInput $body  Body JSON (Api.Defontana.Models.PurchaseOrder.InsertLegayReceptionDocumentInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function insertLegacyReceptionDocument(array|InsertLegayReceptionDocumentInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/PurchaseOrder/InsertLegacyReceptionDocument', $query, $body);
    }

    /**
     * Permite modificar un documento de recepción (LEGACY)
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\PurchaseOrder\UpdateLegacyReceptionDocumentInput $body  Body JSON (Api.Defontana.Models.PurchaseOrder.UpdateLegacyReceptionDocumentInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function updateLegacyReceptionDocument(array|UpdateLegacyReceptionDocumentInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/PurchaseOrder/UpdateLegacyReceptionDocument', $query, $body);
    }

    /**
     * Permite eliminar una recepción de servicios
     *
     * @param string|null $Number  Numero de recepción
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function deleteLegacyReceptionDocument(?string $Number = null): array
    {
        $query = $this->filterParams([
            'Number' => $Number,
        ]);
        return $this->call('GET', '/api/PurchaseOrder/DeleteLegacyReceptionDocument', $query);
    }

    /**
     * Obtiene la información de los proveedores asociados a la empresa.
     *
     * @param mixed $status  0=Todos, 1=Activos, 2=Inactivos
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de página (inicia en 0)
     * @param string|null $legalCode  Código legal
     * @param string|null $description  Nombre
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getProviders(mixed $status, int $itemsPerPage, int $pageNumber, ?string $legalCode = null, ?string $description = null): array
    {
        $query = $this->filterParams([
            'legalCode' => $legalCode,
            'description' => $description,
            'status' => $status,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/PurchaseOrder/GetProviders', $query);
    }

    /**
     * Obtiene los tipos de conceptos de productos
     *
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de página (inicia en 0)
     * @param string|null $concept  Concepto
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getConceptTypeItems(int $itemsPerPage, int $pageNumber, ?string $concept = null): array
    {
        $query = $this->filterParams([
            'concept' => $concept,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/PurchaseOrder/GetConceptTypeItems', $query);
    }

    /**
     * Obtiene la información de los proveedores asociados a la empresa con el filtro por ID de ficha.
     *
     * @param mixed $status  0=Todos, 1=Activos, 2=Inactivos
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de página (inicia en 0)
     * @param string|null $fileID  Codigo de Ficha
     * @param string|null $description  Nombre
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getProvidersByFileID(mixed $status, int $itemsPerPage, int $pageNumber, ?string $fileID = null, ?string $description = null): array
    {
        $query = $this->filterParams([
            'fileID' => $fileID,
            'description' => $description,
            'status' => $status,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/PurchaseOrder/GetProvidersByFileID', $query);
    }

    /**
     * Permite relacionar documentos de compra a una OC
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\PurchaseOrder\RelatePurchaseDocumentInput $body  Body JSON (Api.Defontana.Models.PurchaseOrder.RelatePurchaseDocumentInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function relatePurchaseDocument(array|RelatePurchaseDocumentInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/PurchaseOrder/RelatePurchaseDocument', $query, $body);
    }

    /**
     * Permite registrar proveedores en la empresa.
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\PurchaseOrder\ProviderInputData $body  Body JSON (Api.Defontana.Models.PurchaseOrder.ProviderInputData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveProvider(array|ProviderInputData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/PurchaseOrder/SaveProvider', $query, $body);
    }

    /**
     * Permite la modificación de un proveedor de la empresa.
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\PurchaseOrder\ProviderInputData $body  Body JSON (Api.Defontana.Models.PurchaseOrder.ProviderInputData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function updateProvider(array|ProviderInputData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/PurchaseOrder/UpdateProvider', $query, $body);
    }

    /**
     * Permite modificar el estado de una orden de compra
     *
     * @param int $Number  Número de orden de compra
     * @param int $Status  Estado de la orden de compra (2 = APROBADO, 3 = PARCIALMENTE RECEPCIONADO, 4 = COMPLETAMENTE RECEPCIONADO, 5 = CERRADO, 6 = ANULADO, 7 = REVERTIR OC)
     * @param string|null $Series  Serie (opcional)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function updateState(int $Number, int $Status, ?string $Series = null): array
    {
        $query = $this->filterParams([
            'Series' => $Series,
            'Number' => $Number,
            'Status' => $Status,
        ]);
        return $this->call('GET', '/api/PurchaseOrder/UpdateState', $query);
    }

    /**
     * Obtiene información específica de un producto
     *
     * @param string|null $Code  Código del artículo a consultar
     * @param bool|null $IsService  Indica si se consultará por un servicio o artículo
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getProduct(?string $Code = null, ?bool $IsService = null): array
    {
        $query = $this->filterParams([
            'Code' => $Code,
            'IsService' => $IsService,
        ]);
        return $this->call('GET', '/api/PurchaseOrder/GetProduct', $query);
    }

    /**
     * Aprueba comercialmente una orden de compra
     *
     * @param float $number  Número de la orden
     * @param string|null $series  Serie de la orden (opcional)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function approveCommercial(float $number, ?string $series = null): array
    {
        $query = $this->filterParams([
            'series' => $series,
            'number' => $number,
        ]);
        return $this->call('POST', '/api/PurchaseOrder/ApproveCommercial', $query);
    }

    /**
     * Aprueba financieramente una orden de compra
     *
     * @param float $number  Número de la orden
     * @param string|null $series  Serie de la orden (opcional)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function approveFinancial(float $number, ?string $series = null): array
    {
        $query = $this->filterParams([
            'series' => $series,
            'number' => $number,
        ]);
        return $this->call('POST', '/api/PurchaseOrder/ApproveFinancial', $query);
    }

    /**
     * Obtiene los tipos de proveedores asociados a un tipo de documento.
     *
     * @param string $documentType  Codigo de tipo de documento
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de página (inicia en 1)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getProviderType(string $documentType, int $itemsPerPage, int $pageNumber): array
    {
        $query = $this->filterParams([
            'documentType' => $documentType,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/PurchaseOrder/GetProviderType', $query);
    }
}

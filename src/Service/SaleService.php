<?php

declare(strict_types=1);

namespace Defontana\Sdk\Service;

use Defontana\Sdk\Model\Dispatch\SaleSaveInput;
use Defontana\Sdk\Model\Sale\AutomaticSimpleSale;
use Defontana\Sdk\Model\Sale\CategoryInputData;
use Defontana\Sdk\Model\Sale\ClientInputData;
use Defontana\Sdk\Model\Sale\ContactSaveData;
use Defontana\Sdk\Model\Sale\ContactUpdateData;
use Defontana\Sdk\Model\Sale\CreditNoteInputData;
use Defontana\Sdk\Model\Sale\CreditNotePOSInputData;
use Defontana\Sdk\Model\Sale\DebitNoteInput;
use Defontana\Sdk\Model\Sale\DeleteProductInputData;
use Defontana\Sdk\Model\Sale\ElectronicDocumentInput;
use Defontana\Sdk\Model\Sale\ExportSaleInputData;
use Defontana\Sdk\Model\Sale\ExtendedClientInput;
use Defontana\Sdk\Model\Sale\GlossCreditNoteInput;
use Defontana\Sdk\Model\Sale\GrossAmountsSaleInput;
use Defontana\Sdk\Model\Sale\LogNewPDFInput;
use Defontana\Sdk\Model\Sale\MultiComissionSaleInput;
use Defontana\Sdk\Model\Sale\PriceListInputData;
use Defontana\Sdk\Model\Sale\ProductExtendedInputData;
use Defontana\Sdk\Model\Sale\ProductInputData;
use Defontana\Sdk\Model\Sale\ProductObjectList;
use Defontana\Sdk\Model\Sale\ProductPackInputData;
use Defontana\Sdk\Model\Sale\RateInputData;
use Defontana\Sdk\Model\Sale\SaleCustomInputData;
use Defontana\Sdk\Model\Sale\SaleInputData;
use Defontana\Sdk\Model\Sale\SalePosInputData;
use Defontana\Sdk\Model\Sale\SaveLiqFactInput;
use Defontana\Sdk\Model\Sale\SellerinputData;
use Defontana\Sdk\Model\Sale\SimplifiedSaleInput;
use Defontana\Sdk\Model\Sale\TypeCreditNoteInput;
use Defontana\Sdk\Model\Sale\TypeCreditNotePOSInput;

/**
 * Servicio Sale: 113 endpoints.
 *
 * Generado automáticamente desde el OpenAPI spec de Defontana.
 */
final class SaleService extends AbstractService
{
    /**
     * Permite descargar un PDF de un documento de ventas, utilizando el formato de impresión tradicional del ERP
     *
     * @param string $documentType  Código de Tipo de Documento
     * @param int $folio  Folio
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getPDFDocumentBase64(string $documentType, int $folio): array
    {
        $query = $this->filterParams([
            'documentType' => $documentType,
            'folio' => $folio,
        ]);
        return $this->call('GET', '/api/Sale/GetPDFDocumentBase64', $query);
    }

    /**
     * Permite Descargar un PDF de un documento de venta, con el formato de "descarga rápida" del módulo de ventas
     *
     * @param string $documentType  Código de Tipo de Documento
     * @param int $folio  Folio
     * @param bool|null $isCedible  isCedible
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getNewPDFDocumentBase64(string $documentType, int $folio, ?bool $isCedible = null): array
    {
        $query = $this->filterParams([
            'documentType' => $documentType,
            'folio' => $folio,
            'isCedible' => $isCedible,
        ]);
        return $this->call('GET', '/api/Sale/GetNewPDFDocumentBase64', $query);
    }

    /**
     * Permite visualizar o descargar en el navegador el PDF de un documento de venta, con el formato de "descarga rápida" del módulo de ventas
     *
     * @param string $data  Datos encriptados del documento a descargar
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function downloadNewPDFDocument(string $data): array
    {
        $query = $this->filterParams([
            'data' => $data,
        ]);
        return $this->call('GET', '/api/Sale/DownloadNewPDFDocument', $query);
    }

    /**
     * Permite Descargar un PDF de un documento de venta, en un formato de impresión de 8 cms generalmente usado en puntos de venta
     *
     * @param string $documentType  Código de Tipo de Documento
     * @param int $folio  Folio
     * @param string $siiUnit  Unidad del SII
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function get8CmsPDFDocumentBase64(string $documentType, int $folio, string $siiUnit): array
    {
        $query = $this->filterParams([
            'documentType' => $documentType,
            'folio' => $folio,
            'siiUnit' => $siiUnit,
        ]);
        return $this->call('GET', '/api/Sale/Get8CmsPDFDocumentBase64', $query);
    }

    /**
     * Permite Descargar un PDF de un documento de venta, en un formato de impresión de 8 cms similar al de Tivendo Defontana
     *
     * @param string $documentType  Código de Tipo de Documento
     * @param int $folio  Folio
     * @param string $siiUnit  Unidad del SII
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function get8CmsTivendoPDFDocumentBase64(string $documentType, int $folio, string $siiUnit): array
    {
        $query = $this->filterParams([
            'documentType' => $documentType,
            'folio' => $folio,
            'siiUnit' => $siiUnit,
        ]);
        return $this->call('GET', '/api/Sale/Get8CmsTivendoPDFDocumentBase64', $query);
    }

    /**
     * Permite descargar el PDF de un documento de venta en un formato alternativo de impresión en 8 cms.
     *
     * @param string $documentType  Código de Tipo de Documento
     * @param int $folio  Folio
     * @param string $siiUnit  Unidad del SII
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function get8CmsPDFAlternativeFormatBase64(string $documentType, int $folio, string $siiUnit): array
    {
        $query = $this->filterParams([
            'documentType' => $documentType,
            'folio' => $folio,
            'siiUnit' => $siiUnit,
        ]);
        return $this->call('GET', '/api/Sale/Get8CmsPDFAlternativeFormatBase64', $query);
    }

    /**
     * Permite Descargar un PDF de un documento de venta para el ecommerce.
     *
     * @param string $companyID  CompanyID de Ecommerce
     * @param int $orderID  ID Order
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getEcommercePDFDocumentBase64(string $companyID, int $orderID): array
    {
        $query = $this->filterParams([
            'companyID' => $companyID,
            'orderID' => $orderID,
        ]);
        return $this->call('GET', '/api/Sale/GetEcommercePDFDocumentBase64', $query);
    }

    /**
     * Permite Descargar un PDF de un documento de venta, en un formato de impresión estándar.
     *
     * @param string $documentType  Código de Tipo de Documento
     * @param int $folio  Folio
     * @param string $siiUnit  Unidad del SII
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getPEStandardPDFDocumentBase64(string $documentType, int $folio, string $siiUnit): array
    {
        $query = $this->filterParams([
            'documentType' => $documentType,
            'folio' => $folio,
            'siiUnit' => $siiUnit,
        ]);
        return $this->call('GET', '/api/Sale/GetPEStandardPDFDocumentBase64', $query);
    }

    /**
     * Permite Descargar un PDF de un documento de venta, en un formato de impresión estándar.
     *
     * @param string $documentType  Código de Tipo de Documento
     * @param int $folio  Folio
     * @param string $siiUnit  Unidad del SII
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getStandardPDFDocumentBase64(string $documentType, int $folio, string $siiUnit): array
    {
        $query = $this->filterParams([
            'documentType' => $documentType,
            'folio' => $folio,
            'siiUnit' => $siiUnit,
        ]);
        return $this->call('GET', '/api/Sale/GetStandardPDFDocumentBase64', $query);
    }

    /**
     * Obtiene la información de los clientes asociados a la empresa.
     *
     * @param mixed $status  0=Todos, 1=Activos, 2=Inactivos
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de página
     * @param string|null $legalCode  Código legal
     * @param string|null $description  Nombre
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getClients(mixed $status, int $itemsPerPage, int $pageNumber, ?string $legalCode = null, ?string $description = null): array
    {
        $query = $this->filterParams([
            'legalCode' => $legalCode,
            'description' => $description,
            'status' => $status,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Sale/GetClients', $query);
    }

    /**
     * Obtiene la información de los clientes asociados a la empresa con el filtro por ID de ficha.
     *
     * @param mixed $status  0=Todos, 1=Activos, 2=Inactivos
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de página
     * @param string|null $fileID  Código de ficha
     * @param string|null $description  Nombre
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getClientsByFileID(mixed $status, int $itemsPerPage, int $pageNumber, ?string $fileID = null, ?string $description = null): array
    {
        $query = $this->filterParams([
            'fileID' => $fileID,
            'description' => $description,
            'status' => $status,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Sale/GetClientsByFileID', $query);
    }

    /**
     * Obtiene la información de los clientes asociados a la empresa, método alternativo para POS.
     *
     * @param mixed $status  0=Todos, 1=Activos, 2=Inactivos
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de página
     * @param string|null $legalCode  Código legal
     * @param string|null $description  Nombre
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getClientsPos(mixed $status, int $itemsPerPage, int $pageNumber, ?string $legalCode = null, ?string $description = null): array
    {
        $query = $this->filterParams([
            'legalCode' => $legalCode,
            'description' => $description,
            'status' => $status,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Sale/GetClientsPos', $query);
    }

    /**
     * Permite obtener el listado de los vendedores asociados a la empresa
     *
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de página
     * @param string|null $code  Identificador del vendedor
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getSellers(int $itemsPerPage, int $pageNumber, ?string $code = null): array
    {
        $query = $this->filterParams([
            'code' => $code,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Sale/GetSellers', $query);
    }

    /**
     * Permite obtener el listado de los vendedores asociados a la empresa
     *
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de página
     * @param string|null $mail  mail del vendedor
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getSellersByMail(int $itemsPerPage, int $pageNumber, ?string $mail = null): array
    {
        $query = $this->filterParams([
            'mail' => $mail,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Sale/GetSellersByMail', $query);
    }

    /**
     * Permite obtener el listado de locales asociados a la empresa
     *
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de página
     * @param string|null $code  Código del local
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getShops(int $itemsPerPage, int $pageNumber, ?string $code = null): array
    {
        $query = $this->filterParams([
            'code' => $code,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Sale/GetShops', $query);
    }

    /**
     * Permite obtener el listado de lista de precios asociadas a la empresa
     *
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de página
     * @param float|null $PriceListID  Código de la lista de precio
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getPriceList(int $itemsPerPage, int $pageNumber, ?float $PriceListID = null): array
    {
        $query = $this->filterParams([
            'PriceListID' => $PriceListID,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Sale/GetPriceList', $query);
    }

    /**
     * Permite obtener los productos y sus precios de una lista de precios en especifico.
     *
     * @param float $PriceListID  Código de la lista de precio
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de página
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getPriceListDetail(float $PriceListID, int $itemsPerPage, int $pageNumber): array
    {
        $query = $this->filterParams([
            'PriceListID' => $PriceListID,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Sale/GetPriceListDetail', $query);
    }

    /**
     * Permite obtener un listado de los rubros.
     *
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de página
     * @param float|null $rubroID  Código del rubro
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getRubro(int $itemsPerPage, int $pageNumber, ?float $rubroID = null): array
    {
        $query = $this->filterParams([
            'rubroID' => $rubroID,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Sale/GetRubro', $query);
    }

    /**
     * Permite obtener el listado de bodegas asociado a la empresa
     *
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de página
     * @param string|null $code  Código de la bodega
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getStorages(int $itemsPerPage, int $pageNumber, ?string $code = null): array
    {
        $query = $this->filterParams([
            'code' => $code,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Sale/GetStorages', $query);
    }

    /**
     * Permite obtener el listado de documentos asociados a la empresa
     *
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de página
     * @param string|null $code  Código del documento
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getDocumentInfo(int $itemsPerPage, int $pageNumber, ?string $code = null): array
    {
        $query = $this->filterParams([
            'code' => $code,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Sale/GetDocumentInfo', $query);
    }

    /**
     * Permite obtener la configuración de análisis de los documentos.
     *
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de página
     * @param string|null $code  Código del documento
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getDocumentAnalysis(int $itemsPerPage, int $pageNumber, ?string $code = null): array
    {
        $query = $this->filterParams([
            'code' => $code,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Sale/GetDocumentAnalysis', $query);
    }

    /**
     * Permite obtener la configuración de articulos
     *
     * @param float|null $id  Código de la clase
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getProductConfig(?float $id = null): array
    {
        $query = $this->filterParams([
            'id' => $id,
        ]);
        return $this->call('GET', '/api/Sale/GetProductConfig', $query);
    }

    /**
     * Permite obtener el último folio utilizado.
     *
     * @param string|null $documentType
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getLastUsedFolio(?string $documentType = null): array
    {
        $query = $this->filterParams([
            'documentType' => $documentType,
        ]);
        return $this->call('GET', '/api/Sale/GetLastUsedFolio', $query);
    }

    /**
     * Permite obtener las familias de categorías Legacy de artículos
     *
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getLegacyCategories(): array
    {
        $query = [];
        return $this->call('GET', '/api/Sale/GetLegacyCategories', $query);
    }

    /**
     * Permite obtener las familias de categorías Legacy de servicios
     *
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getServicesLegacyCategories(): array
    {
        $query = [];
        return $this->call('GET', '/api/Sale/GetServicesLegacyCategories', $query);
    }

    /**
     * Permite obtener las categorías registradas de una empresa
     *
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de página
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getCategories(int $itemsPerPage, int $pageNumber): array
    {
        $query = $this->filterParams([
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Sale/GetCategories', $query);
    }

    /**
     * Permite obtener los productos por categoría registrados en la empresa
     *
     * @param string $categoryID  ID de categoría
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de página
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getProductsByCategory(string $categoryID, int $itemsPerPage, int $pageNumber): array
    {
        $query = $this->filterParams([
            'categoryID' => $categoryID,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Sale/GetProductsByCategory', $query);
    }

    /**
     * Permite obtener la información de los productos asociados a la empresa.
     *
     * @param mixed $status  0=Todos, 1=Activos, 2=Inactivos
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de página
     * @param string|null $code  Código
     * @param string|null $description  Descripción
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getproducts(mixed $status, int $itemsPerPage, int $pageNumber, ?string $code = null, ?string $description = null): array
    {
        $query = $this->filterParams([
            'code' => $code,
            'description' => $description,
            'status' => $status,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Sale/Getproducts', $query);
    }

    /**
     * Permite obtener los articulos asociados a un pack.
     *
     * @param string $code  Código
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getProductsByPack(string $code): array
    {
        $query = $this->filterParams([
            'code' => $code,
        ]);
        return $this->call('GET', '/api/Sale/GetProductsByPack', $query);
    }

    /**
     * Permite obtener los códigos de packs registrados en la empresa
     *
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getPacks(): array
    {
        $query = [];
        return $this->call('GET', '/api/Sale/GetPacks', $query);
    }

    /**
     * Permite obtener la información de las series de un producto.
     *
     * @param string $code  Código de serie
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getAvailableSeries(string $code): array
    {
        $query = $this->filterParams([
            'code' => $code,
        ]);
        return $this->call('GET', '/api/Sale/GetAvailableSeries', $query);
    }

    /**
     * Permite obtener el código de los productos y stock asociados a una bodega.
     *
     * @param string $storageID  Código de la bodega a consultar
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de página
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getStorageStock(string $storageID, int $itemsPerPage, int $pageNumber): array
    {
        $query = $this->filterParams([
            'storageID' => $storageID,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Sale/GetStorageStock', $query);
    }

    /**
     * Permite obtener las propiedades configurables de un producto
     *
     * @param mixed $status
     * @param int $itemsPerPage
     * @param int $pageNumber
     * @param string|null $code
     * @param string|null $description
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getProductProperties(mixed $status, int $itemsPerPage, int $pageNumber, ?string $code = null, ?string $description = null): array
    {
        $query = $this->filterParams([
            'code' => $code,
            'description' => $description,
            'status' => $status,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Sale/GetProductProperties', $query);
    }

    /**
     * Permite obtener información simplificada de los productos asociados a la empresa
     *
     * @param mixed $status
     * @param int $itemsPerPage
     * @param int $pageNumber
     * @param string|null $code
     * @param string|null $description
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getSimpleProducts(mixed $status, int $itemsPerPage, int $pageNumber, ?string $code = null, ?string $description = null): array
    {
        $query = $this->filterParams([
            'code' => $code,
            'description' => $description,
            'status' => $status,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Sale/GetSimpleProducts', $query);
    }

    /**
     * Permite la consulta de un grupo de artículos divididos por su código
     *
     * @param int $itemsPerPage
     * @param int $pageNumber
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\ProductObjectList $body  Body JSON (Api.Defontana.Models.Sale.ProductObjectList)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getProductsGroup(int $itemsPerPage, int $pageNumber, array|ProductObjectList $body): array
    {
        $query = $this->filterParams([
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('POST', '/api/Sale/GetProductsGroup', $query, $body);
    }

    /**
     * Permite la consulta de multiples productos mediante su codigo.
     *
     * @param int $itemsPerPage
     * @param int $pageNumber
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\ProductObjectList $body  Body JSON (Api.Defontana.Models.Sale.ProductObjectList)
     * @param bool|null $getPacks
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getProductsPOSByCode(int $itemsPerPage, int $pageNumber, array|ProductObjectList $body, ?bool $getPacks = null): array
    {
        $query = $this->filterParams([
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
            'getPacks' => $getPacks,
        ]);
        return $this->call('POST', '/api/Sale/GetProductsPOSByCode', $query, $body);
    }

    /**
     * Permite la consulta de artículos para POS
     *
     * @param mixed $status  Estado del producto
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de Página
     * @param string|null $code  Código del producto
     * @param string|null $description  Descripción del producto
     * @param bool|null $getPacks
     * @param mixed|null $availableForSale
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getproductsPOS(mixed $status, int $itemsPerPage, int $pageNumber, ?string $code = null, ?string $description = null, ?bool $getPacks = null, mixed $availableForSale = null): array
    {
        $query = $this->filterParams([
            'code' => $code,
            'description' => $description,
            'status' => $status,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
            'getPacks' => $getPacks,
            'availableForSale' => $availableForSale,
        ]);
        return $this->call('GET', '/api/Sale/GetproductsPOS', $query);
    }

    /**
     * Permite la consulta de multiples articulos mediante su codigo de barra.
     *
     * @param int $itemsPerPage
     * @param int $pageNumber
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\ProductObjectList $body  Body JSON (Api.Defontana.Models.Sale.ProductObjectList)
     * @param bool|null $getPacks
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getProductsPOSByBarCode(int $itemsPerPage, int $pageNumber, array|ProductObjectList $body, ?bool $getPacks = null): array
    {
        $query = $this->filterParams([
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
            'getPacks' => $getPacks,
        ]);
        return $this->call('POST', '/api/Sale/GetProductsPOSByBarCode', $query, $body);
    }

    /**
     * Permite obtener información sobre los servicios asociados a la empresa.
     *
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de página
     * @param string|null $code  Código del servicio
     * @param string|null $description  Descripción del servicio
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getServices(int $itemsPerPage, int $pageNumber, ?string $code = null, ?string $description = null): array
    {
        $query = $this->filterParams([
            'code' => $code,
            'description' => $description,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Sale/GetServices', $query);
    }

    /**
     * Permite obtener las comunas que irán asociadas al cliente.
     *
     * @param string|null $State
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getDistricts(?string $State = null): array
    {
        $query = $this->filterParams([
            'State' => $State,
        ]);
        return $this->call('GET', '/api/Sale/GetDistricts', $query);
    }

    /**
     * Permite consultar las condiciones de pago que posee la empresa
     *
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getPaymentConditions(): array
    {
        $query = [];
        return $this->call('GET', '/api/Sale/GetPaymentConditions', $query);
    }

    /**
     * Permite consultar los tipos de moneda, tasa de cambio y su fecha
     *
     * @param string $coinId
     * @param string $fromDate
     * @param string $toDate
     * @param int $itemsPerPage
     * @param int $pageNumber
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getCoinsId(string $coinId, string $fromDate, string $toDate, int $itemsPerPage, int $pageNumber): array
    {
        $query = $this->filterParams([
            'coinId' => $coinId,
            'fromDate' => $fromDate,
            'toDate' => $toDate,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Sale/GetCoinsId', $query);
    }

    /**
     * Permite registrar una nueva tasa de cambio
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\RateInputData $body  Body JSON (Api.Defontana.Models.Sale.RateInputData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveExchangeRate(array|RateInputData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/SaveExchangeRate', $query, $body);
    }

    /**
     * Permite consultar los impuestos que posee la empresa
     *
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getTaxes(): array
    {
        $query = [];
        return $this->call('GET', '/api/Sale/GetTaxes', $query);
    }

    /**
     * Permite obtener información sobre los campos personalizables de un tipo de documento.
     *
     * @param string $documentID  Código del tipo de documento
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getCustomFields(string $documentID): array
    {
        $query = $this->filterParams([
            'documentID' => $documentID,
        ]);
        return $this->call('GET', '/api/Sale/GetCustomFields', $query);
    }

    /**
     * Permite consultar por un documento en particular.
     *
     * @param string $documentType  Especifia el id del tipo de documento a consultar
     * @param int $number  Especifica el folio del documento a consultar
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getSale(string $documentType, int $number): array
    {
        $query = $this->filterParams([
            'documentType' => $documentType,
            'number' => $number,
        ]);
        return $this->call('GET', '/api/Sale/GetSale', $query);
    }

    /**
     * Permite Obtener los folios disponibles por el tipo de documento Registrado
     *
     * @param string|null $documentIds  Codigo de Documento (33,34,39,41,43,56,61,110,111,112)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getCafSummary(?string $documentIds = null): array
    {
        $query = $this->filterParams([
            'documentIds' => $documentIds,
        ]);
        return $this->call('GET', '/api/Sale/GetCafSummary', $query);
    }

    /**
     * Permite consultar los documentos asociados a una venta.
     *
     * @param string $documentType  Especifia el id del tipo de documento a consultar
     * @param float $number  Especifica el folio del documento a consultar
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getAssociatedDocumentsBySale(string $documentType, float $number): array
    {
        $query = $this->filterParams([
            'documentType' => $documentType,
            'number' => $number,
        ]);
        return $this->call('GET', '/api/Sale/GetAssociatedDocumentsBySale', $query);
    }

    /**
     * Permite obtener los movimientos de ventas en un rango de fechas
     *
     * @param string $initialDate  Fecha inicial
     * @param string $endingDate  Fecha Final
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de página
     * @param mixed|null $status  0=Todos, 1=Centralizados, 2=Anulados
     * @param string|null $documentType  Tipo de documento
     * @param string|null $fromEntryDate  Fecha de ingreso documento
     * @param string|null $toEntryDate  Fecha de egreso documento
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getSalebyDate(string $initialDate, string $endingDate, int $itemsPerPage, int $pageNumber, mixed $status = null, ?string $documentType = null, ?string $fromEntryDate = null, ?string $toEntryDate = null): array
    {
        $query = $this->filterParams([
            'initialDate' => $initialDate,
            'endingDate' => $endingDate,
            'status' => $status,
            'documentType' => $documentType,
            'fromEntryDate' => $fromEntryDate,
            'toEntryDate' => $toEntryDate,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Sale/GetSalebyDate', $query);
    }

    /**
     * Permite obtener un documento de venta en base a un documento asociado a la misma
     *
     * @param string $associatedDocumentType  Código de tipo de documento asociado (52 = guía de despacho electrónica, 801 = orden de compra, 802 = pedido, etc.)
     * @param float $number  Número de documento asociado
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getSaleByAssociatedDocument(string $associatedDocumentType, float $number): array
    {
        $query = $this->filterParams([
            'associatedDocumentType' => $associatedDocumentType,
            'number' => $number,
        ]);
        return $this->call('GET', '/api/Sale/GetSaleByAssociatedDocument', $query);
    }

    /**
     * Permite obtener un documento de venta en base a un ID de documento externo
     *
     * @param string $externalDocumentID  ID de documento externo a consultar
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getSaleByExternalDocumentID(string $externalDocumentID): array
    {
        $query = $this->filterParams([
            'externalDocumentID' => $externalDocumentID,
        ]);
        return $this->call('GET', '/api/Sale/GetSaleByExternalDocumentID', $query);
    }

    /**
     * Permite obtener el estado del SII de un documento de venta
     *
     * @param string $documentType
     * @param int $number
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getSIIState(string $documentType, int $number): array
    {
        $query = $this->filterParams([
            'documentType' => $documentType,
            'number' => $number,
        ]);
        return $this->call('GET', '/api/Sale/GetSIIState', $query);
    }

    /**
     * Permite obtener el xml de un documento de venta
     *
     * @param string $documentType
     * @param int $number
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getXMLDocumentBase64(string $documentType, int $number): array
    {
        $query = $this->filterParams([
            'documentType' => $documentType,
            'number' => $number,
        ]);
        return $this->call('GET', '/api/Sale/GetXMLDocumentBase64', $query);
    }

    /**
     * Lista documentos tipo LIQFACT (código SII 43) en un rango de fechas
     *
     * @param string $initialDate
     * @param string $endingDate
     * @param int $itemsPerPage
     * @param int $pageNumber
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getLiqFactByDate(string $initialDate, string $endingDate, int $itemsPerPage, int $pageNumber): array
    {
        $query = $this->filterParams([
            'initialDate' => $initialDate,
            'endingDate' => $endingDate,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Sale/GetLiqFactByDate', $query);
    }

    /**
     * Anula un documento tipo LIQFACT
     *
     * @param string $documentTypeId
     * @param int $folio
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function anulaLiqFact(string $documentTypeId, int $folio): array
    {
        $query = $this->filterParams([
            'documentTypeId' => $documentTypeId,
            'folio' => $folio,
        ]);
        return $this->call('POST', '/api/Sale/AnulaLiqFact', $query);
    }

    /**
     * Obtiene el detalle de un documento tipo LIQFACT (código SII 43)
     *
     * @param string $documentType
     * @param int $number
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getLiqFactDetail(string $documentType, int $number): array
    {
        $query = $this->filterParams([
            'documentType' => $documentType,
            'number' => $number,
        ]);
        return $this->call('GET', '/api/Sale/GetLiqFactDetail', $query);
    }

    /**
     * Permite grabar un documento de Liquidación Factura Electrónica (LIQFACT)
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\SaveLiqFactInput $body  Body JSON (Api.Defontana.Models.Sale.SaveLiqFactInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveLiqFact(array|SaveLiqFactInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/SaveLiqFact', $query, $body);
    }

    /**
     * Permite registrar clientes en la empresa.
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\ClientInputData $body  Body JSON (Api.Defontana.Models.Sale.ClientInputData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveClient(array|ClientInputData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/SaveClient', $query, $body);
    }

    /**
     * Permite registrar vendedores en la empresa.
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\SellerinputData $body  Body JSON (Api.Defontana.Models.Sale.SellerinputData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveSeller(array|SellerinputData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/SaveSeller', $query, $body);
    }

    /**
     * Permite activar un cliente dentro de la empresa.
     *
     * @param string $fileID
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function activateClient(string $fileID): array
    {
        $query = $this->filterParams([
            'fileID' => $fileID,
        ]);
        return $this->call('GET', '/api/Sale/ActivateClient', $query);
    }

    /**
     * Permite desactivar a un cliente registrado en la empresa
     *
     * @param string $fileID  Codigo interno del cliente
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function desactivateClient(string $fileID): array
    {
        $query = $this->filterParams([
            'fileID' => $fileID,
        ]);
        return $this->call('GET', '/api/Sale/DesactivateClient', $query);
    }

    /**
     * Método alternativo para registrar clientes
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\ExtendedClientInput $body  Body JSON (Api.Defontana.Models.Sale.ExtendedClientInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveClientExtended(array|ExtendedClientInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/SaveClientExtended', $query, $body);
    }

    /**
     * Permite actualizar datos de un cliente
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\ExtendedClientInput $body  Body JSON (Api.Defontana.Models.Sale.ExtendedClientInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function updateClient(array|ExtendedClientInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/UpdateClient', $query, $body);
    }

    /**
     * Permite asignar un rol a un usuario
     *
     * @param string $fileID  Código de ficha
     * @param int $rol  Asignar rol a usuario (2 = Cliente, 3 = Proveedor, 4 = Empleado)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function updateRol(string $fileID, int $rol): array
    {
        $query = $this->filterParams([
            'fileID' => $fileID,
            'rol' => $rol,
        ]);
        return $this->call('GET', '/api/Sale/UpdateRol', $query);
    }

    /**
     * Permite eliminar un cliente
     *
     * @param string|null $ClientID  ID de Ficha del Cliente
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function removeClient(?string $ClientID = null): array
    {
        $query = $this->filterParams([
            'ClientID' => $ClientID,
        ]);
        return $this->call('GET', '/api/Sale/RemoveClient', $query);
    }

    /**
     * Permite registrar un artículo o servicio en la empresa.
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\ProductInputData $body  Body JSON (Api.Defontana.Models.Sale.ProductInputData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveProduct(array|ProductInputData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/SaveProduct', $query, $body);
    }

    /**
     * Permite guardar un producto con el código externo e interno
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\ProductExtendedInputData $body  Body JSON (Api.Defontana.Models.Sale.ProductExtendedInputData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveProductExtended(array|ProductExtendedInputData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/SaveProductExtended', $query, $body);
    }

    /**
     * Permite dejar inactivo un artículo o servicio
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\DeleteProductInputData $body  Body JSON (Api.Defontana.Models.Sale.DeleteProductInputData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function removeProduct(array|DeleteProductInputData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/RemoveProduct', $query, $body);
    }

    /**
     * Permite dejar activo un artículo o servicio
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\DeleteProductInputData $body  Body JSON (Api.Defontana.Models.Sale.DeleteProductInputData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function activateProduct(array|DeleteProductInputData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/ActivateProduct', $query, $body);
    }

    /**
     * Permite actualizar la información de un artículo
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\ProductExtendedInputData $body  Body JSON (Api.Defontana.Models.Sale.ProductExtendedInputData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function updateProduct(array|ProductExtendedInputData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/UpdateProduct', $query, $body);
    }

    /**
     * Permite registrar un pack de artículos para la empresa
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\ProductPackInputData $body  Body JSON (Api.Defontana.Models.Sale.ProductPackInputData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveProductPack(array|ProductPackInputData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/SaveProductPack', $query, $body);
    }

    /**
     * Permite guardar una nueva lista de precios
     *
     * @param float $priceListId  Identificador de la lista de precios
     * @param string $description  Descripción de la lista de precios
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function savePriceList(float $priceListId, string $description): array
    {
        $query = $this->filterParams([
            'priceListId' => $priceListId,
            'description' => $description,
        ]);
        return $this->call('POST', '/api/Sale/SavePriceList', $query);
    }

    /**
     * Permite agregar un artículo a una lista de precios
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\PriceListInputData $body  Body JSON (Api.Defontana.Models.Sale.PriceListInputData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveProductPriceList(array|PriceListInputData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/SaveProductPriceList', $query, $body);
    }

    /**
     * Permite el ingreso de un documento de venta a través del POS
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\SalePosInputData $body  Body JSON (Api.Defontana.Models.Sale.SalePosInputData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveSalePos(array|SalePosInputData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/SaveSalePos', $query, $body);
    }

    /**
     * Permite grabar un documento de ventas para SKIDATA
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\SaleCustomInputData $body  Body JSON (Api.Defontana.Models.Sale.SaleCustomInputData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveSaleSKIDATA(array|SaleCustomInputData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/SaveSaleSKIDATA', $query, $body);
    }

    /**
     * Permite grabar un documento de ventas
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\SaleInputData $body  Body JSON (Api.Defontana.Models.Sale.SaleInputData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveSale(array|SaleInputData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/SaveSale', $query, $body);
    }

    /**
     * Permite generar un documento electronico.
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\ElectronicDocumentInput $body  Body JSON (Api.Defontana.Models.Sale.ElectronicDocumentInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function electronicDocument(array|ElectronicDocumentInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/ElectronicDocument', $query, $body);
    }

    /**
     * Permite consultar el timbrado de un documento
     *
     * @param string $documentType  Especifia el id del tipo de documento a consultar
     * @param string $folio  Especifica el folio del documento a consultar
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getTed(string $documentType, string $folio): array
    {
        $query = $this->filterParams([
            'documentType' => $documentType,
            'folio' => $folio,
        ]);
        return $this->call('GET', '/api/Sale/GetTed', $query);
    }

    /**
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\MultiComissionSaleInput $body  Body JSON (Api.Defontana.Models.Sale.MultiComissionSaleInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveSaleMultiComission(array|MultiComissionSaleInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/SaveSaleMultiComission', $query, $body);
    }

    /**
     * Permite grabar un documento de ventas, generando en forma asíncrona (y sin manejo de errores) su documento de inventario
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\SaleInputData $body  Body JSON (Api.Defontana.Models.Sale.SaleInputData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveSaleAsyncStockMovement(array|SaleInputData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/SaveSaleAsyncStockMovement', $query, $body);
    }

    /**
     * Permite grabar un documento de ventas omitiendo la generación de un comprobante contable para la misma
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\SaleInputData $body  Body JSON (Api.Defontana.Models.Sale.SaleInputData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveSaleSkipCentralization(array|SaleInputData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/SaveSaleSkipCentralization', $query, $body);
    }

    /**
     * Permite grabar un documento de ventas omitiendo la generación de un comprobante contable y movimiento de inventario para la misma
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\SaleInputData $body  Body JSON (Api.Defontana.Models.Sale.SaleInputData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveSaleSkipCentralizationAndStockMovement(array|SaleInputData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/SaveSaleSkipCentralizationAndStockMovement', $query, $body);
    }

    /**
     * Permite registrar un documento de exportación
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\ExportSaleInputData $body  Body JSON (Api.Defontana.Models.Sale.ExportSaleInputData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveExportSale(array|ExportSaleInputData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/SaveExportSale', $query, $body);
    }

    /**
     * Permite grabar un documento de ventas indicando montos brutos en las líneas de detalle. Solo usar con documentos de tipo 33 o 39
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\GrossAmountsSaleInput $body  Body JSON (Api.Defontana.Models.Sale.GrossAmountsSaleInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveGrossAmountsSale(array|GrossAmountsSaleInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/SaveGrossAmountsSale', $query, $body);
    }

    /**
     * Permite grabar una venta simplificada
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\SimplifiedSaleInput $body  Body JSON (Api.Defontana.Models.Sale.SimplifiedSaleInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveSimpleSale(array|SimplifiedSaleInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/SaveSimpleSale', $query, $body);
    }

    /**
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\AutomaticSimpleSale $body  Body JSON (Api.Defontana.Models.Sale.AutomaticSimpleSale)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveAutomaticSimpleSale(array|AutomaticSimpleSale $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/SaveAutomaticSimpleSale', $query, $body);
    }

    /**
     * Permite generar una nota de crédito para POS
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\CreditNotePOSInputData $body  Body JSON (Api.Defontana.Models.Sale.CreditNotePOSInputData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveCreditNotePOS(array|CreditNotePOSInputData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/SaveCreditNotePOS', $query, $body);
    }

    /**
     * Permite generar una nota de crédito
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\CreditNoteInputData $body  Body JSON (Api.Defontana.Models.Sale.CreditNoteInputData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveCreditNote(array|CreditNoteInputData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/SaveCreditNote', $query, $body);
    }

    /**
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\DebitNoteInput $body  Body JSON (Api.Defontana.Models.Sale.DebitNoteInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveDebitNote(array|DebitNoteInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/SaveDebitNote', $query, $body);
    }

    /**
     * Permite generar una nota de crédito sin generar un comprobante contable para la misma
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\CreditNoteInputData $body  Body JSON (Api.Defontana.Models.Sale.CreditNoteInputData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveCreditNoteSkipCentralization(array|CreditNoteInputData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/SaveCreditNoteSkipCentralization', $query, $body);
    }

    /**
     * Permite generar una nota de crédito, generando en forma asíncrona (y sin manejo de errores) su documento de inventario
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\CreditNoteInputData $body  Body JSON (Api.Defontana.Models.Sale.CreditNoteInputData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveCreditNoteAsyncStockMovement(array|CreditNoteInputData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/SaveCreditNoteAsyncStockMovement', $query, $body);
    }

    /**
     * Permite generar una nota de crédito para corregir monto o texto para POS
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\TypeCreditNotePOSInput $body  Body JSON (Api.Defontana.Models.Sale.TypeCreditNotePOSInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveTypeCreditNotePOS(array|TypeCreditNotePOSInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/SaveTypeCreditNotePOS', $query, $body);
    }

    /**
     * Permite generar una nota de crédito para corregir monto o texto
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\TypeCreditNoteInput $body  Body JSON (Api.Defontana.Models.Sale.TypeCreditNoteInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveTypeCreditNote(array|TypeCreditNoteInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/SaveTypeCreditNote', $query, $body);
    }

    /**
     * Permite generar una nota de crédito para corregir texto
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\GlossCreditNoteInput $body  Body JSON (Api.Defontana.Models.Sale.GlossCreditNoteInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveGlossCreditNote(array|GlossCreditNoteInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/SaveGlossCreditNote', $query, $body);
    }

    /**
     * Permite generar una nota de crédito para corregir monto o texto, generando en forma asíncrona (y sin manejo de errores) su documento de inventario
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\TypeCreditNoteInput $body  Body JSON (Api.Defontana.Models.Sale.TypeCreditNoteInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveTypeCreditNoteAsyncStockMovement(array|TypeCreditNoteInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/SaveTypeCreditNoteAsyncStockMovement', $query, $body);
    }

    /**
     * Permite generar una nota de crédito o débito para facturas de exportación
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\CreditNoteInputData $body  Body JSON (Api.Defontana.Models.Sale.CreditNoteInputData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveExportCreditNote(array|CreditNoteInputData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/SaveExportCreditNote', $query, $body);
    }

    /**
     * Crear una factura en Erp Defontana con los valores enviados en input, y credenciales de la autenticación
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Dispatch\SaleSaveInput $body  Body JSON (Nova.NetCore.Models.Dispatch.SaleSaveInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function insertDocument(array|SaleSaveInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/InsertDocument', $query, $body);
    }

    /**
     * Permite obtener el costo vigente de un producto
     *
     * @param string $Code  Id de artículo a consultar
     * @param string $Date  Fecha en la que se quiere consultar el valor del costo vigente
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getCurrentCost(string $Code, string $Date): array
    {
        $query = $this->filterParams([
            'Code' => $Code,
            'Date' => $Date,
        ]);
        return $this->call('GET', '/api/Sale/GetCurrentCost', $query);
    }

    /**
     * Permite obtener costo de reposicion de un producto
     *
     * @param string $Code  Id de artículo a consultar
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getReplacementCost(string $Code): array
    {
        $query = $this->filterParams([
            'Code' => $Code,
        ]);
        return $this->call('GET', '/api/Sale/GetReplacementCost', $query);
    }

    /**
     * Permite la consulta de artículos para POS
     *
     * @param mixed $status  Estado del producto
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de Página
     * @param string|null $code  Código del producto
     * @param string|null $description  Descripción del producto
     * @param string|null $updatedAfter
     * @param bool|null $getTotalItemsCount
     * @param mixed|null $availableForSale
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getProductsPOSWithoutStockInfo(mixed $status, int $itemsPerPage, int $pageNumber, ?string $code = null, ?string $description = null, ?string $updatedAfter = null, ?bool $getTotalItemsCount = null, mixed $availableForSale = null): array
    {
        $query = $this->filterParams([
            'code' => $code,
            'description' => $description,
            'updatedAfter' => $updatedAfter,
            'status' => $status,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
            'getTotalItemsCount' => $getTotalItemsCount,
            'availableForSale' => $availableForSale,
        ]);
        return $this->call('GET', '/api/Sale/GetProductsPOSWithoutStockInfo', $query);
    }

    /**
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\CategoryInputData $body  Body JSON (Api.Defontana.Models.Sale.CategoryInputData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function addCategory(array|CategoryInputData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/AddCategory', $query, $body);
    }

    /**
     * Obtiene la información de los clientes desde el SII.
     *
     * @param string $legalCode  Código legal
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function searchClientByLegalCode(string $legalCode): array
    {
        $query = $this->filterParams([
            'legalCode' => $legalCode,
        ]);
        return $this->call('GET', '/api/Sale/SearchClientByLegalCode', $query);
    }

    /**
     * Obtiene la información de los campos personalizables para clientes.
     *
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de página
     * @param float|null $numClase  Clase de campo
     * @param string|null $descC  Descripción del campo
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getClientCustomFields(int $itemsPerPage, int $pageNumber, ?float $numClase = null, ?string $descC = null): array
    {
        $query = $this->filterParams([
            'numClase' => $numClase,
            'descC' => $descC,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Sale/GetClientCustomFields', $query);
    }

    /**
     * Permite consultar todos los tipos de moneda
     *
     * @param int $itemsPerPage
     * @param int $pageNumber
     * @param string|null $coinId
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getAllCoinsId(int $itemsPerPage, int $pageNumber, ?string $coinId = null): array
    {
        $query = $this->filterParams([
            'coinId' => $coinId,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Sale/GetAllCoinsId', $query);
    }

    /**
     * Permite eliminar un contacto de cliente
     *
     * @param string $FileID  ID del Cliente
     * @param float $ContactID  ID del Contacto
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function removeContact(string $FileID, float $ContactID): array
    {
        $query = $this->filterParams([
            'FileID' => $FileID,
            'ContactID' => $ContactID,
        ]);
        return $this->call('GET', '/api/Sale/RemoveContact', $query);
    }

    /**
     * Permite actualizar un contacto de cliente
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\ContactUpdateData $body  Body JSON (Api.Defontana.Models.Sale.ContactUpdateData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function updateContact(array|ContactUpdateData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/UpdateContact', $query, $body);
    }

    /**
     * Permite registrar un nuevo contacto a un cliente.
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\ContactSaveData $body  Body JSON (Api.Defontana.Models.Sale.ContactSaveData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function saveContact(array|ContactSaveData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/SaveContact', $query, $body);
    }

    /**
     * Permite obtener los contactos registrados a un cliente.
     *
     * @param string $fileID  Codigo de Contacto
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de página
     * @param float|null $contactID  Nombre de Contacto
     * @param string|null $name  Nombre de Contacto
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getContacts(string $fileID, int $itemsPerPage, int $pageNumber, ?float $contactID = null, ?string $name = null): array
    {
        $query = $this->filterParams([
            'fileID' => $fileID,
            'contactID' => $contactID,
            'name' => $name,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Sale/GetContacts', $query);
    }

    /**
     * Permite obtener un listado de los rubros registrados.
     *
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de página
     * @param string|null $rubroID  Código del rubro
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getRubros(int $itemsPerPage, int $pageNumber, ?string $rubroID = null): array
    {
        $query = $this->filterParams([
            'rubroID' => $rubroID,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Sale/GetRubros', $query);
    }

    /**
     * Permite obtener el listado de unidades asociados a la empresa
     *
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de página
     * @param string|null $code  Código de la unidad
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getUnits(int $itemsPerPage, int $pageNumber, ?string $code = null): array
    {
        $query = $this->filterParams([
            'code' => $code,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Sale/GetUnits', $query);
    }

    /**
     * Permite obtener todos los estados del SII de un documento de venta
     *
     * @param string $documentType
     * @param int $number
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getAllSIIStates(string $documentType, int $number): array
    {
        $query = $this->filterParams([
            'documentType' => $documentType,
            'number' => $number,
        ]);
        return $this->call('GET', '/api/Sale/GetAllSIIStates', $query);
    }

    /**
     * @param array<string,mixed>|\Defontana\Sdk\Model\Sale\LogNewPDFInput $body  Body JSON (Api.Defontana.Models.Sale.LogNewPDFInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function logNewPDF(array|LogNewPDFInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Sale/LogNewPDF', $query, $body);
    }

    /**
     * Permite obtener el listado de países
     *
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de página
     * @param string|null $IdPais  Código del País
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getCountries(int $itemsPerPage, int $pageNumber, ?string $IdPais = null): array
    {
        $query = $this->filterParams([
            'IdPais' => $IdPais,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Sale/GetCountries', $query);
    }
}

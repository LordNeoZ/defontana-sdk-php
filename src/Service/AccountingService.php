<?php

declare(strict_types=1);

namespace Defontana\Sdk\Service;

use Defontana\Sdk\Model\Accounting\InsertBusinessCenterData;
use Defontana\Sdk\Model\Accounting\InsertVoucherData;
use Defontana\Sdk\Model\Accounting\InsertVoucherDataLinkedInv;
use Defontana\Sdk\Model\Accounting\PersonInput;
use Defontana\Sdk\Model\Accounting\UpdatePersonInput;
use Defontana\Sdk\Model\Accounting\UpdateVoucherData;
use Defontana\Sdk\Model\Accounting\UpdateVoucherDataLinkedInv;

/**
 * Servicio Accounting: 38 endpoints.
 *
 * Generado automáticamente desde el OpenAPI spec de Defontana.
 */
final class AccountingService extends AbstractService
{
    /**
     * Obtiene las opciones de análisis de clasificador 1 para una cuenta
     *
     * @param string $Account  Código de cuenta por la cual se quiere consultar
     * @param string|null $Filter  Texto opcional para filtro de resultados
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function analysisGetClassifier1AnalysisItems(string $Account, ?string $Filter = null): array
    {
        $query = $this->filterParams([
            'Account' => $Account,
            'Filter' => $Filter,
        ]);
        return $this->call('GET', '/api/Accounting/Analysis/GetClassifier1AnalysisItems', $query);
    }

    /**
     * Obtiene las opciones de análisis de clasificador 1 para una cuenta en forma paginada
     *
     * @param string $Account  Código de cuenta por la cual se quiere consultar
     * @param string|null $Filter  Texto opcional para filtro de resultados
     * @param int|null $itemsPerPage  Items por pagina
     * @param int|null $pageNumber  Número de pagina(inicia en 0)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function analysisGetClassifier1Analysis(string $Account, ?string $Filter = null, ?int $itemsPerPage = null, ?int $pageNumber = null): array
    {
        $query = $this->filterParams([
            'Account' => $Account,
            'Filter' => $Filter,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Accounting/Analysis/GetClassifier1Analysis', $query);
    }

    /**
     * Permite obtener el listado de clasificadores
     *
     * @param string|null $classifierType  Tipo de clasificador
     * @param int|null $itemsPerPage  Items por pagina
     * @param int|null $pageNumber  Número de pagina(inicia en 0)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function analysisGetClassifierItems(?string $classifierType = null, ?int $itemsPerPage = null, ?int $pageNumber = null): array
    {
        $query = $this->filterParams([
            'classifierType' => $classifierType,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Accounting/Analysis/GetClassifierItems', $query);
    }

    /**
     * Obtiene las opciones de análisis de clasificador 2 para una cuenta
     *
     * @param string $Account  Código de cuenta por la cual se quiere consultar
     * @param string|null $Filter  Texto opcional para filtro de resultados
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function analysisGetClassifier2AnalysisItems(string $Account, ?string $Filter = null): array
    {
        $query = $this->filterParams([
            'Account' => $Account,
            'Filter' => $Filter,
        ]);
        return $this->call('GET', '/api/Accounting/Analysis/GetClassifier2AnalysisItems', $query);
    }

    /**
     * Obtiene las opciones de análisis de clasificador 2 para una cuenta en forma paginada
     *
     * @param string $Account  Código de cuenta por la cual se quiere consultar
     * @param string|null $Filter  Texto opcional para filtro de resultados
     * @param int|null $itemsPerPage  Items por pagina
     * @param int|null $pageNumber  Número de pagina(inicia en 0)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function analysisGetClassifier2Analysis(string $Account, ?string $Filter = null, ?int $itemsPerPage = null, ?int $pageNumber = null): array
    {
        $query = $this->filterParams([
            'Account' => $Account,
            'Filter' => $Filter,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Accounting/Analysis/GetClassifier2Analysis', $query);
    }

    /**
     * Obtiene las opciones de análisis de ficha para una cuenta
     *
     * @param string $Account  Código de cuenta por la cual se quiere consultar
     * @param string|null $Filter  Texto opcional para filtro de resultados
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function analysisGetFileAnalysisItems(string $Account, ?string $Filter = null): array
    {
        $query = $this->filterParams([
            'Account' => $Account,
            'Filter' => $Filter,
        ]);
        return $this->call('GET', '/api/Accounting/Analysis/GetFileAnalysisItems', $query);
    }

    /**
     * Obtiene las opciones de análisis de centro de negocio para una cuenta
     *
     * @param string $Account  Código de cuenta por la cual se quiere consultar
     * @param string|null $Filter  Texto opcional para filtro de resultados
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function analysisGetBusinessCenterAnalysisItems(string $Account, ?string $Filter = null): array
    {
        $query = $this->filterParams([
            'Account' => $Account,
            'Filter' => $Filter,
        ]);
        return $this->call('GET', '/api/Accounting/Analysis/GetBusinessCenterAnalysisItems', $query);
    }

    /**
     * Obtiene las opciones de análisis de centro de negocio para una cuenta
     *
     * @param string $Account  Código de cuenta por la cual se quiere consultar
     * @param int $Amount  Monto a abonar (ingresar un valor negativo si el monto irá al haber de la cuenta)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function analysisGetBankAnalysisItems(string $Account, int $Amount): array
    {
        $query = $this->filterParams([
            'Account' => $Account,
            'Amount' => $Amount,
        ]);
        return $this->call('GET', '/api/Accounting/Analysis/GetBankAnalysisItems', $query);
    }

    /**
     * Obtiene las opciones de análisis de centro de negocio para una cuenta
     *
     * @param string $Account  Código de cuenta por la cual se quiere consultar
     * @param string|null $Filter  Texto opcional para filtro de resultados
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function analysisGetDocumentAnalysisItems(string $Account, ?string $Filter = null): array
    {
        $query = $this->filterParams([
            'Account' => $Account,
            'Filter' => $Filter,
        ]);
        return $this->call('GET', '/api/Accounting/Analysis/GetDocumentAnalysisItems', $query);
    }

    /**
     * Obtiene los datos de un comprobante contable
     *
     * @param string $VoucherType  Id de Tipo de Comprobante
     * @param int $Number  Número de comprobante
     * @param int $FiscalYear  Año Fiscal
     * @param bool|null $Isopening
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getVoucher(string $VoucherType, int $Number, int $FiscalYear, ?bool $Isopening = null): array
    {
        $query = $this->filterParams([
            'VoucherType' => $VoucherType,
            'Number' => $Number,
            'FiscalYear' => $FiscalYear,
            'Isopening' => $Isopening,
        ]);
        return $this->call('GET', '/api/Accounting/GetVoucher', $query);
    }

    /**
     * Obtiene los datos de un comprobante contable por pagina
     *
     * @param string $VoucherType  Id de Tipo de Comprobante
     * @param int $Number  Número de comprobante
     * @param int $FiscalYear  Año Fiscal
     * @param int $ItemsPerPage  Linea de detalle por página
     * @param int $PageNumber  Página de búsqueda (inicia en 1)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getVoucherPaginated(string $VoucherType, int $Number, int $FiscalYear, int $ItemsPerPage, int $PageNumber): array
    {
        $query = $this->filterParams([
            'VoucherType' => $VoucherType,
            'Number' => $Number,
            'FiscalYear' => $FiscalYear,
            'ItemsPerPage' => $ItemsPerPage,
            'PageNumber' => $PageNumber,
        ]);
        return $this->call('GET', '/api/Accounting/GetVoucherPaginated', $query);
    }

    /**
     * Obtiene un listado de comprobantes contables
     *
     * @param string|null $VoucherType  Id de Tipo de Comprobante
     * @param int|null $FiscalYear  Año Fiscal
     * @param string|null $FromDate  Fecha de comprobante (filtro "desde")
     * @param string|null $ToDate  Fecha de comprobante (filtro "hasta")
     * @param string|null $FromEntryDate  Fecha de ingreso de comprobante(filtro "desde")
     * @param string|null $ToEntryDate  Fecha´de egreso de comprobante (filtro "hasta")
     * @param string|null $User  Id de usuario que ingresó el comprobante
     * @param int|null $FromNumber  Número de comprobante (filtro "desde")
     * @param int|null $ToNumber  Número de comprobante (filtro "hasta")
     * @param int|null $ItemsPerPage  Comprobantes por página
     * @param int|null $Page  Página de búsqueda (inicia en 0)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getVoucherList(?string $VoucherType = null, ?int $FiscalYear = null, ?string $FromDate = null, ?string $ToDate = null, ?string $FromEntryDate = null, ?string $ToEntryDate = null, ?string $User = null, ?int $FromNumber = null, ?int $ToNumber = null, ?int $ItemsPerPage = null, ?int $Page = null): array
    {
        $query = $this->filterParams([
            'VoucherType' => $VoucherType,
            'FiscalYear' => $FiscalYear,
            'FromDate' => $FromDate,
            'ToDate' => $ToDate,
            'FromEntryDate' => $FromEntryDate,
            'ToEntryDate' => $ToEntryDate,
            'User' => $User,
            'FromNumber' => $FromNumber,
            'ToNumber' => $ToNumber,
            'ItemsPerPage' => $ItemsPerPage,
            'Page' => $Page,
        ]);
        return $this->call('GET', '/api/Accounting/GetVoucherList', $query);
    }

    /**
     * Permite ingresar un comprobante contable
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Accounting\InsertVoucherData $body  Body JSON (Api.Defontana.Models.Accounting.InsertVoucherData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function insertVoucher(array|InsertVoucherData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Accounting/InsertVoucher', $query, $body);
    }

    /**
     * Obtiene un listado de los comprobantes modificados documentos de ventas pendientes de pago para un cliente.
     *
     * @param int $itemsPerPage  Documentos por página
     * @param int $pageNumber  Página de búsqueda (inicia en 1)
     * @param string|null $voucherType  Codigo de tipo de comprobante
     * @param string|null $fiscalYear  Año fiscal
     * @param string|null $fromDate  Fecha de comprobante (filtro "desde")
     * @param string|null $toDate  Fecha de comprobante (filtro "hasta")
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getModifiedVoucher(int $itemsPerPage, int $pageNumber, ?string $voucherType = null, ?string $fiscalYear = null, ?string $fromDate = null, ?string $toDate = null): array
    {
        $query = $this->filterParams([
            'voucherType' => $voucherType,
            'fiscalYear' => $fiscalYear,
            'fromDate' => $fromDate,
            'toDate' => $toDate,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Accounting/GetModifiedVoucher', $query);
    }

    /**
     * Permite modificar un comprobante contable
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Accounting\UpdateVoucherData $body  Body JSON (Api.Defontana.Models.Accounting.UpdateVoucherData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function updateVoucher(array|UpdateVoucherData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Accounting/UpdateVoucher', $query, $body);
    }

    /**
     * Permite modificar un comprobante contable y asociarlo a un documento de inventario
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Accounting\UpdateVoucherDataLinkedInv $body  Body JSON (Api.Defontana.Models.Accounting.UpdateVoucherDataLinkedInv)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function updateVoucherLinkedInv(array|UpdateVoucherDataLinkedInv $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Accounting/UpdateVoucherLinkedInv', $query, $body);
    }

    /**
     * Permite eliminar un comprobante contable
     *
     * @param string $VoucherType  Id de Tipo de Comprobante
     * @param int $Number  Número de comprobante
     * @param int $FiscalYear  Año Fiscal
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function deleteVoucher(string $VoucherType, int $Number, int $FiscalYear): array
    {
        $query = $this->filterParams([
            'VoucherType' => $VoucherType,
            'Number' => $Number,
            'FiscalYear' => $FiscalYear,
        ]);
        return $this->call('GET', '/api/Accounting/DeleteVoucher', $query);
    }

    /**
     * Permite generar el comprobante contable de un documento de venta
     *
     * @param string $DocumentType  Código del Tipo de Documento de Venta
     * @param int $Number  Número de Documento de Venta
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function centralizeSale(string $DocumentType, int $Number): array
    {
        $query = $this->filterParams([
            'DocumentType' => $DocumentType,
            'Number' => $Number,
        ]);
        return $this->call('GET', '/api/Accounting/CentralizeSale', $query);
    }

    /**
     * Permite obtener el crédito disponible y deuda de un cliente
     *
     * @param string $fileID
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getClientCredit(string $fileID): array
    {
        $query = $this->filterParams([
            'fileID' => $fileID,
        ]);
        return $this->call('GET', '/api/Accounting/GetClientCredit', $query);
    }

    /**
     * Permite obtener la condición financiera de un cliente
     *
     * @param string $fileID
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getClientCondition(string $fileID): array
    {
        $query = $this->filterParams([
            'fileID' => $fileID,
        ]);
        return $this->call('GET', '/api/Accounting/GetClientCondition', $query);
    }

    /**
     * Obtiene un listado de los documentos de ventas pendientes de pago para un cliente.
     *
     * @param string $fileID
     * @param int|null $ItemsPerPage  Documentos por página
     * @param int|null $Page  Página de búsqueda (inicia en 0)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getDocumentsToPay(string $fileID, ?int $ItemsPerPage = null, ?int $Page = null): array
    {
        $query = $this->filterParams([
            'fileID' => $fileID,
            'ItemsPerPage' => $ItemsPerPage,
            'Page' => $Page,
        ]);
        return $this->call('GET', '/api/Accounting/GetDocumentsToPay', $query);
    }

    /**
     * Obtiene un listado de los documentos de compra pendientes de pago para un cliente.
     *
     * @param string $fileID
     * @param int|null $ItemsPerPage  Documentos por página
     * @param int|null $Page  Página de búsqueda (inicia en 0)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getPurchaseDocumentsToPay(string $fileID, ?int $ItemsPerPage = null, ?int $Page = null): array
    {
        $query = $this->filterParams([
            'fileID' => $fileID,
            'ItemsPerPage' => $ItemsPerPage,
            'Page' => $Page,
        ]);
        return $this->call('GET', '/api/Accounting/GetPurchaseDocumentsToPay', $query);
    }

    /**
     * Obtiene un listado de los documentos pagados por un cliente.
     *
     * @param string $fileID
     * @param int|null $ItemsPerPage  Documentos por página
     * @param int|null $Page  Página de búsqueda (inicia en 0)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getPaidDocuments(string $fileID, ?int $ItemsPerPage = null, ?int $Page = null): array
    {
        $query = $this->filterParams([
            'fileID' => $fileID,
            'ItemsPerPage' => $ItemsPerPage,
            'Page' => $Page,
        ]);
        return $this->call('GET', '/api/Accounting/GetPaidDocuments', $query);
    }

    /**
     * Obtiene la configuración de análisis contable de una cuenta
     *
     * @param string $Account  Id de Cuenta a consultar
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getAccountAnalisys(string $Account): array
    {
        $query = $this->filterParams([
            'Account' => $Account,
        ]);
        return $this->call('GET', '/api/Accounting/GetAccountAnalisys', $query);
    }

    /**
     * Obtiene un número de cuenta contable especifico
     *
     * @param string $AccountNumber  Número de cuenta a consultar
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getAccountNumber(string $AccountNumber): array
    {
        $query = $this->filterParams([
            'AccountNumber' => $AccountNumber,
        ]);
        return $this->call('GET', '/api/Accounting/GetAccountNumber', $query);
    }

    /**
     * Consulta por un centro de negocios especifico
     *
     * @param string|null $BusinessCenter  Código de centro de negocios por el cual se quiere consultar
     * @param string|null $Description  Descripcion de centro de negocios por el cual se quiere consultar
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getBusinessCenter(?string $BusinessCenter = null, ?string $Description = null): array
    {
        $query = $this->filterParams([
            'BusinessCenter' => $BusinessCenter,
            'Description' => $Description,
        ]);
        return $this->call('GET', '/api/Accounting/GetBusinessCenter', $query);
    }

    /**
     * Consulta por un arbol de centros de negocio
     *
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getBusinessCenterPlan(): array
    {
        $query = [];
        return $this->call('GET', '/api/Accounting/GetBusinessCenterPlan', $query);
    }

    /**
     * Obtiene el plan de cuentas
     *
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getAccountPlan(): array
    {
        $query = [];
        return $this->call('GET', '/api/Accounting/GetAccountPlan', $query);
    }

    /**
     * Permite obtener los comprobantes de pago asociados a un documento de venta
     *
     * @param string $DocumentType  Tipo de documento de ventas
     * @param float $Folio  Folio del documento de ventas
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getPaymentDocuments(string $DocumentType, float $Folio): array
    {
        $query = $this->filterParams([
            'DocumentType' => $DocumentType,
            'Folio' => $Folio,
        ]);
        return $this->call('GET', '/api/Accounting/GetPaymentDocuments', $query);
    }

    /**
     * Permite ingresar un centro de negocio nuevo
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Accounting\InsertBusinessCenterData $body  Body JSON (Api.Defontana.Models.Accounting.InsertBusinessCenterData)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function insertBusinessCenter(array|InsertBusinessCenterData $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Accounting/InsertBusinessCenter', $query, $body);
    }

    /**
     * Permite ingresar un comprobante contable y asociarlo a un documento de inventario
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Accounting\InsertVoucherDataLinkedInv $body  Body JSON (Api.Defontana.Models.Accounting.InsertVoucherDataLinkedInv)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function insertVoucherLinkedInv(array|InsertVoucherDataLinkedInv $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Accounting/InsertVoucherLinkedInv', $query, $body);
    }

    /**
     * Obtiene un listado de comprobantes contables eliminados
     *
     * @param int $ItemsPerPage  Comprobantes por página
     * @param int $Page  Página de búsqueda (inicia en 1)
     * @param string|null $VoucherType  Id de Tipo de Comprobante
     * @param string|null $FiscalYear  Año Fiscal
     * @param string|null $FromDate  Fecha de comprobante (filtro "desde")
     * @param string|null $ToDate  Fecha de comprobante (filtro "hasta")
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getDeletedVouchers(int $ItemsPerPage, int $Page, ?string $VoucherType = null, ?string $FiscalYear = null, ?string $FromDate = null, ?string $ToDate = null): array
    {
        $query = $this->filterParams([
            'VoucherType' => $VoucherType,
            'FiscalYear' => $FiscalYear,
            'FromDate' => $FromDate,
            'ToDate' => $ToDate,
            'ItemsPerPage' => $ItemsPerPage,
            'Page' => $Page,
        ]);
        return $this->call('GET', '/api/Accounting/GetDeletedVouchers', $query);
    }

    /**
     * Permite obtener los comprobantes asociados a un documento de venta
     *
     * @param string $DocumentType  Tipo de documento de ventas
     * @param float $Folio  Folio del documento de ventas
     * @param int $ItemsPerPage  Comprobantes por página
     * @param int $PageNumber  Página de búsqueda (inicia en 1)
     * @param string|null $FiscalYear  Folio del documento de ventas
     * @param string|null $FromDate  Fecha de comprobante (filtro "desde")
     * @param string|null $ToDate  Fecha de comprobante (filtro "hasta")
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getDocumentAssociatedVouchers(string $DocumentType, float $Folio, int $ItemsPerPage, int $PageNumber, ?string $FiscalYear = null, ?string $FromDate = null, ?string $ToDate = null): array
    {
        $query = $this->filterParams([
            'DocumentType' => $DocumentType,
            'Folio' => $Folio,
            'FiscalYear' => $FiscalYear,
            'FromDate' => $FromDate,
            'ToDate' => $ToDate,
            'ItemsPerPage' => $ItemsPerPage,
            'PageNumber' => $PageNumber,
        ]);
        return $this->call('GET', '/api/Accounting/GetDocumentAssociatedVouchers', $query);
    }

    /**
     * Permite obtener el listado de tipos de comprobantes contables asociados a la empresa
     *
     * @param int $ItemsPerPage  Comprobantes por página (inicia en 1)
     * @param int $PageNumber  Página de búsqueda (inicia en 1)
     * @param string|null $code  Código del tipo de comprobante
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getTypeVoucherInfo(int $ItemsPerPage, int $PageNumber, ?string $code = null): array
    {
        $query = $this->filterParams([
            'code' => $code,
            'ItemsPerPage' => $ItemsPerPage,
            'PageNumber' => $PageNumber,
        ]);
        return $this->call('GET', '/api/Accounting/GetTypeVoucherInfo', $query);
    }

    /**
     * Permite registrar personas en la empresa.
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Accounting\PersonInput $body  Body JSON (Api.Defontana.Models.Accounting.PersonInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function savePerson(array|PersonInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Accounting/SavePerson', $query, $body);
    }

    /**
     * Obtiene la información de las personas asociadas a la empresa.
     *
     * @param mixed $status  0=Todos, 1=Activos, 2=Inactivos
     * @param int $itemsPerPage  Cantidad de elementos por página (máximo 100)
     * @param int $pageNumber  Número de página (comienza en 1)
     * @param string|null $legalCode  Código legal (RUT). Ej: 12.345.678-5
     * @param string|null $description  Nombre (búsqueda por contiene)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getPersons(mixed $status, int $itemsPerPage, int $pageNumber, ?string $legalCode = null, ?string $description = null): array
    {
        $query = $this->filterParams([
            'legalCode' => $legalCode,
            'description' => $description,
            'status' => $status,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Accounting/GetPersons', $query);
    }

    /**
     * Permite eliminar una persona.
     *
     * @param string|null $FileId  ID de ficha de la persona.
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function removePerson(?string $FileId = null): array
    {
        $query = $this->filterParams([
            'FileId' => $FileId,
        ]);
        return $this->call('GET', '/api/Accounting/RemovePerson', $query);
    }

    /**
     * Permite actualizar los datos de una persona.
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Accounting\UpdatePersonInput $body  Body JSON (Api.Defontana.Models.Accounting.UpdatePersonInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function updatePerson(array|UpdatePersonInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Accounting/UpdatePerson', $query, $body);
    }
}

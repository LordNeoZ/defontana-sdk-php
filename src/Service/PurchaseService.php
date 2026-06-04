<?php

declare(strict_types=1);

namespace Defontana\Sdk\Service;

use Defontana\Sdk\Model\Purchase\ApprovePurchaseDocumentInput;
use Defontana\Sdk\Model\Purchase\Ley19983DocumentInput;
use Defontana\Sdk\Model\Purchase\PurchaseCreditNoteInput;
use Defontana\Sdk\Model\Purchase\PurchaseInput;
use Defontana\Sdk\Model\Purchase\RemoveLinkedPurchaseDocumentsInput;

/**
 * Servicio Purchase: 16 endpoints.
 *
 * Generado automáticamente desde el OpenAPI spec de Defontana.
 */
final class PurchaseService extends AbstractService
{
    /**
     * Permite consultar un listado de documentos de compra de la empresa
     *
     * @param string $StartDate  Filtro de fecha de inicio
     * @param string $FinishDate  Filtro de fecha de término
     * @param int $ItemsPerPage  Elementos por página (recomendado 10)
     * @param int $Page  Página a consultar (comienza en 0)
     * @param string|null $Proveedor  Rut del proveedor
     * @param int|null $SiiDocumentCode  Código de documento del SII (33, 34...)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function list(string $StartDate, string $FinishDate, int $ItemsPerPage, int $Page, ?string $Proveedor = null, ?int $SiiDocumentCode = null): array
    {
        $query = $this->filterParams([
            'StartDate' => $StartDate,
            'FinishDate' => $FinishDate,
            'Proveedor' => $Proveedor,
            'ItemsPerPage' => $ItemsPerPage,
            'Page' => $Page,
            'SiiDocumentCode' => $SiiDocumentCode,
        ]);
        return $this->call('GET', '/api/Purchase/List', $query);
    }

    /**
     * Permite obtener los detalles de un documento de compra
     *
     * @param string|null $Provider
     * @param string|null $DocumentType
     * @param int|null $Number
     * @param string|null $documentID
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function get(?string $Provider = null, ?string $DocumentType = null, ?int $Number = null, ?string $documentID = null): array
    {
        $query = $this->filterParams([
            'Provider' => $Provider,
            'DocumentType' => $DocumentType,
            'Number' => $Number,
            'documentID' => $documentID,
        ]);
        return $this->call('GET', '/api/Purchase/Get', $query);
    }

    /**
     * Permite obtener el TED de un documento de compra
     *
     * @param string|null $Provider
     * @param string|null $DocumentType
     * @param string|null $Number
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getPurchaseTED(?string $Provider = null, ?string $DocumentType = null, ?string $Number = null): array
    {
        $query = $this->filterParams([
            'Provider' => $Provider,
            'DocumentType' => $DocumentType,
            'Number' => $Number,
        ]);
        return $this->call('GET', '/api/Purchase/GetPurchaseTED', $query);
    }

    /**
     * Permite obtener el pdf de un documento de compra
     *
     * @param string|null $Provider
     * @param string|null $DocumentType
     * @param int|null $Number
     * @param string|null $DocumentID
     * @param string|null $electronicCode
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getPDFPurchaseDocumentBase64(?string $Provider = null, ?string $DocumentType = null, ?int $Number = null, ?string $DocumentID = null, ?string $electronicCode = null): array
    {
        $query = $this->filterParams([
            'Provider' => $Provider,
            'DocumentType' => $DocumentType,
            'Number' => $Number,
            'DocumentID' => $DocumentID,
            'electronicCode' => $electronicCode,
        ]);
        return $this->call('GET', '/api/Purchase/GetPDFPurchaseDocumentBase64', $query);
    }

    /**
     * Permite obtener el xml de un documento de compra
     *
     * @param string|null $Provider
     * @param string|null $DocumentType
     * @param int|null $Number
     * @param string|null $DocumentID
     * @param string|null $ElectronicCode
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getXMLPurchaseDocumentBase64(?string $Provider = null, ?string $DocumentType = null, ?int $Number = null, ?string $DocumentID = null, ?string $ElectronicCode = null): array
    {
        $query = $this->filterParams([
            'Provider' => $Provider,
            'DocumentType' => $DocumentType,
            'Number' => $Number,
            'DocumentID' => $DocumentID,
            'ElectronicCode' => $ElectronicCode,
        ]);
        return $this->call('GET', '/api/Purchase/GetXMLPurchaseDocumentBase64', $query);
    }

    /**
     * Permite obtener el estado del SII de un documento de compra
     *
     * @param string|null $Provider
     * @param string|null $DocumentType
     * @param int|null $Number
     * @param string|null $DocumentID
     * @param string|null $ElectronicCode
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getSIIStatePurchaseDocument(?string $Provider = null, ?string $DocumentType = null, ?int $Number = null, ?string $DocumentID = null, ?string $ElectronicCode = null): array
    {
        $query = $this->filterParams([
            'Provider' => $Provider,
            'DocumentType' => $DocumentType,
            'Number' => $Number,
            'DocumentID' => $DocumentID,
            'ElectronicCode' => $ElectronicCode,
        ]);
        return $this->call('GET', '/api/Purchase/GetSIIStatePurchaseDocument', $query);
    }

    /**
     * Permite aceptar el contenido de un documento de compra que llega desde el SII
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Purchase\ApprovePurchaseDocumentInput $body  Body JSON (Api.Defontana.Models.Purchase.ApprovePurchaseDocumentInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function approveSIIPurchaseDocument(array|ApprovePurchaseDocumentInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Purchase/ApproveSIIPurchaseDocument', $query, $body);
    }

    /**
     * Permite rechazar el contenido de un documento de compra que llega desde el SII
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Purchase\ApprovePurchaseDocumentInput $body  Body JSON (Api.Defontana.Models.Purchase.ApprovePurchaseDocumentInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function rejectSIIPurchaseDocument(array|ApprovePurchaseDocumentInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Purchase/RejectSIIPurchaseDocument', $query, $body);
    }

    /**
     * @param array<string,mixed>|\Defontana\Sdk\Model\Purchase\Ley19983DocumentInput $body  Body JSON (Api.Defontana.Models.Purchase.Ley19983DocumentInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function ley19983PurchaseDocument(array|Ley19983DocumentInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Purchase/Ley19983PurchaseDocument', $query, $body);
    }

    /**
     * Permite guardar documentos de compras asociados a la empresa.
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Purchase\PurchaseInput $body  Body JSON (Api.Defontana.Models.Purchase.PurchaseInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function savePurchase(array|PurchaseInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Purchase/SavePurchase', $query, $body);
    }

    /**
     * Permite generar una nota de crédito que anule un documento de compra
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Purchase\PurchaseCreditNoteInput $body  Body JSON (Api.Defontana.Models.Purchase.PurchaseCreditNoteInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function savePurchaseCreditNote(array|PurchaseCreditNoteInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Purchase/SavePurchaseCreditNote', $query, $body);
    }

    /**
     * Permite obtener la orden de compra asociada a un documento de compra
     *
     * @param string $Provider
     * @param string $DocumentType
     * @param int $Number
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getAssociatedPurchaseOrder(string $Provider, string $DocumentType, int $Number): array
    {
        $query = $this->filterParams([
            'Provider' => $Provider,
            'DocumentType' => $DocumentType,
            'Number' => $Number,
        ]);
        return $this->call('GET', '/api/Purchase/GetAssociatedPurchaseOrder', $query);
    }

    /**
     * Permite obtener los documentos de compra asociados a una orden de compra.
     *
     * @param int $PurchaseOrderNumber  Número de orden de compra.
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getPurchaseDocumentsByOrder(int $PurchaseOrderNumber): array
    {
        $query = $this->filterParams([
            'PurchaseOrderNumber' => $PurchaseOrderNumber,
        ]);
        return $this->call('GET', '/api/Purchase/GetPurchaseDocumentsByOrder', $query);
    }

    /**
     * Permite desvincular los documentos de compra asociados a una orden de compra
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Purchase\RemoveLinkedPurchaseDocumentsInput $body  Body JSON (Api.Defontana.Models.Purchase.RemoveLinkedPurchaseDocumentsInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function removeLinkedPurchaseDocuments(array|RemoveLinkedPurchaseDocumentsInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Purchase/RemoveLinkedPurchaseDocuments', $query, $body);
    }

    /**
     * Permite guardar documentos de compras asociados a la empresa omitiendo la generación de un comprobante contable para la misma.
     *
     * @param array<string,mixed>|\Defontana\Sdk\Model\Purchase\PurchaseInput $body  Body JSON (Api.Defontana.Models.Purchase.PurchaseInput)
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function savePurchaseSkipCentralization(array|PurchaseInput $body): array
    {
        $query = [];
        return $this->call('POST', '/api/Purchase/SavePurchaseSkipCentralization', $query, $body);
    }

    /**
     * Permite obtener el listado de documentos de compra
     *
     * @param int $itemsPerPage  Registros por página
     * @param int $pageNumber  Número de página
     * @param string|null $code  Código del documento
     *
     * @return array<string,mixed>|list<mixed>
     */
    public function getPurchaseDocuments(int $itemsPerPage, int $pageNumber, ?string $code = null): array
    {
        $query = $this->filterParams([
            'code' => $code,
            'itemsPerPage' => $itemsPerPage,
            'pageNumber' => $pageNumber,
        ]);
        return $this->call('GET', '/api/Purchase/GetPurchaseDocuments', $query);
    }
}

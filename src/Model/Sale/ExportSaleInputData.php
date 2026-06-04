<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $documentType
 * @var int|null $firstFolio
 * @var int|null $lastFolio
 * @var string|null $externalDocumentID
 * @var \Defontana\Sdk\Model\Sale\ExportSaleInputData_DateInput|null $emissionDate
 * @var \Defontana\Sdk\Model\Sale\ExportSaleInputData_DateInput|null $firstFeePaid
 * @var string|null $clientFile
 * @var \Defontana\Sdk\Model\Sale\ExportSaleInputData_externalClientInfo|null $clientInfo
 * @var string|null $contactIndex
 * @var string|null $paymentCondition
 * @var string|null $sellerFileId
 * @var \Defontana\Sdk\Model\Sale\ExportSaleInputData_AnalysisInput|null $clientAnalysis
 * @var \Defontana\Sdk\Model\Sale\ExportSaleInputData_AnalysisInput|null $saleAnalysis
 * @var string|null $billingCoin
 * @var float|null $billingRate
 * @var string|null $shopId
 * @var string|null $priceList
 * @var string|null $giro
 * @var string|null $district
 * @var float|null $contact
 * @var list<\Defontana\Sdk\Model\Sale\ExportSaleInputData_AttachedDocument>|null $attachedDocuments
 * @var \Defontana\Sdk\Model\Sale\ExportSaleInputData_StorageInput|null $storage
 * @var list<\Defontana\Sdk\Model\Sale\ExportSaleInputData_DetailInput>|null $details
 * @var list<\Defontana\Sdk\Model\Sale\ExportSaleInputData_Modifiers>|null $ventaRecDesGlobal
 * @var string|null $gloss
 * @var list<\Defontana\Sdk\Model\Sale\ExportSaleInputData_CustomField>|null $customFields
 * @var \Defontana\Sdk\Model\Sale\ExportSaleInputData_ExportDataInfo|null $exportData
 * @var bool|null $isTransferDocument
 */
final class ExportSaleInputData extends AbstractModel
{
    public function __construct(
        public ?string $documentType = null,
        public ?int $firstFolio = null,
        public ?int $lastFolio = null,
        public ?string $externalDocumentID = null,
        public ?\Defontana\Sdk\Model\Sale\ExportSaleInputData_DateInput $emissionDate = null,
        public ?\Defontana\Sdk\Model\Sale\ExportSaleInputData_DateInput $firstFeePaid = null,
        public ?string $clientFile = null,
        public ?\Defontana\Sdk\Model\Sale\ExportSaleInputData_externalClientInfo $clientInfo = null,
        public ?string $contactIndex = null,
        public ?string $paymentCondition = null,
        public ?string $sellerFileId = null,
        public ?\Defontana\Sdk\Model\Sale\ExportSaleInputData_AnalysisInput $clientAnalysis = null,
        public ?\Defontana\Sdk\Model\Sale\ExportSaleInputData_AnalysisInput $saleAnalysis = null,
        public ?string $billingCoin = null,
        public ?float $billingRate = null,
        public ?string $shopId = null,
        public ?string $priceList = null,
        public ?string $giro = null,
        public ?string $district = null,
        public ?float $contact = null,
        public ?array $attachedDocuments = null,
        public ?\Defontana\Sdk\Model\Sale\ExportSaleInputData_StorageInput $storage = null,
        public ?array $details = null,
        public ?array $ventaRecDesGlobal = null,
        public ?string $gloss = null,
        public ?array $customFields = null,
        public ?\Defontana\Sdk\Model\Sale\ExportSaleInputData_ExportDataInfo $exportData = null,
        public ?bool $isTransferDocument = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            documentType: $data['documentType'] ?? null,
            firstFolio: $data['firstFolio'] ?? null,
            lastFolio: $data['lastFolio'] ?? null,
            externalDocumentID: $data['externalDocumentID'] ?? null,
            emissionDate: isset($data['emissionDate']) && is_array($data['emissionDate']) ? ExportSaleInputData_DateInput::fromArray($data['emissionDate']) : null,
            firstFeePaid: isset($data['firstFeePaid']) && is_array($data['firstFeePaid']) ? ExportSaleInputData_DateInput::fromArray($data['firstFeePaid']) : null,
            clientFile: $data['clientFile'] ?? null,
            clientInfo: isset($data['clientInfo']) && is_array($data['clientInfo']) ? ExportSaleInputData_externalClientInfo::fromArray($data['clientInfo']) : null,
            contactIndex: $data['contactIndex'] ?? null,
            paymentCondition: $data['paymentCondition'] ?? null,
            sellerFileId: $data['sellerFileId'] ?? null,
            clientAnalysis: isset($data['clientAnalysis']) && is_array($data['clientAnalysis']) ? ExportSaleInputData_AnalysisInput::fromArray($data['clientAnalysis']) : null,
            saleAnalysis: isset($data['saleAnalysis']) && is_array($data['saleAnalysis']) ? ExportSaleInputData_AnalysisInput::fromArray($data['saleAnalysis']) : null,
            billingCoin: $data['billingCoin'] ?? null,
            billingRate: $data['billingRate'] ?? null,
            shopId: $data['shopId'] ?? null,
            priceList: $data['priceList'] ?? null,
            giro: $data['giro'] ?? null,
            district: $data['district'] ?? null,
            contact: $data['contact'] ?? null,
            attachedDocuments: isset($data['attachedDocuments']) && is_array($data['attachedDocuments']) ? array_map(static fn ($i) => is_array($i) ? ExportSaleInputData_AttachedDocument::fromArray($i) : $i, $data['attachedDocuments']) : null,
            storage: isset($data['storage']) && is_array($data['storage']) ? ExportSaleInputData_StorageInput::fromArray($data['storage']) : null,
            details: isset($data['details']) && is_array($data['details']) ? array_map(static fn ($i) => is_array($i) ? ExportSaleInputData_DetailInput::fromArray($i) : $i, $data['details']) : null,
            ventaRecDesGlobal: isset($data['ventaRecDesGlobal']) && is_array($data['ventaRecDesGlobal']) ? array_map(static fn ($i) => is_array($i) ? ExportSaleInputData_Modifiers::fromArray($i) : $i, $data['ventaRecDesGlobal']) : null,
            gloss: $data['gloss'] ?? null,
            customFields: isset($data['customFields']) && is_array($data['customFields']) ? array_map(static fn ($i) => is_array($i) ? ExportSaleInputData_CustomField::fromArray($i) : $i, $data['customFields']) : null,
            exportData: isset($data['exportData']) && is_array($data['exportData']) ? ExportSaleInputData_ExportDataInfo::fromArray($data['exportData']) : null,
            isTransferDocument: $data['isTransferDocument'] ?? null,
        );
    }
}

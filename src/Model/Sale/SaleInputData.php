<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $documentType
 * @var int|null $firstFolio
 * @var int|null $lastFolio
 * @var string|null $externalDocumentID
 * @var \Defontana\Sdk\Model\Sale\SaleInputData_DateInput|null $emissionDate
 * @var \Defontana\Sdk\Model\Sale\SaleInputData_DateInput|null $firstFeePaid
 * @var string|null $clientFile
 * @var string|null $contactIndex
 * @var string|null $rutMandante
 * @var string|null $paymentCondition
 * @var string|null $sellerFileId
 * @var \Defontana\Sdk\Model\Sale\SaleInputData_AnalysisInput|null $clientAnalysis
 * @var string|null $billingCoin
 * @var float|null $billingRate
 * @var string|null $shopId
 * @var string|null $priceList
 * @var string|null $giro
 * @var string|null $district
 * @var string|null $city
 * @var float|null $contact
 * @var list<\Defontana\Sdk\Model\Sale\SaleInputData_AttachedDocument>|null $attachedDocuments
 * @var \Defontana\Sdk\Model\Sale\SaleInputData_StorageInput|null $storage
 * @var list<\Defontana\Sdk\Model\Sale\SaleInputData_DetailInput>|null $details
 * @var list<\Defontana\Sdk\Model\Sale\SaleInputData_Taxes>|null $saleTaxes
 * @var list<\Defontana\Sdk\Model\Sale\SaleInputData_Modifiers>|null $ventaRecDesGlobal
 * @var string|null $gloss
 * @var list<\Defontana\Sdk\Model\Sale\SaleInputData_CustomField>|null $customFields
 * @var bool|null $isTransferDocument
 * @var \Defontana\Sdk\Model\Sale\SaleInputData_WoodManagementData|null $woodManagementInfo
 */
final class SaleInputData extends AbstractModel
{
    public function __construct(
        public ?string $documentType = null,
        public ?int $firstFolio = null,
        public ?int $lastFolio = null,
        public ?string $externalDocumentID = null,
        public ?\Defontana\Sdk\Model\Sale\SaleInputData_DateInput $emissionDate = null,
        public ?\Defontana\Sdk\Model\Sale\SaleInputData_DateInput $firstFeePaid = null,
        public ?string $clientFile = null,
        public ?string $contactIndex = null,
        public ?string $rutMandante = null,
        public ?string $paymentCondition = null,
        public ?string $sellerFileId = null,
        public ?\Defontana\Sdk\Model\Sale\SaleInputData_AnalysisInput $clientAnalysis = null,
        public ?string $billingCoin = null,
        public ?float $billingRate = null,
        public ?string $shopId = null,
        public ?string $priceList = null,
        public ?string $giro = null,
        public ?string $district = null,
        public ?string $city = null,
        public ?float $contact = null,
        public ?array $attachedDocuments = null,
        public ?\Defontana\Sdk\Model\Sale\SaleInputData_StorageInput $storage = null,
        public ?array $details = null,
        public ?array $saleTaxes = null,
        public ?array $ventaRecDesGlobal = null,
        public ?string $gloss = null,
        public ?array $customFields = null,
        public ?bool $isTransferDocument = null,
        public ?\Defontana\Sdk\Model\Sale\SaleInputData_WoodManagementData $woodManagementInfo = null,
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
            emissionDate: isset($data['emissionDate']) && is_array($data['emissionDate']) ? SaleInputData_DateInput::fromArray($data['emissionDate']) : null,
            firstFeePaid: isset($data['firstFeePaid']) && is_array($data['firstFeePaid']) ? SaleInputData_DateInput::fromArray($data['firstFeePaid']) : null,
            clientFile: $data['clientFile'] ?? null,
            contactIndex: $data['contactIndex'] ?? null,
            rutMandante: $data['rutMandante'] ?? null,
            paymentCondition: $data['paymentCondition'] ?? null,
            sellerFileId: $data['sellerFileId'] ?? null,
            clientAnalysis: isset($data['clientAnalysis']) && is_array($data['clientAnalysis']) ? SaleInputData_AnalysisInput::fromArray($data['clientAnalysis']) : null,
            billingCoin: $data['billingCoin'] ?? null,
            billingRate: $data['billingRate'] ?? null,
            shopId: $data['shopId'] ?? null,
            priceList: $data['priceList'] ?? null,
            giro: $data['giro'] ?? null,
            district: $data['district'] ?? null,
            city: $data['city'] ?? null,
            contact: $data['contact'] ?? null,
            attachedDocuments: isset($data['attachedDocuments']) && is_array($data['attachedDocuments']) ? array_map(static fn ($i) => is_array($i) ? SaleInputData_AttachedDocument::fromArray($i) : $i, $data['attachedDocuments']) : null,
            storage: isset($data['storage']) && is_array($data['storage']) ? SaleInputData_StorageInput::fromArray($data['storage']) : null,
            details: isset($data['details']) && is_array($data['details']) ? array_map(static fn ($i) => is_array($i) ? SaleInputData_DetailInput::fromArray($i) : $i, $data['details']) : null,
            saleTaxes: isset($data['saleTaxes']) && is_array($data['saleTaxes']) ? array_map(static fn ($i) => is_array($i) ? SaleInputData_Taxes::fromArray($i) : $i, $data['saleTaxes']) : null,
            ventaRecDesGlobal: isset($data['ventaRecDesGlobal']) && is_array($data['ventaRecDesGlobal']) ? array_map(static fn ($i) => is_array($i) ? SaleInputData_Modifiers::fromArray($i) : $i, $data['ventaRecDesGlobal']) : null,
            gloss: $data['gloss'] ?? null,
            customFields: isset($data['customFields']) && is_array($data['customFields']) ? array_map(static fn ($i) => is_array($i) ? SaleInputData_CustomField::fromArray($i) : $i, $data['customFields']) : null,
            isTransferDocument: $data['isTransferDocument'] ?? null,
            woodManagementInfo: isset($data['woodManagementInfo']) && is_array($data['woodManagementInfo']) ? SaleInputData_WoodManagementData::fromArray($data['woodManagementInfo']) : null,
        );
    }
}

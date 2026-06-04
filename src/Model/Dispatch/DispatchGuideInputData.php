<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Dispatch;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $documentType
 * @var int|null $firstFolio
 * @var int|null $lastFolio
 * @var string|null $externalDocumentID
 * @var \Defontana\Sdk\Model\Dispatch\DateInput|null $emissionDate
 * @var \Defontana\Sdk\Model\Dispatch\DateInput|null $firstFeePaid
 * @var string|null $clientFile
 * @var string|null $contactIndex
 * @var string|null $paymentCondition
 * @var string|null $sellerFileId
 * @var \Defontana\Sdk\Model\Dispatch\AnalysisInput|null $clientAnalysis
 * @var string|null $billingCoin
 * @var float|null $billingRate
 * @var string|null $shopId
 * @var string|null $priceList
 * @var string|null $giro
 * @var string|null $district
 * @var string|null $city
 * @var float|null $contact
 * @var list<\Defontana\Sdk\Model\Dispatch\DispatchGuideAttachedDocument>|null $attachedDocuments
 * @var \Defontana\Sdk\Model\Dispatch\StorageInput|null $originStorage
 * @var \Defontana\Sdk\Model\Dispatch\StorageInput|null $destinationStorage
 * @var \Defontana\Sdk\Model\Dispatch\DispatchInfo|null $dispatchInfo
 * @var list<\Defontana\Sdk\Model\Dispatch\DetailInput>|null $details
 * @var list<\Defontana\Sdk\Model\Dispatch\Taxes>|null $saleTaxes
 * @var list<\Defontana\Sdk\Model\Dispatch\DispatchGuideModifiers>|null $ventaRecDesGlobal
 * @var string|null $gloss
 * @var list<\Defontana\Sdk\Model\Dispatch\DispatchCustomField>|null $customFields
 * @var bool|null $isTransferDocument
 */
final class DispatchGuideInputData extends AbstractModel
{
    public function __construct(
        public ?string $documentType = null,
        public ?int $firstFolio = null,
        public ?int $lastFolio = null,
        public ?string $externalDocumentID = null,
        public ?\Defontana\Sdk\Model\Dispatch\DateInput $emissionDate = null,
        public ?\Defontana\Sdk\Model\Dispatch\DateInput $firstFeePaid = null,
        public ?string $clientFile = null,
        public ?string $contactIndex = null,
        public ?string $paymentCondition = null,
        public ?string $sellerFileId = null,
        public ?\Defontana\Sdk\Model\Dispatch\AnalysisInput $clientAnalysis = null,
        public ?string $billingCoin = null,
        public ?float $billingRate = null,
        public ?string $shopId = null,
        public ?string $priceList = null,
        public ?string $giro = null,
        public ?string $district = null,
        public ?string $city = null,
        public ?float $contact = null,
        public ?array $attachedDocuments = null,
        public ?\Defontana\Sdk\Model\Dispatch\StorageInput $originStorage = null,
        public ?\Defontana\Sdk\Model\Dispatch\StorageInput $destinationStorage = null,
        public ?\Defontana\Sdk\Model\Dispatch\DispatchInfo $dispatchInfo = null,
        public ?array $details = null,
        public ?array $saleTaxes = null,
        public ?array $ventaRecDesGlobal = null,
        public ?string $gloss = null,
        public ?array $customFields = null,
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
            emissionDate: isset($data['emissionDate']) && is_array($data['emissionDate']) ? DateInput::fromArray($data['emissionDate']) : null,
            firstFeePaid: isset($data['firstFeePaid']) && is_array($data['firstFeePaid']) ? DateInput::fromArray($data['firstFeePaid']) : null,
            clientFile: $data['clientFile'] ?? null,
            contactIndex: $data['contactIndex'] ?? null,
            paymentCondition: $data['paymentCondition'] ?? null,
            sellerFileId: $data['sellerFileId'] ?? null,
            clientAnalysis: isset($data['clientAnalysis']) && is_array($data['clientAnalysis']) ? AnalysisInput::fromArray($data['clientAnalysis']) : null,
            billingCoin: $data['billingCoin'] ?? null,
            billingRate: $data['billingRate'] ?? null,
            shopId: $data['shopId'] ?? null,
            priceList: $data['priceList'] ?? null,
            giro: $data['giro'] ?? null,
            district: $data['district'] ?? null,
            city: $data['city'] ?? null,
            contact: $data['contact'] ?? null,
            attachedDocuments: isset($data['attachedDocuments']) && is_array($data['attachedDocuments']) ? array_map(static fn ($i) => is_array($i) ? DispatchGuideAttachedDocument::fromArray($i) : $i, $data['attachedDocuments']) : null,
            originStorage: isset($data['originStorage']) && is_array($data['originStorage']) ? StorageInput::fromArray($data['originStorage']) : null,
            destinationStorage: isset($data['destinationStorage']) && is_array($data['destinationStorage']) ? StorageInput::fromArray($data['destinationStorage']) : null,
            dispatchInfo: isset($data['dispatchInfo']) && is_array($data['dispatchInfo']) ? DispatchInfo::fromArray($data['dispatchInfo']) : null,
            details: isset($data['details']) && is_array($data['details']) ? array_map(static fn ($i) => is_array($i) ? DetailInput::fromArray($i) : $i, $data['details']) : null,
            saleTaxes: isset($data['saleTaxes']) && is_array($data['saleTaxes']) ? array_map(static fn ($i) => is_array($i) ? Taxes::fromArray($i) : $i, $data['saleTaxes']) : null,
            ventaRecDesGlobal: isset($data['ventaRecDesGlobal']) && is_array($data['ventaRecDesGlobal']) ? array_map(static fn ($i) => is_array($i) ? DispatchGuideModifiers::fromArray($i) : $i, $data['ventaRecDesGlobal']) : null,
            gloss: $data['gloss'] ?? null,
            customFields: isset($data['customFields']) && is_array($data['customFields']) ? array_map(static fn ($i) => is_array($i) ? DispatchCustomField::fromArray($i) : $i, $data['customFields']) : null,
            isTransferDocument: $data['isTransferDocument'] ?? null,
        );
    }
}

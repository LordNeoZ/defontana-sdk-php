<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $documentType
 * @var int|null $firstFolio
 * @var string|null $externalDocumentID
 * @var \Defontana\Sdk\Model\Sale\DateInput|null $emissionDate
 * @var \Defontana\Sdk\Model\Sale\DateInput|null $firstFeePaid
 * @var string|null $clientFile
 * @var string|null $contactIndex
 * @var string|null $paymentCondition
 * @var string|null $sellerFileId
 * @var \Defontana\Sdk\Model\Sale\AnalysisInput|null $clientAnalysis
 * @var \Defontana\Sdk\Model\Sale\AnalysisInput|null $saleAnalysis
 * @var string|null $billingCoin
 * @var float|null $billingRate
 * @var string|null $shopId
 * @var string|null $priceList
 * @var string|null $giro
 * @var string|null $district
 * @var string|null $city
 * @var float|null $contact
 * @var \Defontana\Sdk\Model\Sale\StorageInput|null $storage
 * @var list<\Defontana\Sdk\Model\Sale\GrossAmountsSaleInput_GrossSaleDetailInput>|null $details
 * @var string|null $gloss
 * @var bool|null $isTransferDocument
 */
final class GrossAmountsSaleInput extends AbstractModel
{
    public function __construct(
        public ?string $documentType = null,
        public ?int $firstFolio = null,
        public ?string $externalDocumentID = null,
        public ?\Defontana\Sdk\Model\Sale\DateInput $emissionDate = null,
        public ?\Defontana\Sdk\Model\Sale\DateInput $firstFeePaid = null,
        public ?string $clientFile = null,
        public ?string $contactIndex = null,
        public ?string $paymentCondition = null,
        public ?string $sellerFileId = null,
        public ?\Defontana\Sdk\Model\Sale\AnalysisInput $clientAnalysis = null,
        public ?\Defontana\Sdk\Model\Sale\AnalysisInput $saleAnalysis = null,
        public ?string $billingCoin = null,
        public ?float $billingRate = null,
        public ?string $shopId = null,
        public ?string $priceList = null,
        public ?string $giro = null,
        public ?string $district = null,
        public ?string $city = null,
        public ?float $contact = null,
        public ?\Defontana\Sdk\Model\Sale\StorageInput $storage = null,
        public ?array $details = null,
        public ?string $gloss = null,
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
            externalDocumentID: $data['externalDocumentID'] ?? null,
            emissionDate: isset($data['emissionDate']) && is_array($data['emissionDate']) ? DateInput::fromArray($data['emissionDate']) : null,
            firstFeePaid: isset($data['firstFeePaid']) && is_array($data['firstFeePaid']) ? DateInput::fromArray($data['firstFeePaid']) : null,
            clientFile: $data['clientFile'] ?? null,
            contactIndex: $data['contactIndex'] ?? null,
            paymentCondition: $data['paymentCondition'] ?? null,
            sellerFileId: $data['sellerFileId'] ?? null,
            clientAnalysis: isset($data['clientAnalysis']) && is_array($data['clientAnalysis']) ? AnalysisInput::fromArray($data['clientAnalysis']) : null,
            saleAnalysis: isset($data['saleAnalysis']) && is_array($data['saleAnalysis']) ? AnalysisInput::fromArray($data['saleAnalysis']) : null,
            billingCoin: $data['billingCoin'] ?? null,
            billingRate: $data['billingRate'] ?? null,
            shopId: $data['shopId'] ?? null,
            priceList: $data['priceList'] ?? null,
            giro: $data['giro'] ?? null,
            district: $data['district'] ?? null,
            city: $data['city'] ?? null,
            contact: $data['contact'] ?? null,
            storage: isset($data['storage']) && is_array($data['storage']) ? StorageInput::fromArray($data['storage']) : null,
            details: isset($data['details']) && is_array($data['details']) ? array_map(static fn ($i) => is_array($i) ? GrossAmountsSaleInput_GrossSaleDetailInput::fromArray($i) : $i, $data['details']) : null,
            gloss: $data['gloss'] ?? null,
            isTransferDocument: $data['isTransferDocument'] ?? null,
        );
    }
}

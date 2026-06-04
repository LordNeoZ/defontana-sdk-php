<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var \Defontana\Sdk\Model\Sale\DateInput|null $emissionDate
 * @var \Defontana\Sdk\Model\Sale\DateInput|null $dueDate
 * @var \Defontana\Sdk\Model\Sale\DateInput|null $firstFeePaid
 * @var int|null $folio
 * @var string|null $gloss
 * @var bool|null $isTransferDocument
 * @var string|null $incomeCoinId
 * @var float|null $incomeRate
 * @var string|null $billingCoinId
 * @var float|null $billingRate
 * @var float|null $commissionPercent
 * @var string|null $shopId
 * @var string|null $paymentConditionId
 * @var string|null $documentTypeId
 * @var string|null $sellerFileId
 * @var string|null $clientFileId
 * @var string|null $remateNumber
 * @var string|null $loteNumber
 * @var list<\Defontana\Sdk\Model\Sale\LiqFactAttachedDocument>|null $settlementAttachedDocuments
 * @var list<\Defontana\Sdk\Model\Sale\LiqFactAttachedDocumentRange>|null $settlementAttachedDocumentsByRange
 */
final class SaveLiqFactInput extends AbstractModel
{
    public function __construct(
        public ?\Defontana\Sdk\Model\Sale\DateInput $emissionDate = null,
        public ?\Defontana\Sdk\Model\Sale\DateInput $dueDate = null,
        public ?\Defontana\Sdk\Model\Sale\DateInput $firstFeePaid = null,
        public ?int $folio = null,
        public ?string $gloss = null,
        public ?bool $isTransferDocument = null,
        public ?string $incomeCoinId = null,
        public ?float $incomeRate = null,
        public ?string $billingCoinId = null,
        public ?float $billingRate = null,
        public ?float $commissionPercent = null,
        public ?string $shopId = null,
        public ?string $paymentConditionId = null,
        public ?string $documentTypeId = null,
        public ?string $sellerFileId = null,
        public ?string $clientFileId = null,
        public ?string $remateNumber = null,
        public ?string $loteNumber = null,
        public ?array $settlementAttachedDocuments = null,
        public ?array $settlementAttachedDocumentsByRange = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            emissionDate: isset($data['emissionDate']) && is_array($data['emissionDate']) ? DateInput::fromArray($data['emissionDate']) : null,
            dueDate: isset($data['dueDate']) && is_array($data['dueDate']) ? DateInput::fromArray($data['dueDate']) : null,
            firstFeePaid: isset($data['firstFeePaid']) && is_array($data['firstFeePaid']) ? DateInput::fromArray($data['firstFeePaid']) : null,
            folio: $data['folio'] ?? null,
            gloss: $data['gloss'] ?? null,
            isTransferDocument: $data['isTransferDocument'] ?? null,
            incomeCoinId: $data['incomeCoinId'] ?? null,
            incomeRate: $data['incomeRate'] ?? null,
            billingCoinId: $data['billingCoinId'] ?? null,
            billingRate: $data['billingRate'] ?? null,
            commissionPercent: $data['commissionPercent'] ?? null,
            shopId: $data['shopId'] ?? null,
            paymentConditionId: $data['paymentConditionId'] ?? null,
            documentTypeId: $data['documentTypeId'] ?? null,
            sellerFileId: $data['sellerFileId'] ?? null,
            clientFileId: $data['clientFileId'] ?? null,
            remateNumber: $data['remateNumber'] ?? null,
            loteNumber: $data['loteNumber'] ?? null,
            settlementAttachedDocuments: isset($data['settlementAttachedDocuments']) && is_array($data['settlementAttachedDocuments']) ? array_map(static fn ($i) => is_array($i) ? LiqFactAttachedDocument::fromArray($i) : $i, $data['settlementAttachedDocuments']) : null,
            settlementAttachedDocumentsByRange: isset($data['settlementAttachedDocumentsByRange']) && is_array($data['settlementAttachedDocumentsByRange']) ? array_map(static fn ($i) => is_array($i) ? LiqFactAttachedDocumentRange::fromArray($i) : $i, $data['settlementAttachedDocumentsByRange']) : null,
        );
    }
}

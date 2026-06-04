<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Purchase;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $documentTypeId
 * @var string|null $documentEmissionDate
 * @var string|null $documentDueDate
 * @var string|null $accountingDate
 * @var string|null $providerId
 * @var float|null $referencedDocument
 * @var int|null $documentNumber
 * @var string|null $documentPlatformId
 * @var string|null $paymentConditionId
 * @var string|null $address
 * @var string|null $shopId
 * @var string|null $providerTypeId
 * @var string|null $providerAccountBusinessCenterId
 * @var string|null $providerAccountClassifier01
 * @var string|null $providerAccountClassifier02
 * @var float|null $amountBeforeTaxes
 * @var float|null $amountExempt
 * @var float|null $amountTotal
 * @var list<\Defontana\Sdk\Model\Purchase\PurchaseDetails>|null $purchaseDetails
 * @var list<\Defontana\Sdk\Model\Purchase\GeneralTaxes>|null $taxes
 * @var float|null $modifier
 * @var string|null $nonRecoverableTaxCode
 * @var string|null $comment
 * @var list<\Defontana\Sdk\Model\Purchase\CustomField>|null $customFields
 * @var \Defontana\Sdk\Model\Purchase\ReferencedCreditNoteAPI|null $referencedNc
 */
final class PurchaseInput extends AbstractModel
{
    public function __construct(
        public ?string $documentTypeId = null,
        public ?string $documentEmissionDate = null,
        public ?string $documentDueDate = null,
        public ?string $accountingDate = null,
        public ?string $providerId = null,
        public ?float $referencedDocument = null,
        public ?int $documentNumber = null,
        public ?string $documentPlatformId = null,
        public ?string $paymentConditionId = null,
        public ?string $address = null,
        public ?string $shopId = null,
        public ?string $providerTypeId = null,
        public ?string $providerAccountBusinessCenterId = null,
        public ?string $providerAccountClassifier01 = null,
        public ?string $providerAccountClassifier02 = null,
        public ?float $amountBeforeTaxes = null,
        public ?float $amountExempt = null,
        public ?float $amountTotal = null,
        public ?array $purchaseDetails = null,
        public ?array $taxes = null,
        public ?float $modifier = null,
        public ?string $nonRecoverableTaxCode = null,
        public ?string $comment = null,
        public ?array $customFields = null,
        public ?\Defontana\Sdk\Model\Purchase\ReferencedCreditNoteAPI $referencedNc = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            documentTypeId: $data['documentTypeId'] ?? null,
            documentEmissionDate: $data['documentEmissionDate'] ?? null,
            documentDueDate: $data['documentDueDate'] ?? null,
            accountingDate: $data['accountingDate'] ?? null,
            providerId: $data['providerId'] ?? null,
            referencedDocument: $data['referencedDocument'] ?? null,
            documentNumber: $data['documentNumber'] ?? null,
            documentPlatformId: $data['documentPlatformId'] ?? null,
            paymentConditionId: $data['paymentConditionId'] ?? null,
            address: $data['address'] ?? null,
            shopId: $data['shopId'] ?? null,
            providerTypeId: $data['providerTypeId'] ?? null,
            providerAccountBusinessCenterId: $data['providerAccountBusinessCenterId'] ?? null,
            providerAccountClassifier01: $data['providerAccountClassifier01'] ?? null,
            providerAccountClassifier02: $data['providerAccountClassifier02'] ?? null,
            amountBeforeTaxes: $data['amountBeforeTaxes'] ?? null,
            amountExempt: $data['amountExempt'] ?? null,
            amountTotal: $data['amountTotal'] ?? null,
            purchaseDetails: isset($data['purchaseDetails']) && is_array($data['purchaseDetails']) ? array_map(static fn ($i) => is_array($i) ? PurchaseDetails::fromArray($i) : $i, $data['purchaseDetails']) : null,
            taxes: isset($data['taxes']) && is_array($data['taxes']) ? array_map(static fn ($i) => is_array($i) ? GeneralTaxes::fromArray($i) : $i, $data['taxes']) : null,
            modifier: $data['modifier'] ?? null,
            nonRecoverableTaxCode: $data['nonRecoverableTaxCode'] ?? null,
            comment: $data['comment'] ?? null,
            customFields: isset($data['customFields']) && is_array($data['customFields']) ? array_map(static fn ($i) => is_array($i) ? CustomField::fromArray($i) : $i, $data['customFields']) : null,
            referencedNc: isset($data['referencedNc']) && is_array($data['referencedNc']) ? ReferencedCreditNoteAPI::fromArray($data['referencedNc']) : null,
        );
    }
}

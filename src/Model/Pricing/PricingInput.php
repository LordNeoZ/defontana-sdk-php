<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Pricing;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $clientFileId
 * @var string|null $sellerFileId
 * @var string|null $documentTypeId
 * @var string|null $paymentConditionId
 * @var string|null $priceListId
 * @var string|null $giro
 * @var string|null $district
 * @var string|null $billingCoinId
 * @var float|null $billingRate
 * @var string|null $gloss
 * @var string|null $description
 * @var string|null $state
 * @var int|null $folio
 * @var int|null $templateId
 * @var string|null $closingProbability
 * @var \Defontana\Sdk\Model\Pricing\DateInput|null $emissionDate
 * @var \Defontana\Sdk\Model\Pricing\DateInput|null $dueDate
 * @var \Defontana\Sdk\Model\Pricing\DateInput|null $closingDate
 * @var list<\Defontana\Sdk\Model\Pricing\PricingDetailInput>|null $details
 * @var list<\Defontana\Sdk\Model\Pricing\EspecificTaxInput>|null $taxes
 * @var list<\Defontana\Sdk\Model\Pricing\ModifierInput>|null $modifiers
 * @var list<\Defontana\Sdk\Model\Pricing\CustomFieldInput>|null $customFields
 * @var bool|null $isTemplate
 * @var int|null $contactIndex
 * @var int|null $contactId
 */
final class PricingInput extends AbstractModel
{
    public function __construct(
        public ?string $clientFileId = null,
        public ?string $sellerFileId = null,
        public ?string $documentTypeId = null,
        public ?string $paymentConditionId = null,
        public ?string $priceListId = null,
        public ?string $giro = null,
        public ?string $district = null,
        public ?string $billingCoinId = null,
        public ?float $billingRate = null,
        public ?string $gloss = null,
        public ?string $description = null,
        public ?string $state = null,
        public ?int $folio = null,
        public ?int $templateId = null,
        public ?string $closingProbability = null,
        public ?\Defontana\Sdk\Model\Pricing\DateInput $emissionDate = null,
        public ?\Defontana\Sdk\Model\Pricing\DateInput $dueDate = null,
        public ?\Defontana\Sdk\Model\Pricing\DateInput $closingDate = null,
        public ?array $details = null,
        public ?array $taxes = null,
        public ?array $modifiers = null,
        public ?array $customFields = null,
        public ?bool $isTemplate = null,
        public ?int $contactIndex = null,
        public ?int $contactId = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            clientFileId: $data['clientFileId'] ?? null,
            sellerFileId: $data['sellerFileId'] ?? null,
            documentTypeId: $data['documentTypeId'] ?? null,
            paymentConditionId: $data['paymentConditionId'] ?? null,
            priceListId: $data['priceListId'] ?? null,
            giro: $data['giro'] ?? null,
            district: $data['district'] ?? null,
            billingCoinId: $data['billingCoinId'] ?? null,
            billingRate: $data['billingRate'] ?? null,
            gloss: $data['gloss'] ?? null,
            description: $data['description'] ?? null,
            state: $data['state'] ?? null,
            folio: $data['folio'] ?? null,
            templateId: $data['templateId'] ?? null,
            closingProbability: $data['closingProbability'] ?? null,
            emissionDate: isset($data['emissionDate']) && is_array($data['emissionDate']) ? DateInput::fromArray($data['emissionDate']) : null,
            dueDate: isset($data['dueDate']) && is_array($data['dueDate']) ? DateInput::fromArray($data['dueDate']) : null,
            closingDate: isset($data['closingDate']) && is_array($data['closingDate']) ? DateInput::fromArray($data['closingDate']) : null,
            details: isset($data['details']) && is_array($data['details']) ? array_map(static fn ($i) => is_array($i) ? PricingDetailInput::fromArray($i) : $i, $data['details']) : null,
            taxes: isset($data['taxes']) && is_array($data['taxes']) ? array_map(static fn ($i) => is_array($i) ? EspecificTaxInput::fromArray($i) : $i, $data['taxes']) : null,
            modifiers: isset($data['modifiers']) && is_array($data['modifiers']) ? array_map(static fn ($i) => is_array($i) ? ModifierInput::fromArray($i) : $i, $data['modifiers']) : null,
            customFields: isset($data['customFields']) && is_array($data['customFields']) ? array_map(static fn ($i) => is_array($i) ? CustomFieldInput::fromArray($i) : $i, $data['customFields']) : null,
            isTemplate: $data['isTemplate'] ?? null,
            contactIndex: $data['contactIndex'] ?? null,
            contactId: $data['contactId'] ?? null,
        );
    }
}

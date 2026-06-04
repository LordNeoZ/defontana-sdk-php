<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\PurchaseOrder;

use Defontana\Sdk\Model\AbstractModel;
use Defontana\Sdk\Model\Sale\AutomaticSimpleSale_ClientSaveInfo;


/**
 * @var string|null $providerID
 * @var \Defontana\Sdk\Model\Sale\AutomaticSimpleSale_ClientSaveInfo|null $providerData
 * @var string|null $serie
 * @var int|null $number
 * @var string|null $businessCenter
 * @var string|null $coinID
 * @var string|null $paymentCondition
 * @var string|null $documentTypeId
 * @var float|null $exchangeRate
 * @var string|null $receiptDate
 * @var string|null $expirationDate
 * @var string|null $emissionDate
 * @var float|null $amountBeforeTaxes
 * @var float|null $modifiers
 * @var float|null $amountExempt
 * @var float|null $amountTotal
 * @var float|null $taxes
 * @var list<\Defontana\Sdk\Model\PurchaseOrder\PurchaseOrderDetail>|null $details
 * @var string|null $dispatchContact
 * @var string|null $dispatchAddress
 * @var string|null $dispatchDistrict
 * @var string|null $dispatchState
 * @var string|null $dispatchCity
 * @var string|null $dispatchCountry
 * @var string|null $dispatchPhone
 * @var string|null $comment
 * @var list<\Defontana\Sdk\Model\PurchaseOrder\CustomFieldInput>|null $customFields
 * @var list<\Defontana\Sdk\Model\PurchaseOrder\TaxInput>|null $taxesOC
 */
final class PurchaseOrderInput extends AbstractModel
{
    public function __construct(
        public ?string $providerID = null,
        public ?\Defontana\Sdk\Model\Sale\AutomaticSimpleSale_ClientSaveInfo $providerData = null,
        public ?string $serie = null,
        public ?int $number = null,
        public ?string $businessCenter = null,
        public ?string $coinID = null,
        public ?string $paymentCondition = null,
        public ?string $documentTypeId = null,
        public ?float $exchangeRate = null,
        public ?string $receiptDate = null,
        public ?string $expirationDate = null,
        public ?string $emissionDate = null,
        public ?float $amountBeforeTaxes = null,
        public ?float $modifiers = null,
        public ?float $amountExempt = null,
        public ?float $amountTotal = null,
        public ?float $taxes = null,
        public ?array $details = null,
        public ?string $dispatchContact = null,
        public ?string $dispatchAddress = null,
        public ?string $dispatchDistrict = null,
        public ?string $dispatchState = null,
        public ?string $dispatchCity = null,
        public ?string $dispatchCountry = null,
        public ?string $dispatchPhone = null,
        public ?string $comment = null,
        public ?array $customFields = null,
        public ?array $taxesOC = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            providerID: $data['providerID'] ?? null,
            providerData: isset($data['providerData']) && is_array($data['providerData']) ? \Defontana\Sdk\Model\Sale\AutomaticSimpleSale_ClientSaveInfo::fromArray($data['providerData']) : null,
            serie: $data['serie'] ?? null,
            number: $data['number'] ?? null,
            businessCenter: $data['businessCenter'] ?? null,
            coinID: $data['coinID'] ?? null,
            paymentCondition: $data['paymentCondition'] ?? null,
            documentTypeId: $data['documentTypeId'] ?? null,
            exchangeRate: $data['exchangeRate'] ?? null,
            receiptDate: $data['receiptDate'] ?? null,
            expirationDate: $data['expirationDate'] ?? null,
            emissionDate: $data['emissionDate'] ?? null,
            amountBeforeTaxes: $data['amountBeforeTaxes'] ?? null,
            modifiers: $data['modifiers'] ?? null,
            amountExempt: $data['amountExempt'] ?? null,
            amountTotal: $data['amountTotal'] ?? null,
            taxes: $data['taxes'] ?? null,
            details: isset($data['details']) && is_array($data['details']) ? array_map(static fn ($i) => is_array($i) ? PurchaseOrderDetail::fromArray($i) : $i, $data['details']) : null,
            dispatchContact: $data['dispatchContact'] ?? null,
            dispatchAddress: $data['dispatchAddress'] ?? null,
            dispatchDistrict: $data['dispatchDistrict'] ?? null,
            dispatchState: $data['dispatchState'] ?? null,
            dispatchCity: $data['dispatchCity'] ?? null,
            dispatchCountry: $data['dispatchCountry'] ?? null,
            dispatchPhone: $data['dispatchPhone'] ?? null,
            comment: $data['comment'] ?? null,
            customFields: isset($data['customFields']) && is_array($data['customFields']) ? array_map(static fn ($i) => is_array($i) ? CustomFieldInput::fromArray($i) : $i, $data['customFields']) : null,
            taxesOC: isset($data['taxesOC']) && is_array($data['taxesOC']) ? array_map(static fn ($i) => is_array($i) ? TaxInput::fromArray($i) : $i, $data['taxesOC']) : null,
        );
    }
}

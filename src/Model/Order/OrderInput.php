<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Order;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $documentTypeId
 * @var float|null $number
 * @var string|null $pricingId
 * @var string|null $clientFileId
 * @var string|null $sellerFileId
 * @var string|null $referenceNumber
 * @var string|null $paymentConditionId
 * @var string|null $billingCoinId
 * @var float|null $billingRate
 * @var string|null $shopId
 * @var string|null $priceListId
 * @var string|null $billingType
 * @var string|null $giro
 * @var string|null $district
 * @var list<\Defontana\Sdk\Model\Order\OrderDetails>|null $orderDetails
 * @var list<\Defontana\Sdk\Model\Order\GeneralTaxes>|null $taxes
 * @var \Defontana\Sdk\Model\Order\Date|null $creationDate
 * @var \Defontana\Sdk\Model\Order\Date|null $expirationDate
 * @var string|null $glossGeneral
 * @var string|null $glossDispatch
 * @var string|null $glossBill
 * @var string|null $glossPresentation
 * @var list<\Defontana\Sdk\Model\Order\Modifiers>|null $orderRecDesGlobal
 * @var list<\Defontana\Sdk\Model\Order\CustomFieldInput>|null $customFields
 */
final class OrderInput extends AbstractModel
{
    public function __construct(
        public ?string $documentTypeId = null,
        public ?float $number = null,
        public ?string $pricingId = null,
        public ?string $clientFileId = null,
        public ?string $sellerFileId = null,
        public ?string $referenceNumber = null,
        public ?string $paymentConditionId = null,
        public ?string $billingCoinId = null,
        public ?float $billingRate = null,
        public ?string $shopId = null,
        public ?string $priceListId = null,
        public ?string $billingType = null,
        public ?string $giro = null,
        public ?string $district = null,
        public ?array $orderDetails = null,
        public ?array $taxes = null,
        public ?\Defontana\Sdk\Model\Order\Date $creationDate = null,
        public ?\Defontana\Sdk\Model\Order\Date $expirationDate = null,
        public ?string $glossGeneral = null,
        public ?string $glossDispatch = null,
        public ?string $glossBill = null,
        public ?string $glossPresentation = null,
        public ?array $orderRecDesGlobal = null,
        public ?array $customFields = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            documentTypeId: $data['documentTypeId'] ?? null,
            number: $data['number'] ?? null,
            pricingId: $data['pricingId'] ?? null,
            clientFileId: $data['clientFileId'] ?? null,
            sellerFileId: $data['sellerFileId'] ?? null,
            referenceNumber: $data['referenceNumber'] ?? null,
            paymentConditionId: $data['paymentConditionId'] ?? null,
            billingCoinId: $data['billingCoinId'] ?? null,
            billingRate: $data['billingRate'] ?? null,
            shopId: $data['shopId'] ?? null,
            priceListId: $data['priceListId'] ?? null,
            billingType: $data['billingType'] ?? null,
            giro: $data['giro'] ?? null,
            district: $data['district'] ?? null,
            orderDetails: isset($data['orderDetails']) && is_array($data['orderDetails']) ? array_map(static fn ($i) => is_array($i) ? OrderDetails::fromArray($i) : $i, $data['orderDetails']) : null,
            taxes: isset($data['taxes']) && is_array($data['taxes']) ? array_map(static fn ($i) => is_array($i) ? GeneralTaxes::fromArray($i) : $i, $data['taxes']) : null,
            creationDate: isset($data['creationDate']) && is_array($data['creationDate']) ? Date::fromArray($data['creationDate']) : null,
            expirationDate: isset($data['expirationDate']) && is_array($data['expirationDate']) ? Date::fromArray($data['expirationDate']) : null,
            glossGeneral: $data['glossGeneral'] ?? null,
            glossDispatch: $data['glossDispatch'] ?? null,
            glossBill: $data['glossBill'] ?? null,
            glossPresentation: $data['glossPresentation'] ?? null,
            orderRecDesGlobal: isset($data['orderRecDesGlobal']) && is_array($data['orderRecDesGlobal']) ? array_map(static fn ($i) => is_array($i) ? Modifiers::fromArray($i) : $i, $data['orderRecDesGlobal']) : null,
            customFields: isset($data['customFields']) && is_array($data['customFields']) ? array_map(static fn ($i) => is_array($i) ? CustomFieldInput::fromArray($i) : $i, $data['customFields']) : null,
        );
    }
}

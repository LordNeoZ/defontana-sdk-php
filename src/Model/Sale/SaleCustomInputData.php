<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $invoiceType
 * @var string|null $invoiceDateTime
 * @var string|null $propertyID
 * @var string|null $posID
 * @var string|null $acteco
 * @var string|null $codSucSII
 * @var float|null $totalAmount
 * @var string|null $transactionID
 * @var \Defontana\Sdk\Model\Sale\Customer|null $customer
 * @var list<\Defontana\Sdk\Model\Sale\Items>|null $items
 * @var list<\Defontana\Sdk\Model\Sale\Tenders>|null $tenders
 */
final class SaleCustomInputData extends AbstractModel
{
    public function __construct(
        public ?string $invoiceType = null,
        public ?string $invoiceDateTime = null,
        public ?string $propertyID = null,
        public ?string $posID = null,
        public ?string $acteco = null,
        public ?string $codSucSII = null,
        public ?float $totalAmount = null,
        public ?string $transactionID = null,
        public ?\Defontana\Sdk\Model\Sale\Customer $customer = null,
        public ?array $items = null,
        public ?array $tenders = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            invoiceType: $data['invoiceType'] ?? null,
            invoiceDateTime: $data['invoiceDateTime'] ?? null,
            propertyID: $data['propertyID'] ?? null,
            posID: $data['posID'] ?? null,
            acteco: $data['acteco'] ?? null,
            codSucSII: $data['codSucSII'] ?? null,
            totalAmount: $data['totalAmount'] ?? null,
            transactionID: $data['transactionID'] ?? null,
            customer: isset($data['customer']) && is_array($data['customer']) ? Customer::fromArray($data['customer']) : null,
            items: isset($data['items']) && is_array($data['items']) ? array_map(static fn ($i) => is_array($i) ? Items::fromArray($i) : $i, $data['items']) : null,
            tenders: isset($data['tenders']) && is_array($data['tenders']) ? array_map(static fn ($i) => is_array($i) ? Tenders::fromArray($i) : $i, $data['tenders']) : null,
        );
    }
}

<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Order;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $type
 * @var bool|null $isExempt
 * @var bool|null $isService
 * @var string|null $code
 * @var string|null $unit
 * @var float|null $count
 * @var float|null $price
 * @var \Defontana\Sdk\Model\Order\DeliveryTimeOrder|null $deliveryTime
 * @var \Defontana\Sdk\Model\Order\DiscountOrder|null $discount
 * @var \Defontana\Sdk\Model\Order\TaxOrder|null $tax
 * @var string|null $comment
 * @var string|null $productName
 * @var \Defontana\Sdk\Model\Order\Date|null $deliveryDate
 */
final class OrderUpdateDetails extends AbstractModel
{
    public function __construct(
        public ?string $type = null,
        public ?bool $isExempt = null,
        public ?bool $isService = null,
        public ?string $code = null,
        public ?string $unit = null,
        public ?float $count = null,
        public ?float $price = null,
        public ?\Defontana\Sdk\Model\Order\DeliveryTimeOrder $deliveryTime = null,
        public ?\Defontana\Sdk\Model\Order\DiscountOrder $discount = null,
        public ?\Defontana\Sdk\Model\Order\TaxOrder $tax = null,
        public ?string $comment = null,
        public ?string $productName = null,
        public ?\Defontana\Sdk\Model\Order\Date $deliveryDate = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            type: $data['type'] ?? null,
            isExempt: $data['isExempt'] ?? null,
            isService: $data['isService'] ?? null,
            code: $data['code'] ?? null,
            unit: $data['unit'] ?? null,
            count: $data['count'] ?? null,
            price: $data['price'] ?? null,
            deliveryTime: isset($data['deliveryTime']) && is_array($data['deliveryTime']) ? DeliveryTimeOrder::fromArray($data['deliveryTime']) : null,
            discount: isset($data['discount']) && is_array($data['discount']) ? DiscountOrder::fromArray($data['discount']) : null,
            tax: isset($data['tax']) && is_array($data['tax']) ? TaxOrder::fromArray($data['tax']) : null,
            comment: $data['comment'] ?? null,
            productName: $data['productName'] ?? null,
            deliveryDate: isset($data['deliveryDate']) && is_array($data['deliveryDate']) ? Date::fromArray($data['deliveryDate']) : null,
        );
    }
}

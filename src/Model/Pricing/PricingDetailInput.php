<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Pricing;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var bool|null $isService
 * @var bool|null $isExempt
 * @var string|null $code
 * @var string|null $type
 * @var string|null $unit
 * @var float|null $count
 * @var float|null $price
 * @var string|null $comment
 * @var \Defontana\Sdk\Model\Pricing\DiscountInput|null $discount
 * @var \Defontana\Sdk\Model\Pricing\DateInput|null $deliveryDate
 * @var string|null $deliveryDateInput
 */
final class PricingDetailInput extends AbstractModel
{
    public function __construct(
        public ?bool $isService = null,
        public ?bool $isExempt = null,
        public ?string $code = null,
        public ?string $type = null,
        public ?string $unit = null,
        public ?float $count = null,
        public ?float $price = null,
        public ?string $comment = null,
        public ?\Defontana\Sdk\Model\Pricing\DiscountInput $discount = null,
        public ?\Defontana\Sdk\Model\Pricing\DateInput $deliveryDate = null,
        public ?string $deliveryDateInput = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            isService: $data['isService'] ?? null,
            isExempt: $data['isExempt'] ?? null,
            code: $data['code'] ?? null,
            type: $data['type'] ?? null,
            unit: $data['unit'] ?? null,
            count: $data['count'] ?? null,
            price: $data['price'] ?? null,
            comment: $data['comment'] ?? null,
            discount: isset($data['discount']) && is_array($data['discount']) ? DiscountInput::fromArray($data['discount']) : null,
            deliveryDate: isset($data['deliveryDate']) && is_array($data['deliveryDate']) ? DateInput::fromArray($data['deliveryDate']) : null,
            deliveryDateInput: $data['deliveryDateInput'] ?? null,
        );
    }
}

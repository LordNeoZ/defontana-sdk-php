<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $type
 * @var string|null $code
 * @var float|null $count
 * @var string|null $comment
 * @var float|null $price
 * @var bool|null $isExempt
 * @var \Defontana\Sdk\Model\Sale\AutomaticSimpleSale_Discounts|null $discount
 * @var \Defontana\Sdk\Model\Sale\AutomaticSimpleSale_ProductSaveInfo|null $productData
 */
final class AutomaticSimpleSale_DetailInput extends AbstractModel
{
    public function __construct(
        public ?string $type = null,
        public ?string $code = null,
        public ?float $count = null,
        public ?string $comment = null,
        public ?float $price = null,
        public ?bool $isExempt = null,
        public ?\Defontana\Sdk\Model\Sale\AutomaticSimpleSale_Discounts $discount = null,
        public ?\Defontana\Sdk\Model\Sale\AutomaticSimpleSale_ProductSaveInfo $productData = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            type: $data['type'] ?? null,
            code: $data['code'] ?? null,
            count: $data['count'] ?? null,
            comment: $data['comment'] ?? null,
            price: $data['price'] ?? null,
            isExempt: $data['isExempt'] ?? null,
            discount: isset($data['discount']) && is_array($data['discount']) ? AutomaticSimpleSale_Discounts::fromArray($data['discount']) : null,
            productData: isset($data['productData']) && is_array($data['productData']) ? AutomaticSimpleSale_ProductSaveInfo::fromArray($data['productData']) : null,
        );
    }
}

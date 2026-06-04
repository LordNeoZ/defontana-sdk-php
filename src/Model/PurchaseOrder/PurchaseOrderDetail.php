<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\PurchaseOrder;

use Defontana\Sdk\Model\AbstractModel;
use Defontana\Sdk\Model\Sale\AutomaticSimpleSale_ProductSaveInfo;


/**
 * @var bool|null $isService
 * @var string|null $productID
 * @var float|null $quantity
 * @var float|null $total
 * @var float|null $discount
 * @var int|null $discountType
 * @var float|null $price
 * @var string|null $comment
 * @var \Defontana\Sdk\Model\Sale\AutomaticSimpleSale_ProductSaveInfo|null $productData
 * @var list<\Defontana\Sdk\Model\PurchaseOrder\CustomFieldInput>|null $customFields
 */
final class PurchaseOrderDetail extends AbstractModel
{
    public function __construct(
        public ?bool $isService = null,
        public ?string $productID = null,
        public ?float $quantity = null,
        public ?float $total = null,
        public ?float $discount = null,
        public ?int $discountType = null,
        public ?float $price = null,
        public ?string $comment = null,
        public ?\Defontana\Sdk\Model\Sale\AutomaticSimpleSale_ProductSaveInfo $productData = null,
        public ?array $customFields = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            isService: $data['isService'] ?? null,
            productID: $data['productID'] ?? null,
            quantity: $data['quantity'] ?? null,
            total: $data['total'] ?? null,
            discount: $data['discount'] ?? null,
            discountType: $data['discountType'] ?? null,
            price: $data['price'] ?? null,
            comment: $data['comment'] ?? null,
            productData: isset($data['productData']) && is_array($data['productData']) ? \Defontana\Sdk\Model\Sale\AutomaticSimpleSale_ProductSaveInfo::fromArray($data['productData']) : null,
            customFields: isset($data['customFields']) && is_array($data['customFields']) ? array_map(static fn ($i) => is_array($i) ? CustomFieldInput::fromArray($i) : $i, $data['customFields']) : null,
        );
    }
}

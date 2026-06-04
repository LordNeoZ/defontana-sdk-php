<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\PurchaseOrder;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var bool|null $isService
 * @var string|null $productID
 * @var float|null $quantity
 * @var float|null $total
 * @var float|null $discount
 * @var int|null $discountType
 * @var float|null $price
 * @var string|null $comment
 */
final class UpdatePurchaseOrderDetail extends AbstractModel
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
    ) {
    }
}

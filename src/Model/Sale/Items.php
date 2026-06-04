<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $itemCode
 * @var string|null $itemName
 * @var int|null $itemQty
 * @var float|null $itemUnitPrice
 * @var float|null $itemTotalPrice
 */
final class Items extends AbstractModel
{
    public function __construct(
        public ?string $itemCode = null,
        public ?string $itemName = null,
        public ?int $itemQty = null,
        public ?float $itemUnitPrice = null,
        public ?float $itemTotalPrice = null,
    ) {
    }
}

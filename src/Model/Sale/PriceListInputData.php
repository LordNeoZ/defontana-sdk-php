<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var float|null $priceListId
 * @var string|null $productId
 * @var float|null $productPrice
 */
final class PriceListInputData extends AbstractModel
{
    public function __construct(
        public ?float $priceListId = null,
        public ?string $productId = null,
        public ?float $productPrice = null,
    ) {
    }
}

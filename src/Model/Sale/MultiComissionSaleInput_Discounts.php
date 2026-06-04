<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var int|null $type
 * @var float|null $value
 */
final class MultiComissionSaleInput_Discounts extends AbstractModel
{
    public function __construct(
        public ?int $type = null,
        public ?float $value = null,
    ) {
    }
}

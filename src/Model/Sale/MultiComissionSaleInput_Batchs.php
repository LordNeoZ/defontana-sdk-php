<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var float|null $amount
 * @var string|null $batchNumber
 */
final class MultiComissionSaleInput_Batchs extends AbstractModel
{
    public function __construct(
        public ?float $amount = null,
        public ?string $batchNumber = null,
    ) {
    }
}

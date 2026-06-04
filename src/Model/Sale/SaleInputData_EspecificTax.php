<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var float|null $value
 */
final class SaleInputData_EspecificTax extends AbstractModel
{
    public function __construct(
        public ?float $value = null,
    ) {
    }
}

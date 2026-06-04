<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var float|null $value
 * @var string|null $unit
 */
final class ExportSaleInputData_Unit extends AbstractModel
{
    public function __construct(
        public ?float $value = null,
        public ?string $unit = null,
    ) {
    }
}

<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $code
 * @var float|null $count
 * @var string|null $type
 */
final class SaleInputData_Pack extends AbstractModel
{
    public function __construct(
        public ?string $code = null,
        public ?float $count = null,
        public ?string $type = null,
    ) {
    }
}

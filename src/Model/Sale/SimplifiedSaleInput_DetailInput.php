<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $type
 * @var string|null $code
 * @var float|null $count
 * @var float|null $price
 */
final class SimplifiedSaleInput_DetailInput extends AbstractModel
{
    public function __construct(
        public ?string $type = null,
        public ?string $code = null,
        public ?float $count = null,
        public ?float $price = null,
    ) {
    }
}

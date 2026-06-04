<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Order;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var float|null $value
 * @var string|null $code
 */
final class TaxOrder extends AbstractModel
{
    public function __construct(
        public ?float $value = null,
        public ?string $code = null,
    ) {
    }
}

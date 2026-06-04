<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Order;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $code
 * @var float|null $value
 */
final class GeneralTaxesUpdateOrder extends AbstractModel
{
    public function __construct(
        public ?string $code = null,
        public ?float $value = null,
    ) {
    }
}

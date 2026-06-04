<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\PurchaseOrder;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $code
 * @var float|null $percentage
 * @var float|null $value
 */
final class TaxInput extends AbstractModel
{
    public function __construct(
        public ?string $code = null,
        public ?float $percentage = null,
        public ?float $value = null,
    ) {
    }
}

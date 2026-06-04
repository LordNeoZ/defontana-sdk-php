<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Order;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var float|null $value
 * @var int|null $type
 */
final class Discount extends AbstractModel
{
    public function __construct(
        public ?float $value = null,
        public ?int $type = null,
    ) {
    }
}

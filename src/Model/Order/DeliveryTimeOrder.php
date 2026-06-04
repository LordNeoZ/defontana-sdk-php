<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Order;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var int|null $hour
 * @var int|null $minute
 */
final class DeliveryTimeOrder extends AbstractModel
{
    public function __construct(
        public ?int $hour = null,
        public ?int $minute = null,
    ) {
    }
}

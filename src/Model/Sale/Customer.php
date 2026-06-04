<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $customerRUT
 * @var string|null $customerName
 * @var string|null $customerAddress1
 * @var string|null $customerAddress2
 * @var string|null $customerBussArea
 */
final class Customer extends AbstractModel
{
    public function __construct(
        public ?string $customerRUT = null,
        public ?string $customerName = null,
        public ?string $customerAddress1 = null,
        public ?string $customerAddress2 = null,
        public ?string $customerBussArea = null,
    ) {
    }
}

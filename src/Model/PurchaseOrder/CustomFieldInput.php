<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\PurchaseOrder;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $name
 * @var string|null $value
 */
final class CustomFieldInput extends AbstractModel
{
    public function __construct(
        public ?string $name = null,
        public ?string $value = null,
    ) {
    }
}

<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var int|null $id
 * @var string|null $value
 */
final class ProductConfig extends AbstractModel
{
    public function __construct(
        public ?int $id = null,
        public ?string $value = null,
    ) {
    }
}

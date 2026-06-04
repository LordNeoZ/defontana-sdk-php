<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $code
 * @var int|null $quantity
 */
final class PackItem extends AbstractModel
{
    public function __construct(
        public ?string $code = null,
        public ?int $quantity = null,
    ) {
    }
}

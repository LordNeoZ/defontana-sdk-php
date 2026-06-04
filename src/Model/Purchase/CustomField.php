<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Purchase;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var int|null $id
 * @var string|null $name
 * @var string|null $value
 */
final class CustomField extends AbstractModel
{
    public function __construct(
        public ?int $id = null,
        public ?string $name = null,
        public ?string $value = null,
    ) {
    }
}

<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Dispatch;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var int|null $type  Valores posibles: [0,1,2,3]
 * @var float|null $value
 * @var string|null $class_  (API key: class)
 * @var float|null $percentage
 * @var string|null $name
 * @var float|null $number
 * @var float|null $amount
 */
final class ModifierInput extends AbstractModel
{
    public function __construct(
        public ?int $type = null,
        public ?float $value = null,
        public ?string $class_ = null,
        public ?float $percentage = null,
        public ?string $name = null,
        public ?float $number = null,
        public ?float $amount = null,
    ) {
    }
}

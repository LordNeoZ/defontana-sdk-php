<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var float|null $amount
 * @var string|null $modifierClass
 * @var string|null $name
 * @var float|null $percentage
 * @var float|null $value
 */
final class MultiComissionSaleInput_Modifiers extends AbstractModel
{
    public function __construct(
        public ?float $amount = null,
        public ?string $modifierClass = null,
        public ?string $name = null,
        public ?float $percentage = null,
        public ?float $value = null,
    ) {
    }
}

<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var int|null $day
 * @var int|null $month
 * @var int|null $year
 */
final class MultiComissionSaleInput_DateInput extends AbstractModel
{
    public function __construct(
        public ?int $day = null,
        public ?int $month = null,
        public ?int $year = null,
    ) {
    }
}

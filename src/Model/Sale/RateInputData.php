<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $coinID
 * @var string|null $date
 * @var float|null $rate
 */
final class RateInputData extends AbstractModel
{
    public function __construct(
        public ?string $coinID = null,
        public ?string $date = null,
        public ?float $rate = null,
    ) {
    }
}

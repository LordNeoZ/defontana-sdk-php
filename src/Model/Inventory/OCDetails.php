<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Inventory;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var float|null $number
 * @var string|null $serie
 * @var float|null $line
 */
final class OCDetails extends AbstractModel
{
    public function __construct(
        public ?float $number = null,
        public ?string $serie = null,
        public ?float $line = null,
    ) {
    }
}

<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Inventory;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $batchNumber
 * @var float|null $amount
 * @var string|null $expirationDate
 */
final class Batch extends AbstractModel
{
    public function __construct(
        public ?string $batchNumber = null,
        public ?float $amount = null,
        public ?string $expirationDate = null,
    ) {
    }
}

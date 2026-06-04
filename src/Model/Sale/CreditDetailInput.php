<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var float|null $line
 * @var string|null $comment
 */
final class CreditDetailInput extends AbstractModel
{
    public function __construct(
        public ?float $line = null,
        public ?string $comment = null,
    ) {
    }
}

<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Purchase;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $providerID
 * @var string|null $electronicCode
 * @var int|null $number
 * @var string|null $type
 * @var string|null $recinto
 */
final class Ley19983DocumentInput extends AbstractModel
{
    public function __construct(
        public ?string $providerID = null,
        public ?string $electronicCode = null,
        public ?int $number = null,
        public ?string $type = null,
        public ?string $recinto = null,
    ) {
    }
}

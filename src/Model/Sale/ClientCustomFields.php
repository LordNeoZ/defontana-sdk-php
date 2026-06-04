<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var float|null $numClase
 * @var string|null $descC
 */
final class ClientCustomFields extends AbstractModel
{
    public function __construct(
        public ?float $numClase = null,
        public ?string $descC = null,
    ) {
    }
}

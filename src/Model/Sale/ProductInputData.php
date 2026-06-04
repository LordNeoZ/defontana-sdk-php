<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $code
 * @var string|null $name
 * @var string|null $unit
 * @var float|null $price
 * @var string|null $description
 * @var int|null $categoryID
 * @var bool|null $isService
 * @var bool|null $usaLotes
 */
final class ProductInputData extends AbstractModel
{
    public function __construct(
        public ?string $code = null,
        public ?string $name = null,
        public ?string $unit = null,
        public ?float $price = null,
        public ?string $description = null,
        public ?int $categoryID = null,
        public ?bool $isService = null,
        public ?bool $usaLotes = null,
    ) {
    }
}

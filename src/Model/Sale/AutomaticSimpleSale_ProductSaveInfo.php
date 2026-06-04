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
 * @var bool|null $isService
 */
final class AutomaticSimpleSale_ProductSaveInfo extends AbstractModel
{
    public function __construct(
        public ?string $code = null,
        public ?string $name = null,
        public ?string $unit = null,
        public ?float $price = null,
        public ?string $description = null,
        public ?bool $isService = null,
    ) {
    }
}

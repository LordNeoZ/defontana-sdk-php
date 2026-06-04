<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var int|null $code
 * @var string|null $description
 * @var int|null $parentcode
 * @var bool|null $isService
 */
final class CategoryInputData extends AbstractModel
{
    public function __construct(
        public ?int $code = null,
        public ?string $description = null,
        public ?int $parentcode = null,
        public ?bool $isService = null,
    ) {
    }
}

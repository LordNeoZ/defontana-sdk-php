<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $code
 * @var bool|null $isService
 */
final class DeleteProductInputData extends AbstractModel
{
    public function __construct(
        public ?string $code = null,
        public ?bool $isService = null,
    ) {
    }
}

<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $code
 * @var string|null $name
 * @var string|null $description
 * @var string|null $type
 */
final class DocumentProductSaveInfo extends AbstractModel
{
    public function __construct(
        public ?string $code = null,
        public ?string $name = null,
        public ?string $description = null,
        public ?string $type = null,
    ) {
    }
}

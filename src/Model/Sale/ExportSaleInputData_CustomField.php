<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $name
 * @var string|null $value
 */
final class ExportSaleInputData_CustomField extends AbstractModel
{
    public function __construct(
        public ?string $name = null,
        public ?string $value = null,
    ) {
    }
}

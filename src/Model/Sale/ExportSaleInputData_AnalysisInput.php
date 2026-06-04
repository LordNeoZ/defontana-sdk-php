<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $accountNumber
 * @var string|null $businessCenter
 * @var string|null $classifier01
 * @var string|null $classifier02
 * @var string|null $file
 */
final class ExportSaleInputData_AnalysisInput extends AbstractModel
{
    public function __construct(
        public ?string $accountNumber = null,
        public ?string $businessCenter = null,
        public ?string $classifier01 = null,
        public ?string $classifier02 = null,
        public ?string $file = null,
    ) {
    }
}

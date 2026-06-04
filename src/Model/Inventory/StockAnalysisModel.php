<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Inventory;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $againstEBusinessCenter
 * @var string|null $againstEFile
 * @var string|null $againstEFileFieldName
 * @var string|null $businessCenter
 * @var string|null $clasifier1
 * @var string|null $clasifier2
 * @var string|null $file
 * @var string|null $fileFieldName
 */
final class StockAnalysisModel extends AbstractModel
{
    public function __construct(
        public ?string $againstEBusinessCenter = null,
        public ?string $againstEFile = null,
        public ?string $againstEFileFieldName = null,
        public ?string $businessCenter = null,
        public ?string $clasifier1 = null,
        public ?string $clasifier2 = null,
        public ?string $file = null,
        public ?string $fileFieldName = null,
    ) {
    }
}

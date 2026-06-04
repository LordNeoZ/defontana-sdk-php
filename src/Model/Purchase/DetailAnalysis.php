<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Purchase;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $fileId
 * @var string|null $classifier01
 * @var string|null $classifier02
 * @var string|null $businessCenterId
 */
final class DetailAnalysis extends AbstractModel
{
    public function __construct(
        public ?string $fileId = null,
        public ?string $classifier01 = null,
        public ?string $classifier02 = null,
        public ?string $businessCenterId = null,
    ) {
    }
}

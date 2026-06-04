<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $tenderCode
 * @var string|null $tenderName
 * @var int|null $tenderAmount
 */
final class Tenders extends AbstractModel
{
    public function __construct(
        public ?string $tenderCode = null,
        public ?string $tenderName = null,
        public ?int $tenderAmount = null,
    ) {
    }
}

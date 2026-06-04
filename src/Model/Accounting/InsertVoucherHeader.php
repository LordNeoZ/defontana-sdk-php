<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Accounting;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var int|null $fiscalYear
 * @var int|null $number
 * @var string|null $voucherType
 * @var string|null $date
 * @var string|null $comment
 */
final class InsertVoucherHeader extends AbstractModel
{
    public function __construct(
        public ?int $fiscalYear = null,
        public ?int $number = null,
        public ?string $voucherType = null,
        public ?string $date = null,
        public ?string $comment = null,
    ) {
    }
}

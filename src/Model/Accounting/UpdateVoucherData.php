<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Accounting;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var \Defontana\Sdk\Model\Accounting\UpdateVoucherHeader|null $header
 * @var list<\Defontana\Sdk\Model\Accounting\UpdateVoucherDetail>|null $detail
 */
final class UpdateVoucherData extends AbstractModel
{
    public function __construct(
        public ?\Defontana\Sdk\Model\Accounting\UpdateVoucherHeader $header = null,
        public ?array $detail = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            header: isset($data['header']) && is_array($data['header']) ? UpdateVoucherHeader::fromArray($data['header']) : null,
            detail: isset($data['detail']) && is_array($data['detail']) ? array_map(static fn ($i) => is_array($i) ? UpdateVoucherDetail::fromArray($i) : $i, $data['detail']) : null,
        );
    }
}

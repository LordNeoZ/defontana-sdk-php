<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Accounting;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var \Defontana\Sdk\Model\Accounting\InsertVoucherHeader|null $header
 * @var \Defontana\Sdk\Model\Accounting\InvDocInfo|null $invDocInfo
 * @var list<\Defontana\Sdk\Model\Accounting\InsertVoucherDetail>|null $detail
 * @var bool|null $automaticFoliation
 */
final class InsertVoucherDataLinkedInv extends AbstractModel
{
    public function __construct(
        public ?\Defontana\Sdk\Model\Accounting\InsertVoucherHeader $header = null,
        public ?\Defontana\Sdk\Model\Accounting\InvDocInfo $invDocInfo = null,
        public ?array $detail = null,
        public ?bool $automaticFoliation = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            header: isset($data['header']) && is_array($data['header']) ? InsertVoucherHeader::fromArray($data['header']) : null,
            invDocInfo: isset($data['invDocInfo']) && is_array($data['invDocInfo']) ? InvDocInfo::fromArray($data['invDocInfo']) : null,
            detail: isset($data['detail']) && is_array($data['detail']) ? array_map(static fn ($i) => is_array($i) ? InsertVoucherDetail::fromArray($i) : $i, $data['detail']) : null,
            automaticFoliation: $data['automaticFoliation'] ?? null,
        );
    }
}

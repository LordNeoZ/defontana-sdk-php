<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\PurchaseOrder;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $providerId
 * @var int|null $purchaseOrderNumber
 * @var string|null $series
 * @var string|null $comment
 * @var string|null $storageCode
 * @var string|null $receptionDate
 * @var list<\Defontana\Sdk\Model\PurchaseOrder\LegacyReceptionDocumentDetail>|null $detail
 */
final class InsertLegayReceptionDocumentInput extends AbstractModel
{
    public function __construct(
        public ?string $providerId = null,
        public ?int $purchaseOrderNumber = null,
        public ?string $series = null,
        public ?string $comment = null,
        public ?string $storageCode = null,
        public ?string $receptionDate = null,
        public ?array $detail = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            providerId: $data['providerId'] ?? null,
            purchaseOrderNumber: $data['purchaseOrderNumber'] ?? null,
            series: $data['series'] ?? null,
            comment: $data['comment'] ?? null,
            storageCode: $data['storageCode'] ?? null,
            receptionDate: $data['receptionDate'] ?? null,
            detail: isset($data['detail']) && is_array($data['detail']) ? array_map(static fn ($i) => is_array($i) ? LegacyReceptionDocumentDetail::fromArray($i) : $i, $data['detail']) : null,
        );
    }
}

<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\PurchaseOrder;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $providerId
 * @var int|null $purchaseOrderNumber
 * @var string|null $series
 * @var string|null $storageCode
 * @var list<\Defontana\Sdk\Model\PurchaseOrder\ReceptionDocumentDetail>|null $detail
 */
final class InsertReceptionDocumentInput extends AbstractModel
{
    public function __construct(
        public ?string $providerId = null,
        public ?int $purchaseOrderNumber = null,
        public ?string $series = null,
        public ?string $storageCode = null,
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
            storageCode: $data['storageCode'] ?? null,
            detail: isset($data['detail']) && is_array($data['detail']) ? array_map(static fn ($i) => is_array($i) ? ReceptionDocumentDetail::fromArray($i) : $i, $data['detail']) : null,
        );
    }
}

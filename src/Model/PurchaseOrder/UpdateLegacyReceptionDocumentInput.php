<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\PurchaseOrder;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $providerId
 * @var string|null $series
 * @var string|null $storageCode
 * @var int|null $number
 * @var string|null $comment
 * @var string|null $receptionDate
 * @var list<\Defontana\Sdk\Model\PurchaseOrder\LegacyReceptionDocumentDetail>|null $detail
 */
final class UpdateLegacyReceptionDocumentInput extends AbstractModel
{
    public function __construct(
        public ?string $providerId = null,
        public ?string $series = null,
        public ?string $storageCode = null,
        public ?int $number = null,
        public ?string $comment = null,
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
            series: $data['series'] ?? null,
            storageCode: $data['storageCode'] ?? null,
            number: $data['number'] ?? null,
            comment: $data['comment'] ?? null,
            receptionDate: $data['receptionDate'] ?? null,
            detail: isset($data['detail']) && is_array($data['detail']) ? array_map(static fn ($i) => is_array($i) ? LegacyReceptionDocumentDetail::fromArray($i) : $i, $data['detail']) : null,
        );
    }
}

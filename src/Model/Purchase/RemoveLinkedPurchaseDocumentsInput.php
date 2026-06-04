<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Purchase;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $providerId
 * @var int|null $purchaseOrdernumber
 * @var list<\Defontana\Sdk\Model\Purchase\PurchaseDocumentsDetails>|null $purchaseDocuments
 */
final class RemoveLinkedPurchaseDocumentsInput extends AbstractModel
{
    public function __construct(
        public ?string $providerId = null,
        public ?int $purchaseOrdernumber = null,
        public ?array $purchaseDocuments = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            providerId: $data['providerId'] ?? null,
            purchaseOrdernumber: $data['purchaseOrdernumber'] ?? null,
            purchaseDocuments: isset($data['purchaseDocuments']) && is_array($data['purchaseDocuments']) ? array_map(static fn ($i) => is_array($i) ? PurchaseDocumentsDetails::fromArray($i) : $i, $data['purchaseDocuments']) : null,
        );
    }
}

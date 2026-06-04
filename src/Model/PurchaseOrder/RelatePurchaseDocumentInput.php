<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\PurchaseOrder;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $providerId
 * @var float|null $ocNumber
 * @var string|null $ocSerie
 * @var list<\Defontana\Sdk\Model\PurchaseOrder\RelateDocument>|null $relateDocuments
 */
final class RelatePurchaseDocumentInput extends AbstractModel
{
    public function __construct(
        public ?string $providerId = null,
        public ?float $ocNumber = null,
        public ?string $ocSerie = null,
        public ?array $relateDocuments = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            providerId: $data['providerId'] ?? null,
            ocNumber: $data['ocNumber'] ?? null,
            ocSerie: $data['ocSerie'] ?? null,
            relateDocuments: isset($data['relateDocuments']) && is_array($data['relateDocuments']) ? array_map(static fn ($i) => is_array($i) ? RelateDocument::fromArray($i) : $i, $data['relateDocuments']) : null,
        );
    }
}

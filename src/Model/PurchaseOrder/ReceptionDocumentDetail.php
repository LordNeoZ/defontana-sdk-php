<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\PurchaseOrder;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var int|null $line
 * @var string|null $productId
 * @var int|null $quantity
 * @var float|null $total
 * @var bool|null $isService
 * @var list<\Defontana\Sdk\Model\PurchaseOrder\ReceptionDetailLote>|null $receptionDetailLote
 */
final class ReceptionDocumentDetail extends AbstractModel
{
    public function __construct(
        public ?int $line = null,
        public ?string $productId = null,
        public ?int $quantity = null,
        public ?float $total = null,
        public ?bool $isService = null,
        public ?array $receptionDetailLote = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            line: $data['line'] ?? null,
            productId: $data['productId'] ?? null,
            quantity: $data['quantity'] ?? null,
            total: $data['total'] ?? null,
            isService: $data['isService'] ?? null,
            receptionDetailLote: isset($data['receptionDetailLote']) && is_array($data['receptionDetailLote']) ? array_map(static fn ($i) => is_array($i) ? ReceptionDetailLote::fromArray($i) : $i, $data['receptionDetailLote']) : null,
        );
    }
}

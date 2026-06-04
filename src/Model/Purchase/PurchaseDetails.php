<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Purchase;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $accountId
 * @var float|null $expenseAmount
 * @var bool|null $isService
 * @var string|null $comment
 * @var string|null $itemId
 * @var float|null $quantity
 * @var \Defontana\Sdk\Model\Purchase\DetailAnalysis|null $detailAnalysis
 */
final class PurchaseDetails extends AbstractModel
{
    public function __construct(
        public ?string $accountId = null,
        public ?float $expenseAmount = null,
        public ?bool $isService = null,
        public ?string $comment = null,
        public ?string $itemId = null,
        public ?float $quantity = null,
        public ?\Defontana\Sdk\Model\Purchase\DetailAnalysis $detailAnalysis = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            accountId: $data['accountId'] ?? null,
            expenseAmount: $data['expenseAmount'] ?? null,
            isService: $data['isService'] ?? null,
            comment: $data['comment'] ?? null,
            itemId: $data['itemId'] ?? null,
            quantity: $data['quantity'] ?? null,
            detailAnalysis: isset($data['detailAnalysis']) && is_array($data['detailAnalysis']) ? DetailAnalysis::fromArray($data['detailAnalysis']) : null,
        );
    }
}

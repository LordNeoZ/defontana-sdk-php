<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Dispatch;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var list<\Defontana\Sdk\Model\Dispatch\Batch>|null $lotes
 * @var list<string>|null $serials
 * @var string|null $serialStart
 * @var string|null $serialSufix
 * @var string|null $serialPrefix
 * @var string|null $destinationLocalization
 */
final class SaleDetailStockInput extends AbstractModel
{
    public function __construct(
        public ?array $lotes = null,
        public ?array $serials = null,
        public ?string $serialStart = null,
        public ?string $serialSufix = null,
        public ?string $serialPrefix = null,
        public ?string $destinationLocalization = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            lotes: isset($data['lotes']) && is_array($data['lotes']) ? array_map(static fn ($i) => is_array($i) ? Batch::fromArray($i) : $i, $data['lotes']) : null,
            serials: $data['serials'] ?? null,
            serialStart: $data['serialStart'] ?? null,
            serialSufix: $data['serialSufix'] ?? null,
            serialPrefix: $data['serialPrefix'] ?? null,
            destinationLocalization: $data['destinationLocalization'] ?? null,
        );
    }
}

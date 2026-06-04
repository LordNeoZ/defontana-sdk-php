<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $code
 * @var string|null $name
 * @var string|null $unit
 * @var float|null $price
 * @var string|null $description
 * @var list<\Defontana\Sdk\Model\Sale\PackItem>|null $articlePackItems
 */
final class ProductPackInputData extends AbstractModel
{
    public function __construct(
        public ?string $code = null,
        public ?string $name = null,
        public ?string $unit = null,
        public ?float $price = null,
        public ?string $description = null,
        public ?array $articlePackItems = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            code: $data['code'] ?? null,
            name: $data['name'] ?? null,
            unit: $data['unit'] ?? null,
            price: $data['price'] ?? null,
            description: $data['description'] ?? null,
            articlePackItems: isset($data['articlePackItems']) && is_array($data['articlePackItems']) ? array_map(static fn ($i) => is_array($i) ? PackItem::fromArray($i) : $i, $data['articlePackItems']) : null,
        );
    }
}

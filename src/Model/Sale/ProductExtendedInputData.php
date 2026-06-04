<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $code
 * @var string|null $externalCode
 * @var string|null $internalCode
 * @var string|null $name
 * @var string|null $unit
 * @var float|null $price
 * @var string|null $description
 * @var int|null $categoryID
 * @var bool|null $isService
 * @var list<\Defontana\Sdk\Model\Sale\ProductConfig>|null $configs
 */
final class ProductExtendedInputData extends AbstractModel
{
    public function __construct(
        public ?string $code = null,
        public ?string $externalCode = null,
        public ?string $internalCode = null,
        public ?string $name = null,
        public ?string $unit = null,
        public ?float $price = null,
        public ?string $description = null,
        public ?int $categoryID = null,
        public ?bool $isService = null,
        public ?array $configs = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            code: $data['code'] ?? null,
            externalCode: $data['externalCode'] ?? null,
            internalCode: $data['internalCode'] ?? null,
            name: $data['name'] ?? null,
            unit: $data['unit'] ?? null,
            price: $data['price'] ?? null,
            description: $data['description'] ?? null,
            categoryID: $data['categoryID'] ?? null,
            isService: $data['isService'] ?? null,
            configs: isset($data['configs']) && is_array($data['configs']) ? array_map(static fn ($i) => is_array($i) ? ProductConfig::fromArray($i) : $i, $data['configs']) : null,
        );
    }
}

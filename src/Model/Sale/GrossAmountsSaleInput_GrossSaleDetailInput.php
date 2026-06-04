<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $type
 * @var string|null $code
 * @var float|null $count
 * @var string|null $productName
 * @var string|null $productNameBarCode
 * @var float|null $price
 * @var string|null $unit
 * @var \Defontana\Sdk\Model\Sale\AnalysisInput|null $analysis
 */
final class GrossAmountsSaleInput_GrossSaleDetailInput extends AbstractModel
{
    public function __construct(
        public ?string $type = null,
        public ?string $code = null,
        public ?float $count = null,
        public ?string $productName = null,
        public ?string $productNameBarCode = null,
        public ?float $price = null,
        public ?string $unit = null,
        public ?\Defontana\Sdk\Model\Sale\AnalysisInput $analysis = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            type: $data['type'] ?? null,
            code: $data['code'] ?? null,
            count: $data['count'] ?? null,
            productName: $data['productName'] ?? null,
            productNameBarCode: $data['productNameBarCode'] ?? null,
            price: $data['price'] ?? null,
            unit: $data['unit'] ?? null,
            analysis: isset($data['analysis']) && is_array($data['analysis']) ? AnalysisInput::fromArray($data['analysis']) : null,
        );
    }
}

<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $type
 * @var bool|null $isExempt
 * @var string|null $code
 * @var float|null $count
 * @var string|null $productName
 * @var string|null $productNameBarCode
 * @var string|null $comment
 * @var float|null $price
 * @var \Defontana\Sdk\Model\Sale\SaleInputData_Discounts|null $discount
 * @var string|null $unit
 * @var \Defontana\Sdk\Model\Sale\AnalysisInput|null $analysis
 * @var bool|null $useBatch
 * @var list<\Defontana\Sdk\Model\Sale\SaleInputData_Batchs>|null $batchInfo
 * @var list<\Defontana\Sdk\Model\Sale\SaleInputData_Pack>|null $pack
 */
final class PosDetailInput extends AbstractModel
{
    public function __construct(
        public ?string $type = null,
        public ?bool $isExempt = null,
        public ?string $code = null,
        public ?float $count = null,
        public ?string $productName = null,
        public ?string $productNameBarCode = null,
        public ?string $comment = null,
        public ?float $price = null,
        public ?\Defontana\Sdk\Model\Sale\SaleInputData_Discounts $discount = null,
        public ?string $unit = null,
        public ?\Defontana\Sdk\Model\Sale\AnalysisInput $analysis = null,
        public ?bool $useBatch = null,
        public ?array $batchInfo = null,
        public ?array $pack = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            type: $data['type'] ?? null,
            isExempt: $data['isExempt'] ?? null,
            code: $data['code'] ?? null,
            count: $data['count'] ?? null,
            productName: $data['productName'] ?? null,
            productNameBarCode: $data['productNameBarCode'] ?? null,
            comment: $data['comment'] ?? null,
            price: $data['price'] ?? null,
            discount: isset($data['discount']) && is_array($data['discount']) ? SaleInputData_Discounts::fromArray($data['discount']) : null,
            unit: $data['unit'] ?? null,
            analysis: isset($data['analysis']) && is_array($data['analysis']) ? AnalysisInput::fromArray($data['analysis']) : null,
            useBatch: $data['useBatch'] ?? null,
            batchInfo: isset($data['batchInfo']) && is_array($data['batchInfo']) ? array_map(static fn ($i) => is_array($i) ? SaleInputData_Batchs::fromArray($i) : $i, $data['batchInfo']) : null,
            pack: isset($data['pack']) && is_array($data['pack']) ? array_map(static fn ($i) => is_array($i) ? SaleInputData_Pack::fromArray($i) : $i, $data['pack']) : null,
        );
    }
}

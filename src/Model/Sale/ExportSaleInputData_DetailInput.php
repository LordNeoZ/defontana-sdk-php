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
 * @var string|null $comment
 * @var float|null $price
 * @var \Defontana\Sdk\Model\Sale\ExportSaleInputData_Discounts|null $discount
 * @var string|null $unit
 * @var \Defontana\Sdk\Model\Sale\ExportSaleInputData_AnalysisInput|null $analysis
 */
final class ExportSaleInputData_DetailInput extends AbstractModel
{
    public function __construct(
        public ?string $type = null,
        public ?string $code = null,
        public ?float $count = null,
        public ?string $productName = null,
        public ?string $productNameBarCode = null,
        public ?string $comment = null,
        public ?float $price = null,
        public ?\Defontana\Sdk\Model\Sale\ExportSaleInputData_Discounts $discount = null,
        public ?string $unit = null,
        public ?\Defontana\Sdk\Model\Sale\ExportSaleInputData_AnalysisInput $analysis = null,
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
            comment: $data['comment'] ?? null,
            price: $data['price'] ?? null,
            discount: isset($data['discount']) && is_array($data['discount']) ? ExportSaleInputData_Discounts::fromArray($data['discount']) : null,
            unit: $data['unit'] ?? null,
            analysis: isset($data['analysis']) && is_array($data['analysis']) ? ExportSaleInputData_AnalysisInput::fromArray($data['analysis']) : null,
        );
    }
}

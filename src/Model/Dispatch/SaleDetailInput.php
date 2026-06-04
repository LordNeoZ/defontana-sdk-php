<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Dispatch;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $type
 * @var bool|null $isExempt
 * @var string|null $code
 * @var float|null $count
 * @var float|null $price
 * @var string|null $comment
 * @var string|null $attachedLine
 * @var string|null $attachedFolio
 * @var \Defontana\Sdk\Model\Dispatch\EspecificTaxInput|null $tax
 * @var \Defontana\Sdk\Model\Dispatch\DiscountInput|null $discount
 * @var string|null $companyId
 * @var string|null $priceListId
 * @var \Defontana\Sdk\Model\Dispatch\SaleDetailStockInput|null $stockData
 * @var \Defontana\Sdk\Model\Dispatch\NovaAnalysisInput|null $analysis
 * @var \Defontana\Sdk\Model\Dispatch\NovaAnalysisInput|null $analysisInv
 */
final class SaleDetailInput extends AbstractModel
{
    public function __construct(
        public ?string $type = null,
        public ?bool $isExempt = null,
        public ?string $code = null,
        public ?float $count = null,
        public ?float $price = null,
        public ?string $comment = null,
        public ?string $attachedLine = null,
        public ?string $attachedFolio = null,
        public ?\Defontana\Sdk\Model\Dispatch\EspecificTaxInput $tax = null,
        public ?\Defontana\Sdk\Model\Dispatch\DiscountInput $discount = null,
        public ?string $companyId = null,
        public ?string $priceListId = null,
        public ?\Defontana\Sdk\Model\Dispatch\SaleDetailStockInput $stockData = null,
        public ?\Defontana\Sdk\Model\Dispatch\NovaAnalysisInput $analysis = null,
        public ?\Defontana\Sdk\Model\Dispatch\NovaAnalysisInput $analysisInv = null,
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
            price: $data['price'] ?? null,
            comment: $data['comment'] ?? null,
            attachedLine: $data['attachedLine'] ?? null,
            attachedFolio: $data['attachedFolio'] ?? null,
            tax: isset($data['tax']) && is_array($data['tax']) ? EspecificTaxInput::fromArray($data['tax']) : null,
            discount: isset($data['discount']) && is_array($data['discount']) ? DiscountInput::fromArray($data['discount']) : null,
            companyId: $data['companyId'] ?? null,
            priceListId: $data['priceListId'] ?? null,
            stockData: isset($data['stockData']) && is_array($data['stockData']) ? SaleDetailStockInput::fromArray($data['stockData']) : null,
            analysis: isset($data['analysis']) && is_array($data['analysis']) ? NovaAnalysisInput::fromArray($data['analysis']) : null,
            analysisInv: isset($data['analysisInv']) && is_array($data['analysisInv']) ? NovaAnalysisInput::fromArray($data['analysisInv']) : null,
        );
    }
}

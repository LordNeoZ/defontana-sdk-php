<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $type
 * @var bool|null $isExempt
 * @var string|null $code
 * @var float|null $count
 * @var string|null $comment
 * @var string|null $productName
 * @var string|null $productNameBarCode
 * @var float|null $price
 * @var \Defontana\Sdk\Model\Sale\DiscountDebittNote|null $discount
 * @var string|null $unit
 * @var \Defontana\Sdk\Model\Sale\AnalysisInput|null $analysis
 */
final class DebitNoteDetailInput extends AbstractModel
{
    public function __construct(
        public ?string $type = null,
        public ?bool $isExempt = null,
        public ?string $code = null,
        public ?float $count = null,
        public ?string $comment = null,
        public ?string $productName = null,
        public ?string $productNameBarCode = null,
        public ?float $price = null,
        public ?\Defontana\Sdk\Model\Sale\DiscountDebittNote $discount = null,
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
            isExempt: $data['isExempt'] ?? null,
            code: $data['code'] ?? null,
            count: $data['count'] ?? null,
            comment: $data['comment'] ?? null,
            productName: $data['productName'] ?? null,
            productNameBarCode: $data['productNameBarCode'] ?? null,
            price: $data['price'] ?? null,
            discount: isset($data['discount']) && is_array($data['discount']) ? DiscountDebittNote::fromArray($data['discount']) : null,
            unit: $data['unit'] ?? null,
            analysis: isset($data['analysis']) && is_array($data['analysis']) ? AnalysisInput::fromArray($data['analysis']) : null,
        );
    }
}

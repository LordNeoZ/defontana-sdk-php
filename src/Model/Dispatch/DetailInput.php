<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Dispatch;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $type
 * @var bool|null $isExempt
 * @var string|null $code
 * @var float|null $count
 * @var string|null $productName
 * @var string|null $productNameBarCode
 * @var float|null $price
 * @var string|null $comment
 * @var \Defontana\Sdk\Model\Dispatch\Discounts|null $discount
 * @var string|null $unit
 * @var \Defontana\Sdk\Model\Dispatch\AnalysisInput|null $analysis
 * @var bool|null $useBatch
 * @var list<\Defontana\Sdk\Model\Dispatch\Batchs>|null $batchInfo
 * @var bool|null $useSeries
 * @var list<string>|null $serials
 * @var string|null $serialStart
 * @var string|null $serialSufix
 * @var string|null $serialPrefix
 */
final class DetailInput extends AbstractModel
{
    public function __construct(
        public ?string $type = null,
        public ?bool $isExempt = null,
        public ?string $code = null,
        public ?float $count = null,
        public ?string $productName = null,
        public ?string $productNameBarCode = null,
        public ?float $price = null,
        public ?string $comment = null,
        public ?\Defontana\Sdk\Model\Dispatch\Discounts $discount = null,
        public ?string $unit = null,
        public ?\Defontana\Sdk\Model\Dispatch\AnalysisInput $analysis = null,
        public ?bool $useBatch = null,
        public ?array $batchInfo = null,
        public ?bool $useSeries = null,
        public ?array $serials = null,
        public ?string $serialStart = null,
        public ?string $serialSufix = null,
        public ?string $serialPrefix = null,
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
            price: $data['price'] ?? null,
            comment: $data['comment'] ?? null,
            discount: isset($data['discount']) && is_array($data['discount']) ? Discounts::fromArray($data['discount']) : null,
            unit: $data['unit'] ?? null,
            analysis: isset($data['analysis']) && is_array($data['analysis']) ? AnalysisInput::fromArray($data['analysis']) : null,
            useBatch: $data['useBatch'] ?? null,
            batchInfo: isset($data['batchInfo']) && is_array($data['batchInfo']) ? array_map(static fn ($i) => is_array($i) ? Batchs::fromArray($i) : $i, $data['batchInfo']) : null,
            useSeries: $data['useSeries'] ?? null,
            serials: $data['serials'] ?? null,
            serialStart: $data['serialStart'] ?? null,
            serialSufix: $data['serialSufix'] ?? null,
            serialPrefix: $data['serialPrefix'] ?? null,
        );
    }
}

<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Order;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var float|null $line
 * @var bool|null $isExempt
 * @var \Defontana\Sdk\Model\Order\LineDiscount|null $discount
 * @var \Defontana\Sdk\Model\Order\GeneralAnalysis|null $detailAnalysis
 */
final class OrderDetailAnalysis extends AbstractModel
{
    public function __construct(
        public ?float $line = null,
        public ?bool $isExempt = null,
        public ?\Defontana\Sdk\Model\Order\LineDiscount $discount = null,
        public ?\Defontana\Sdk\Model\Order\GeneralAnalysis $detailAnalysis = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            line: $data['line'] ?? null,
            isExempt: $data['isExempt'] ?? null,
            discount: isset($data['discount']) && is_array($data['discount']) ? LineDiscount::fromArray($data['discount']) : null,
            detailAnalysis: isset($data['detailAnalysis']) && is_array($data['detailAnalysis']) ? GeneralAnalysis::fromArray($data['detailAnalysis']) : null,
        );
    }
}

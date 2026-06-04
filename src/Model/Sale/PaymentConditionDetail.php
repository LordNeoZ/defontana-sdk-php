<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $code
 * @var float|null $amount
 * @var int|null $paymentType
 * @var list<\Defontana\Sdk\Model\Sale\FeeDetail>|null $feeAmounts
 * @var \Defontana\Sdk\Model\Sale\PayAnalysisInput|null $paymentAnalysis
 */
final class PaymentConditionDetail extends AbstractModel
{
    public function __construct(
        public ?string $code = null,
        public ?float $amount = null,
        public ?int $paymentType = null,
        public ?array $feeAmounts = null,
        public ?\Defontana\Sdk\Model\Sale\PayAnalysisInput $paymentAnalysis = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            code: $data['code'] ?? null,
            amount: $data['amount'] ?? null,
            paymentType: $data['paymentType'] ?? null,
            feeAmounts: isset($data['feeAmounts']) && is_array($data['feeAmounts']) ? array_map(static fn ($i) => is_array($i) ? FeeDetail::fromArray($i) : $i, $data['feeAmounts']) : null,
            paymentAnalysis: isset($data['paymentAnalysis']) && is_array($data['paymentAnalysis']) ? PayAnalysisInput::fromArray($data['paymentAnalysis']) : null,
        );
    }
}

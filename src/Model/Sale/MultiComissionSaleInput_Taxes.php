<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $code
 * @var float|null $value
 * @var \Defontana\Sdk\Model\Sale\MultiComissionSaleInput_AnalysisInput|null $taxeAnalysis
 */
final class MultiComissionSaleInput_Taxes extends AbstractModel
{
    public function __construct(
        public ?string $code = null,
        public ?float $value = null,
        public ?\Defontana\Sdk\Model\Sale\MultiComissionSaleInput_AnalysisInput $taxeAnalysis = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            code: $data['code'] ?? null,
            value: $data['value'] ?? null,
            taxeAnalysis: isset($data['taxeAnalysis']) && is_array($data['taxeAnalysis']) ? MultiComissionSaleInput_AnalysisInput::fromArray($data['taxeAnalysis']) : null,
        );
    }
}

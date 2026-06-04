<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Purchase;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $code
 * @var float|null $value
 * @var float|null $percentaje
 * @var bool|null $isIncrease
 * @var \Defontana\Sdk\Model\Purchase\TaxesAnalysis|null $taxesAnalysis
 */
final class GeneralTaxes extends AbstractModel
{
    public function __construct(
        public ?string $code = null,
        public ?float $value = null,
        public ?float $percentaje = null,
        public ?bool $isIncrease = null,
        public ?\Defontana\Sdk\Model\Purchase\TaxesAnalysis $taxesAnalysis = null,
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
            percentaje: $data['percentaje'] ?? null,
            isIncrease: $data['isIncrease'] ?? null,
            taxesAnalysis: isset($data['taxesAnalysis']) && is_array($data['taxesAnalysis']) ? TaxesAnalysis::fromArray($data['taxesAnalysis']) : null,
        );
    }
}

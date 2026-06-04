<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Dispatch;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $code
 * @var float|null $value
 * @var \Defontana\Sdk\Model\Dispatch\AnalysisInput|null $taxAnalysis
 */
final class Taxes extends AbstractModel
{
    public function __construct(
        public ?string $code = null,
        public ?float $value = null,
        public ?\Defontana\Sdk\Model\Dispatch\AnalysisInput $taxAnalysis = null,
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
            taxAnalysis: isset($data['taxAnalysis']) && is_array($data['taxAnalysis']) ? AnalysisInput::fromArray($data['taxAnalysis']) : null,
        );
    }
}

<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Dispatch;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $code
 * @var float|null $value
 * @var \Defontana\Sdk\Model\Dispatch\NovaAnalysisInput|null $analysis
 */
final class TaxInput extends AbstractModel
{
    public function __construct(
        public ?string $code = null,
        public ?float $value = null,
        public ?\Defontana\Sdk\Model\Dispatch\NovaAnalysisInput $analysis = null,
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
            analysis: isset($data['analysis']) && is_array($data['analysis']) ? NovaAnalysisInput::fromArray($data['analysis']) : null,
        );
    }
}

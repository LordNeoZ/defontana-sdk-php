<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Dispatch;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $code
 * @var string|null $motive
 * @var \Defontana\Sdk\Model\Dispatch\NovaAnalysisInput|null $analysis
 */
final class SaleStockInput extends AbstractModel
{
    public function __construct(
        public ?string $code = null,
        public ?string $motive = null,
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
            motive: $data['motive'] ?? null,
            analysis: isset($data['analysis']) && is_array($data['analysis']) ? NovaAnalysisInput::fromArray($data['analysis']) : null,
        );
    }
}

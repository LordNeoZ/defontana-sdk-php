<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Order;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $code
 * @var float|null $value
 * @var \Defontana\Sdk\Model\Order\GeneralAnalysis|null $taxAnalysis
 */
final class DispatchTaxes extends AbstractModel
{
    public function __construct(
        public ?string $code = null,
        public ?float $value = null,
        public ?\Defontana\Sdk\Model\Order\GeneralAnalysis $taxAnalysis = null,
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
            taxAnalysis: isset($data['taxAnalysis']) && is_array($data['taxAnalysis']) ? GeneralAnalysis::fromArray($data['taxAnalysis']) : null,
        );
    }
}

<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $code
 * @var string|null $motive
 * @var \Defontana\Sdk\Model\Sale\MultiComissionSaleInput_AnalysisInput|null $storageAnalysis
 */
final class MultiComissionSaleInput_StorageInput extends AbstractModel
{
    public function __construct(
        public ?string $code = null,
        public ?string $motive = null,
        public ?\Defontana\Sdk\Model\Sale\MultiComissionSaleInput_AnalysisInput $storageAnalysis = null,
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
            storageAnalysis: isset($data['storageAnalysis']) && is_array($data['storageAnalysis']) ? MultiComissionSaleInput_AnalysisInput::fromArray($data['storageAnalysis']) : null,
        );
    }
}

<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var float|null $number
 * @var \Defontana\Sdk\Model\Sale\MultiComissionSaleInput_DateInput|null $feeDate
 * @var float|null $amount
 */
final class MultiComissionSaleInput_FeeDetail extends AbstractModel
{
    public function __construct(
        public ?float $number = null,
        public ?\Defontana\Sdk\Model\Sale\MultiComissionSaleInput_DateInput $feeDate = null,
        public ?float $amount = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            number: $data['number'] ?? null,
            feeDate: isset($data['feeDate']) && is_array($data['feeDate']) ? MultiComissionSaleInput_DateInput::fromArray($data['feeDate']) : null,
            amount: $data['amount'] ?? null,
        );
    }
}

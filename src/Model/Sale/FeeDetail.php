<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var float|null $number
 * @var \Defontana\Sdk\Model\Sale\DateInput|null $feeDate
 * @var float|null $amount
 * @var string|null $movementNumber
 * @var string|null $movementSeries
 * @var string|null $documentType
 * @var string|null $documentSeries
 * @var int|null $documentNumber
 * @var bool|null $payRightAway
 */
final class FeeDetail extends AbstractModel
{
    public function __construct(
        public ?float $number = null,
        public ?\Defontana\Sdk\Model\Sale\DateInput $feeDate = null,
        public ?float $amount = null,
        public ?string $movementNumber = null,
        public ?string $movementSeries = null,
        public ?string $documentType = null,
        public ?string $documentSeries = null,
        public ?int $documentNumber = null,
        public ?bool $payRightAway = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            number: $data['number'] ?? null,
            feeDate: isset($data['feeDate']) && is_array($data['feeDate']) ? DateInput::fromArray($data['feeDate']) : null,
            amount: $data['amount'] ?? null,
            movementNumber: $data['movementNumber'] ?? null,
            movementSeries: $data['movementSeries'] ?? null,
            documentType: $data['documentType'] ?? null,
            documentSeries: $data['documentSeries'] ?? null,
            documentNumber: $data['documentNumber'] ?? null,
            payRightAway: $data['payRightAway'] ?? null,
        );
    }
}

<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var \Defontana\Sdk\Model\Sale\MultiComissionSaleInput_DateInput|null $date
 * @var string|null $documentTypeId
 * @var string|null $folio
 * @var string|null $reason
 */
final class MultiComissionSaleInput_AttachedDocument extends AbstractModel
{
    public function __construct(
        public ?\Defontana\Sdk\Model\Sale\MultiComissionSaleInput_DateInput $date = null,
        public ?string $documentTypeId = null,
        public ?string $folio = null,
        public ?string $reason = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            date: isset($data['date']) && is_array($data['date']) ? MultiComissionSaleInput_DateInput::fromArray($data['date']) : null,
            documentTypeId: $data['documentTypeId'] ?? null,
            folio: $data['folio'] ?? null,
            reason: $data['reason'] ?? null,
        );
    }
}

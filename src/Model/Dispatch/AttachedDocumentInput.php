<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Dispatch;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $documentTypeId
 * @var string|null $folio
 * @var string|null $reason
 * @var \Defontana\Sdk\Model\Dispatch\NovaDateInput|null $date
 * @var string|null $documentTypeCode
 */
final class AttachedDocumentInput extends AbstractModel
{
    public function __construct(
        public ?string $documentTypeId = null,
        public ?string $folio = null,
        public ?string $reason = null,
        public ?\Defontana\Sdk\Model\Dispatch\NovaDateInput $date = null,
        public ?string $documentTypeCode = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            documentTypeId: $data['documentTypeId'] ?? null,
            folio: $data['folio'] ?? null,
            reason: $data['reason'] ?? null,
            date: isset($data['date']) && is_array($data['date']) ? NovaDateInput::fromArray($data['date']) : null,
            documentTypeCode: $data['documentTypeCode'] ?? null,
        );
    }
}

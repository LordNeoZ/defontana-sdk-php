<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $creditNoteTypeId
 * @var int|null $firstFolio
 * @var string|null $documentType
 * @var float|null $folio
 * @var string|null $externalDocumentID
 * @var string|null $gloss
 * @var list<\Defontana\Sdk\Model\Sale\CreditDetailInput>|null $details
 * @var \Defontana\Sdk\Model\Sale\DateInput|null $emissionDate
 * @var list<\Defontana\Sdk\Model\Sale\CustomFieldCreditnote>|null $customFields
 * @var bool|null $isTransferDocument
 * @var string|null $realNCType
 */
final class CreditNotePOSInputData extends AbstractModel
{
    public function __construct(
        public ?string $creditNoteTypeId = null,
        public ?int $firstFolio = null,
        public ?string $documentType = null,
        public ?float $folio = null,
        public ?string $externalDocumentID = null,
        public ?string $gloss = null,
        public ?array $details = null,
        public ?\Defontana\Sdk\Model\Sale\DateInput $emissionDate = null,
        public ?array $customFields = null,
        public ?bool $isTransferDocument = null,
        public ?string $realNCType = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            creditNoteTypeId: $data['creditNoteTypeId'] ?? null,
            firstFolio: $data['firstFolio'] ?? null,
            documentType: $data['documentType'] ?? null,
            folio: $data['folio'] ?? null,
            externalDocumentID: $data['externalDocumentID'] ?? null,
            gloss: $data['gloss'] ?? null,
            details: isset($data['details']) && is_array($data['details']) ? array_map(static fn ($i) => is_array($i) ? CreditDetailInput::fromArray($i) : $i, $data['details']) : null,
            emissionDate: isset($data['emissionDate']) && is_array($data['emissionDate']) ? DateInput::fromArray($data['emissionDate']) : null,
            customFields: isset($data['customFields']) && is_array($data['customFields']) ? array_map(static fn ($i) => is_array($i) ? CustomFieldCreditnote::fromArray($i) : $i, $data['customFields']) : null,
            isTransferDocument: $data['isTransferDocument'] ?? null,
            realNCType: $data['realNCType'] ?? null,
        );
    }
}

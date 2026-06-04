<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $electronicCode
 * @var \Defontana\Sdk\Model\Sale\DocumentCreditNote|null $creditNoteInfo
 * @var int|null $firstFolio
 * @var string|null $externalDocumentID
 * @var \Defontana\Sdk\Model\Sale\DateDocumentInput|null $emissionDate
 * @var \Defontana\Sdk\Model\Sale\DocumentClientInfo|null $clientData
 * @var list<\Defontana\Sdk\Model\Sale\DocumentDetailInput>|null $details
 * @var string|null $gloss
 * @var bool|null $isTransferDocument
 */
final class ElectronicDocumentInput extends AbstractModel
{
    public function __construct(
        public ?string $electronicCode = null,
        public ?\Defontana\Sdk\Model\Sale\DocumentCreditNote $creditNoteInfo = null,
        public ?int $firstFolio = null,
        public ?string $externalDocumentID = null,
        public ?\Defontana\Sdk\Model\Sale\DateDocumentInput $emissionDate = null,
        public ?\Defontana\Sdk\Model\Sale\DocumentClientInfo $clientData = null,
        public ?array $details = null,
        public ?string $gloss = null,
        public ?bool $isTransferDocument = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            electronicCode: $data['electronicCode'] ?? null,
            creditNoteInfo: isset($data['creditNoteInfo']) && is_array($data['creditNoteInfo']) ? DocumentCreditNote::fromArray($data['creditNoteInfo']) : null,
            firstFolio: $data['firstFolio'] ?? null,
            externalDocumentID: $data['externalDocumentID'] ?? null,
            emissionDate: isset($data['emissionDate']) && is_array($data['emissionDate']) ? DateDocumentInput::fromArray($data['emissionDate']) : null,
            clientData: isset($data['clientData']) && is_array($data['clientData']) ? DocumentClientInfo::fromArray($data['clientData']) : null,
            details: isset($data['details']) && is_array($data['details']) ? array_map(static fn ($i) => is_array($i) ? DocumentDetailInput::fromArray($i) : $i, $data['details']) : null,
            gloss: $data['gloss'] ?? null,
            isTransferDocument: $data['isTransferDocument'] ?? null,
        );
    }
}

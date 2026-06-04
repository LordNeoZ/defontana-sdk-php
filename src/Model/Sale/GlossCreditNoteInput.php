<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $creditNoteTypeId
 * @var int|null $firstFolio
 * @var string|null $documentType
 * @var float|null $folio
 * @var string|null $modifiedClientFileId
 * @var string|null $modifiedContactIndex
 * @var string|null $modifiedGiro
 * @var string|null $modifiedDistrict
 * @var string|null $externalDocumentID
 * @var \Defontana\Sdk\Model\Sale\DateInput|null $emissionDate
 * @var string|null $modifiedGloss
 * @var bool|null $isTransferDocument
 */
final class GlossCreditNoteInput extends AbstractModel
{
    public function __construct(
        public ?string $creditNoteTypeId = null,
        public ?int $firstFolio = null,
        public ?string $documentType = null,
        public ?float $folio = null,
        public ?string $modifiedClientFileId = null,
        public ?string $modifiedContactIndex = null,
        public ?string $modifiedGiro = null,
        public ?string $modifiedDistrict = null,
        public ?string $externalDocumentID = null,
        public ?\Defontana\Sdk\Model\Sale\DateInput $emissionDate = null,
        public ?string $modifiedGloss = null,
        public ?bool $isTransferDocument = null,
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
            modifiedClientFileId: $data['modifiedClientFileId'] ?? null,
            modifiedContactIndex: $data['modifiedContactIndex'] ?? null,
            modifiedGiro: $data['modifiedGiro'] ?? null,
            modifiedDistrict: $data['modifiedDistrict'] ?? null,
            externalDocumentID: $data['externalDocumentID'] ?? null,
            emissionDate: isset($data['emissionDate']) && is_array($data['emissionDate']) ? DateInput::fromArray($data['emissionDate']) : null,
            modifiedGloss: $data['modifiedGloss'] ?? null,
            isTransferDocument: $data['isTransferDocument'] ?? null,
        );
    }
}

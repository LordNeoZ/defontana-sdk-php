<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $creditNoteTypeId
 * @var int|null $firstFolio
 * @var float|null $creditNoteType
 * @var string|null $documentType
 * @var float|null $folio
 * @var string|null $externalDocumentID
 * @var string|null $gloss
 * @var \Defontana\Sdk\Model\Sale\DateInput|null $emissionDate
 * @var list<\Defontana\Sdk\Model\Sale\DetailInput>|null $details
 * @var list<\Defontana\Sdk\Model\Sale\Taxes>|null $saleTaxes
 * @var string|null $modifiedGloss
 * @var bool|null $isTransferDocument
 * @var list<\Defontana\Sdk\Model\Sale\CustomFieldTypeCreditnote>|null $customFields
 * @var list<\Defontana\Sdk\Model\Sale\CreditNoteModifiers>|null $ventaRecDesGlobal
 * @var string|null $realNCType
 */
final class TypeCreditNotePOSInput extends AbstractModel
{
    public function __construct(
        public ?string $creditNoteTypeId = null,
        public ?int $firstFolio = null,
        public ?float $creditNoteType = null,
        public ?string $documentType = null,
        public ?float $folio = null,
        public ?string $externalDocumentID = null,
        public ?string $gloss = null,
        public ?\Defontana\Sdk\Model\Sale\DateInput $emissionDate = null,
        public ?array $details = null,
        public ?array $saleTaxes = null,
        public ?string $modifiedGloss = null,
        public ?bool $isTransferDocument = null,
        public ?array $customFields = null,
        public ?array $ventaRecDesGlobal = null,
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
            creditNoteType: $data['creditNoteType'] ?? null,
            documentType: $data['documentType'] ?? null,
            folio: $data['folio'] ?? null,
            externalDocumentID: $data['externalDocumentID'] ?? null,
            gloss: $data['gloss'] ?? null,
            emissionDate: isset($data['emissionDate']) && is_array($data['emissionDate']) ? DateInput::fromArray($data['emissionDate']) : null,
            details: isset($data['details']) && is_array($data['details']) ? array_map(static fn ($i) => is_array($i) ? DetailInput::fromArray($i) : $i, $data['details']) : null,
            saleTaxes: isset($data['saleTaxes']) && is_array($data['saleTaxes']) ? array_map(static fn ($i) => is_array($i) ? Taxes::fromArray($i) : $i, $data['saleTaxes']) : null,
            modifiedGloss: $data['modifiedGloss'] ?? null,
            isTransferDocument: $data['isTransferDocument'] ?? null,
            customFields: isset($data['customFields']) && is_array($data['customFields']) ? array_map(static fn ($i) => is_array($i) ? CustomFieldTypeCreditnote::fromArray($i) : $i, $data['customFields']) : null,
            ventaRecDesGlobal: isset($data['ventaRecDesGlobal']) && is_array($data['ventaRecDesGlobal']) ? array_map(static fn ($i) => is_array($i) ? CreditNoteModifiers::fromArray($i) : $i, $data['ventaRecDesGlobal']) : null,
            realNCType: $data['realNCType'] ?? null,
        );
    }
}

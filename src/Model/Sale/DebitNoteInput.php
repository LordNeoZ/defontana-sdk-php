<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $debitNoteTypeId
 * @var float|null $debitNoteType
 * @var string|null $documentType
 * @var int|null $firstFolio
 * @var \Defontana\Sdk\Model\Sale\AnalysisInput|null $clientAnalysis
 * @var float|null $folio
 * @var string|null $gloss
 * @var \Defontana\Sdk\Model\Sale\DateInput|null $emissionDate
 * @var list<\Defontana\Sdk\Model\Sale\DebitNoteDetailInput>|null $details
 * @var list<\Defontana\Sdk\Model\Sale\Taxes>|null $saleTaxes
 * @var \Defontana\Sdk\Model\Sale\StorageInput|null $storage
 * @var list<\Defontana\Sdk\Model\Sale\CustomFieldDebitNote>|null $customFields
 * @var bool|null $isTransferDocument
 * @var list<\Defontana\Sdk\Model\Sale\DebitNoteModifiers>|null $ventaRecDesGlobal
 */
final class DebitNoteInput extends AbstractModel
{
    public function __construct(
        public ?string $debitNoteTypeId = null,
        public ?float $debitNoteType = null,
        public ?string $documentType = null,
        public ?int $firstFolio = null,
        public ?\Defontana\Sdk\Model\Sale\AnalysisInput $clientAnalysis = null,
        public ?float $folio = null,
        public ?string $gloss = null,
        public ?\Defontana\Sdk\Model\Sale\DateInput $emissionDate = null,
        public ?array $details = null,
        public ?array $saleTaxes = null,
        public ?\Defontana\Sdk\Model\Sale\StorageInput $storage = null,
        public ?array $customFields = null,
        public ?bool $isTransferDocument = null,
        public ?array $ventaRecDesGlobal = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            debitNoteTypeId: $data['debitNoteTypeId'] ?? null,
            debitNoteType: $data['debitNoteType'] ?? null,
            documentType: $data['documentType'] ?? null,
            firstFolio: $data['firstFolio'] ?? null,
            clientAnalysis: isset($data['clientAnalysis']) && is_array($data['clientAnalysis']) ? AnalysisInput::fromArray($data['clientAnalysis']) : null,
            folio: $data['folio'] ?? null,
            gloss: $data['gloss'] ?? null,
            emissionDate: isset($data['emissionDate']) && is_array($data['emissionDate']) ? DateInput::fromArray($data['emissionDate']) : null,
            details: isset($data['details']) && is_array($data['details']) ? array_map(static fn ($i) => is_array($i) ? DebitNoteDetailInput::fromArray($i) : $i, $data['details']) : null,
            saleTaxes: isset($data['saleTaxes']) && is_array($data['saleTaxes']) ? array_map(static fn ($i) => is_array($i) ? Taxes::fromArray($i) : $i, $data['saleTaxes']) : null,
            storage: isset($data['storage']) && is_array($data['storage']) ? StorageInput::fromArray($data['storage']) : null,
            customFields: isset($data['customFields']) && is_array($data['customFields']) ? array_map(static fn ($i) => is_array($i) ? CustomFieldDebitNote::fromArray($i) : $i, $data['customFields']) : null,
            isTransferDocument: $data['isTransferDocument'] ?? null,
            ventaRecDesGlobal: isset($data['ventaRecDesGlobal']) && is_array($data['ventaRecDesGlobal']) ? array_map(static fn ($i) => is_array($i) ? DebitNoteModifiers::fromArray($i) : $i, $data['ventaRecDesGlobal']) : null,
        );
    }
}

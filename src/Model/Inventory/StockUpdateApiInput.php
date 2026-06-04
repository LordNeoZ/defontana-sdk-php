<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Inventory;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var int|null $folio
 * @var string|null $documentTypeId
 * @var string|null $fiscalYear
 * @var string|null $clientId
 * @var string|null $providerId
 * @var string|null $gloss
 * @var string|null $originStowageId
 * @var string|null $destinationStowageId
 * @var string|null $reasonId
 * @var float|null $total
 * @var \Defontana\Sdk\Model\Inventory\StockAnalysisModel|null $analysis
 * @var float|null $referenceDocumentFolio
 * @var string|null $referenceDocumentType
 * @var string|null $date
 * @var string|null $externalDocumentID
 * @var list<\Defontana\Sdk\Model\Inventory\StockDetailUpdateApiInput>|null $details
 */
final class StockUpdateApiInput extends AbstractModel
{
    public function __construct(
        public ?int $folio = null,
        public ?string $documentTypeId = null,
        public ?string $fiscalYear = null,
        public ?string $clientId = null,
        public ?string $providerId = null,
        public ?string $gloss = null,
        public ?string $originStowageId = null,
        public ?string $destinationStowageId = null,
        public ?string $reasonId = null,
        public ?float $total = null,
        public ?\Defontana\Sdk\Model\Inventory\StockAnalysisModel $analysis = null,
        public ?float $referenceDocumentFolio = null,
        public ?string $referenceDocumentType = null,
        public ?string $date = null,
        public ?string $externalDocumentID = null,
        public ?array $details = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            folio: $data['folio'] ?? null,
            documentTypeId: $data['documentTypeId'] ?? null,
            fiscalYear: $data['fiscalYear'] ?? null,
            clientId: $data['clientId'] ?? null,
            providerId: $data['providerId'] ?? null,
            gloss: $data['gloss'] ?? null,
            originStowageId: $data['originStowageId'] ?? null,
            destinationStowageId: $data['destinationStowageId'] ?? null,
            reasonId: $data['reasonId'] ?? null,
            total: $data['total'] ?? null,
            analysis: isset($data['analysis']) && is_array($data['analysis']) ? StockAnalysisModel::fromArray($data['analysis']) : null,
            referenceDocumentFolio: $data['referenceDocumentFolio'] ?? null,
            referenceDocumentType: $data['referenceDocumentType'] ?? null,
            date: $data['date'] ?? null,
            externalDocumentID: $data['externalDocumentID'] ?? null,
            details: isset($data['details']) && is_array($data['details']) ? array_map(static fn ($i) => is_array($i) ? StockDetailUpdateApiInput::fromArray($i) : $i, $data['details']) : null,
        );
    }
}

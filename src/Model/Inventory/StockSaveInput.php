<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Inventory;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var float|null $total
 * @var string|null $gloss
 * @var string|null $dispatchAddress
 * @var float|null $correlative
 * @var float|null $order
 * @var bool|null $isNew
 * @var string|null $counterExistence
 * @var string|null $intType
 * @var string|null $from
 * @var bool|null $integrate
 * @var bool|null $isCentralizable
 * @var bool|null $isProgressDisabled
 * @var bool|null $isAutoCentralizable
 * @var bool|null $isFromEdit
 * @var string|null $accountingDefinitionCode
 * @var \Defontana\Sdk\Model\Inventory\StockAnalysisModel|null $analysis
 * @var float|null $referenceDocumentFolio
 * @var string|null $serial
 * @var string|null $userId
 * @var string|null $clientId
 * @var string|null $companyId
 * @var string|null $sessionId
 * @var string|null $serviceId
 * @var string|null $fiscalYear
 * @var string|null $referenceDocumentType
 * @var string|null $documentTypeId
 * @var string|null $providerId
 * @var string|null $customerId
 * @var string|null $originStowageId
 * @var string|null $destinationStowageId
 * @var string|null $reasonId
 * @var string|null $date
 * @var int|null $folio
 * @var string|null $externalDocumentID
 * @var list<\Defontana\Sdk\Model\Inventory\StockDetailInput>|null $details
 */
final class StockSaveInput extends AbstractModel
{
    public function __construct(
        public ?float $total = null,
        public ?string $gloss = null,
        public ?string $dispatchAddress = null,
        public ?float $correlative = null,
        public ?float $order = null,
        public ?bool $isNew = null,
        public ?string $counterExistence = null,
        public ?string $intType = null,
        public ?string $from = null,
        public ?bool $integrate = null,
        public ?bool $isCentralizable = null,
        public ?bool $isProgressDisabled = null,
        public ?bool $isAutoCentralizable = null,
        public ?bool $isFromEdit = null,
        public ?string $accountingDefinitionCode = null,
        public ?\Defontana\Sdk\Model\Inventory\StockAnalysisModel $analysis = null,
        public ?float $referenceDocumentFolio = null,
        public ?string $serial = null,
        public ?string $userId = null,
        public ?string $clientId = null,
        public ?string $companyId = null,
        public ?string $sessionId = null,
        public ?string $serviceId = null,
        public ?string $fiscalYear = null,
        public ?string $referenceDocumentType = null,
        public ?string $documentTypeId = null,
        public ?string $providerId = null,
        public ?string $customerId = null,
        public ?string $originStowageId = null,
        public ?string $destinationStowageId = null,
        public ?string $reasonId = null,
        public ?string $date = null,
        public ?int $folio = null,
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
            total: $data['total'] ?? null,
            gloss: $data['gloss'] ?? null,
            dispatchAddress: $data['dispatchAddress'] ?? null,
            correlative: $data['correlative'] ?? null,
            order: $data['order'] ?? null,
            isNew: $data['isNew'] ?? null,
            counterExistence: $data['counterExistence'] ?? null,
            intType: $data['intType'] ?? null,
            from: $data['from'] ?? null,
            integrate: $data['integrate'] ?? null,
            isCentralizable: $data['isCentralizable'] ?? null,
            isProgressDisabled: $data['isProgressDisabled'] ?? null,
            isAutoCentralizable: $data['isAutoCentralizable'] ?? null,
            isFromEdit: $data['isFromEdit'] ?? null,
            accountingDefinitionCode: $data['accountingDefinitionCode'] ?? null,
            analysis: isset($data['analysis']) && is_array($data['analysis']) ? StockAnalysisModel::fromArray($data['analysis']) : null,
            referenceDocumentFolio: $data['referenceDocumentFolio'] ?? null,
            serial: $data['serial'] ?? null,
            userId: $data['userId'] ?? null,
            clientId: $data['clientId'] ?? null,
            companyId: $data['companyId'] ?? null,
            sessionId: $data['sessionId'] ?? null,
            serviceId: $data['serviceId'] ?? null,
            fiscalYear: $data['fiscalYear'] ?? null,
            referenceDocumentType: $data['referenceDocumentType'] ?? null,
            documentTypeId: $data['documentTypeId'] ?? null,
            providerId: $data['providerId'] ?? null,
            customerId: $data['customerId'] ?? null,
            originStowageId: $data['originStowageId'] ?? null,
            destinationStowageId: $data['destinationStowageId'] ?? null,
            reasonId: $data['reasonId'] ?? null,
            date: $data['date'] ?? null,
            folio: $data['folio'] ?? null,
            externalDocumentID: $data['externalDocumentID'] ?? null,
            details: isset($data['details']) && is_array($data['details']) ? array_map(static fn ($i) => is_array($i) ? StockDetailInput::fromArray($i) : $i, $data['details']) : null,
        );
    }
}

<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Inventory;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $lote
 * @var string|null $loteExpirationDate
 * @var list<\Defontana\Sdk\Model\Inventory\Batch>|null $lotes
 * @var string|null $tasa
 * @var string|null $coinId
 * @var string|null $headerFileId
 * @var string|null $fileId
 * @var string|null $comment
 * @var string|null $attribute1
 * @var string|null $attribute2
 * @var string|null $attribute3
 * @var string|null $attribute4
 * @var string|null $attribute5
 * @var string|null $serialPrefix
 * @var string|null $serialSufix
 * @var string|null $serialStart
 * @var string|null $infAnCtaCtble
 * @var list<string>|null $serials
 * @var \Defontana\Sdk\Model\Inventory\StockAnalysisModel|null $analysis
 * @var float|null $decimals
 * @var float|null $factor
 * @var float|null $count
 * @var float|null $height
 * @var string|null $articleId
 * @var float|null $receivedCount
 * @var float|null $dispatchedCount
 * @var float|null $unitaryCount
 * @var float|null $currentCost
 * @var float|null $balance
 * @var string|null $tasaDate
 * @var string|null $serviceProjectId
 * @var string|null $summary
 * @var \Defontana\Sdk\Model\Inventory\StockAnalysisModel|null $analysisInfo
 * @var float|null $workOrderNumber
 * @var string|null $serieOC
 * @var string|null $description
 * @var float|null $price
 * @var string|null $accountingDefinitionCode
 * @var string|null $tipoCentDet
 * @var string|null $destinationLocalization
 * @var string|null $originLocalization
 * @var float|null $length
 * @var float|null $width
 * @var float|null $orderNumber
 * @var list<\Defontana\Sdk\Model\Inventory\StockPropertyArticleModel>|null $properties
 * @var \Defontana\Sdk\Model\Inventory\OCDetails|null $ocDetails
 */
final class StockDetailInput extends AbstractModel
{
    public function __construct(
        public ?string $lote = null,
        public ?string $loteExpirationDate = null,
        public ?array $lotes = null,
        public ?string $tasa = null,
        public ?string $coinId = null,
        public ?string $headerFileId = null,
        public ?string $fileId = null,
        public ?string $comment = null,
        public ?string $attribute1 = null,
        public ?string $attribute2 = null,
        public ?string $attribute3 = null,
        public ?string $attribute4 = null,
        public ?string $attribute5 = null,
        public ?string $serialPrefix = null,
        public ?string $serialSufix = null,
        public ?string $serialStart = null,
        public ?string $infAnCtaCtble = null,
        public ?array $serials = null,
        public ?\Defontana\Sdk\Model\Inventory\StockAnalysisModel $analysis = null,
        public ?float $decimals = null,
        public ?float $factor = null,
        public ?float $count = null,
        public ?float $height = null,
        public ?string $articleId = null,
        public ?float $receivedCount = null,
        public ?float $dispatchedCount = null,
        public ?float $unitaryCount = null,
        public ?float $currentCost = null,
        public ?float $balance = null,
        public ?string $tasaDate = null,
        public ?string $serviceProjectId = null,
        public ?string $summary = null,
        public ?\Defontana\Sdk\Model\Inventory\StockAnalysisModel $analysisInfo = null,
        public ?float $workOrderNumber = null,
        public ?string $serieOC = null,
        public ?string $description = null,
        public ?float $price = null,
        public ?string $accountingDefinitionCode = null,
        public ?string $tipoCentDet = null,
        public ?string $destinationLocalization = null,
        public ?string $originLocalization = null,
        public ?float $length = null,
        public ?float $width = null,
        public ?float $orderNumber = null,
        public ?array $properties = null,
        public ?\Defontana\Sdk\Model\Inventory\OCDetails $ocDetails = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            lote: $data['lote'] ?? null,
            loteExpirationDate: $data['loteExpirationDate'] ?? null,
            lotes: isset($data['lotes']) && is_array($data['lotes']) ? array_map(static fn ($i) => is_array($i) ? Batch::fromArray($i) : $i, $data['lotes']) : null,
            tasa: $data['tasa'] ?? null,
            coinId: $data['coinId'] ?? null,
            headerFileId: $data['headerFileId'] ?? null,
            fileId: $data['fileId'] ?? null,
            comment: $data['comment'] ?? null,
            attribute1: $data['attribute1'] ?? null,
            attribute2: $data['attribute2'] ?? null,
            attribute3: $data['attribute3'] ?? null,
            attribute4: $data['attribute4'] ?? null,
            attribute5: $data['attribute5'] ?? null,
            serialPrefix: $data['serialPrefix'] ?? null,
            serialSufix: $data['serialSufix'] ?? null,
            serialStart: $data['serialStart'] ?? null,
            infAnCtaCtble: $data['infAnCtaCtble'] ?? null,
            serials: $data['serials'] ?? null,
            analysis: isset($data['analysis']) && is_array($data['analysis']) ? StockAnalysisModel::fromArray($data['analysis']) : null,
            decimals: $data['decimals'] ?? null,
            factor: $data['factor'] ?? null,
            count: $data['count'] ?? null,
            height: $data['height'] ?? null,
            articleId: $data['articleId'] ?? null,
            receivedCount: $data['receivedCount'] ?? null,
            dispatchedCount: $data['dispatchedCount'] ?? null,
            unitaryCount: $data['unitaryCount'] ?? null,
            currentCost: $data['currentCost'] ?? null,
            balance: $data['balance'] ?? null,
            tasaDate: $data['tasaDate'] ?? null,
            serviceProjectId: $data['serviceProjectId'] ?? null,
            summary: $data['summary'] ?? null,
            analysisInfo: isset($data['analysisInfo']) && is_array($data['analysisInfo']) ? StockAnalysisModel::fromArray($data['analysisInfo']) : null,
            workOrderNumber: $data['workOrderNumber'] ?? null,
            serieOC: $data['serieOC'] ?? null,
            description: $data['description'] ?? null,
            price: $data['price'] ?? null,
            accountingDefinitionCode: $data['accountingDefinitionCode'] ?? null,
            tipoCentDet: $data['tipoCentDet'] ?? null,
            destinationLocalization: $data['destinationLocalization'] ?? null,
            originLocalization: $data['originLocalization'] ?? null,
            length: $data['length'] ?? null,
            width: $data['width'] ?? null,
            orderNumber: $data['orderNumber'] ?? null,
            properties: isset($data['properties']) && is_array($data['properties']) ? array_map(static fn ($i) => is_array($i) ? StockPropertyArticleModel::fromArray($i) : $i, $data['properties']) : null,
            ocDetails: isset($data['ocDetails']) && is_array($data['ocDetails']) ? OCDetails::fromArray($data['ocDetails']) : null,
        );
    }
}

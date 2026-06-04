<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $destinationCountry
 * @var string|null $destinationMerchandise
 * @var \Defontana\Sdk\Model\Sale\ExportSaleInputData_Unit|null $grossWeight
 * @var string|null $landingPort
 * @var \Defontana\Sdk\Model\Sale\ExportSaleInputData_Unit|null $package
 * @var string|null $paymentMethod
 * @var string|null $saleClause
 * @var string|null $saleMode
 * @var string|null $serviceIndicator
 * @var string|null $shipmentPort
 * @var \Defontana\Sdk\Model\Sale\ExportSaleInputData_Unit|null $tareMeasure
 * @var int|null $totalClause
 * @var string|null $transportWay
 * @var \Defontana\Sdk\Model\Sale\ExportSaleInputData_Unit|null $weight
 */
final class ExportSaleInputData_ExportDataInfo extends AbstractModel
{
    public function __construct(
        public ?string $destinationCountry = null,
        public ?string $destinationMerchandise = null,
        public ?\Defontana\Sdk\Model\Sale\ExportSaleInputData_Unit $grossWeight = null,
        public ?string $landingPort = null,
        public ?\Defontana\Sdk\Model\Sale\ExportSaleInputData_Unit $package = null,
        public ?string $paymentMethod = null,
        public ?string $saleClause = null,
        public ?string $saleMode = null,
        public ?string $serviceIndicator = null,
        public ?string $shipmentPort = null,
        public ?\Defontana\Sdk\Model\Sale\ExportSaleInputData_Unit $tareMeasure = null,
        public ?int $totalClause = null,
        public ?string $transportWay = null,
        public ?\Defontana\Sdk\Model\Sale\ExportSaleInputData_Unit $weight = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            destinationCountry: $data['destinationCountry'] ?? null,
            destinationMerchandise: $data['destinationMerchandise'] ?? null,
            grossWeight: isset($data['grossWeight']) && is_array($data['grossWeight']) ? ExportSaleInputData_Unit::fromArray($data['grossWeight']) : null,
            landingPort: $data['landingPort'] ?? null,
            package: isset($data['package']) && is_array($data['package']) ? ExportSaleInputData_Unit::fromArray($data['package']) : null,
            paymentMethod: $data['paymentMethod'] ?? null,
            saleClause: $data['saleClause'] ?? null,
            saleMode: $data['saleMode'] ?? null,
            serviceIndicator: $data['serviceIndicator'] ?? null,
            shipmentPort: $data['shipmentPort'] ?? null,
            tareMeasure: isset($data['tareMeasure']) && is_array($data['tareMeasure']) ? ExportSaleInputData_Unit::fromArray($data['tareMeasure']) : null,
            totalClause: $data['totalClause'] ?? null,
            transportWay: $data['transportWay'] ?? null,
            weight: isset($data['weight']) && is_array($data['weight']) ? ExportSaleInputData_Unit::fromArray($data['weight']) : null,
        );
    }
}

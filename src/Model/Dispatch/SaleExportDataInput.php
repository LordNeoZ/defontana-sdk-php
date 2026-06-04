<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Dispatch;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $transportWay
 * @var string|null $destinationCountry
 * @var string|null $destinationMerchandise
 * @var string|null $salesMode
 * @var string|null $paymentMethod
 * @var string|null $serviceIndicator
 * @var string|null $saleClause
 * @var int|null $totalClause
 * @var string|null $shipmentPort
 * @var string|null $landingPort
 * @var \Defontana\Sdk\Model\Dispatch\UnitValueInput|null $tareMeasure
 * @var \Defontana\Sdk\Model\Dispatch\UnitValueInput|null $weight
 * @var \Defontana\Sdk\Model\Dispatch\UnitValueInput|null $package
 * @var \Defontana\Sdk\Model\Dispatch\UnitValueInput|null $grossWeight
 */
final class SaleExportDataInput extends AbstractModel
{
    public function __construct(
        public ?string $transportWay = null,
        public ?string $destinationCountry = null,
        public ?string $destinationMerchandise = null,
        public ?string $salesMode = null,
        public ?string $paymentMethod = null,
        public ?string $serviceIndicator = null,
        public ?string $saleClause = null,
        public ?int $totalClause = null,
        public ?string $shipmentPort = null,
        public ?string $landingPort = null,
        public ?\Defontana\Sdk\Model\Dispatch\UnitValueInput $tareMeasure = null,
        public ?\Defontana\Sdk\Model\Dispatch\UnitValueInput $weight = null,
        public ?\Defontana\Sdk\Model\Dispatch\UnitValueInput $package = null,
        public ?\Defontana\Sdk\Model\Dispatch\UnitValueInput $grossWeight = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            transportWay: $data['transportWay'] ?? null,
            destinationCountry: $data['destinationCountry'] ?? null,
            destinationMerchandise: $data['destinationMerchandise'] ?? null,
            salesMode: $data['salesMode'] ?? null,
            paymentMethod: $data['paymentMethod'] ?? null,
            serviceIndicator: $data['serviceIndicator'] ?? null,
            saleClause: $data['saleClause'] ?? null,
            totalClause: $data['totalClause'] ?? null,
            shipmentPort: $data['shipmentPort'] ?? null,
            landingPort: $data['landingPort'] ?? null,
            tareMeasure: isset($data['tareMeasure']) && is_array($data['tareMeasure']) ? UnitValueInput::fromArray($data['tareMeasure']) : null,
            weight: isset($data['weight']) && is_array($data['weight']) ? UnitValueInput::fromArray($data['weight']) : null,
            package: isset($data['package']) && is_array($data['package']) ? UnitValueInput::fromArray($data['package']) : null,
            grossWeight: isset($data['grossWeight']) && is_array($data['grossWeight']) ? UnitValueInput::fromArray($data['grossWeight']) : null,
        );
    }
}

<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Order;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var float|null $orderNumber
 * @var \Defontana\Sdk\Model\Order\GeneralAnalysis|null $clientAnalysis
 * @var \Defontana\Sdk\Model\Order\OrderDate|null $emissionDate
 * @var \Defontana\Sdk\Model\Order\OrderDate|null $firstFeePaid
 * @var \Defontana\Sdk\Model\Order\DispatchInfo|null $dispatchInfo
 * @var \Defontana\Sdk\Model\Order\StorageInfo|null $originStorageInfo
 * @var \Defontana\Sdk\Model\Order\StorageInfo|null $destinationStorageInfo
 * @var list<\Defontana\Sdk\Model\Order\OrderDetailAnalysis>|null $orderDetailAnalysis
 * @var list<\Defontana\Sdk\Model\Order\DispatchTaxes>|null $dispatchTaxes
 * @var string|null $gloss
 * @var bool|null $isTransferDocument
 */
final class DispatchOrderInput extends AbstractModel
{
    public function __construct(
        public ?float $orderNumber = null,
        public ?\Defontana\Sdk\Model\Order\GeneralAnalysis $clientAnalysis = null,
        public ?\Defontana\Sdk\Model\Order\OrderDate $emissionDate = null,
        public ?\Defontana\Sdk\Model\Order\OrderDate $firstFeePaid = null,
        public ?\Defontana\Sdk\Model\Order\DispatchInfo $dispatchInfo = null,
        public ?\Defontana\Sdk\Model\Order\StorageInfo $originStorageInfo = null,
        public ?\Defontana\Sdk\Model\Order\StorageInfo $destinationStorageInfo = null,
        public ?array $orderDetailAnalysis = null,
        public ?array $dispatchTaxes = null,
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
            orderNumber: $data['orderNumber'] ?? null,
            clientAnalysis: isset($data['clientAnalysis']) && is_array($data['clientAnalysis']) ? GeneralAnalysis::fromArray($data['clientAnalysis']) : null,
            emissionDate: isset($data['emissionDate']) && is_array($data['emissionDate']) ? OrderDate::fromArray($data['emissionDate']) : null,
            firstFeePaid: isset($data['firstFeePaid']) && is_array($data['firstFeePaid']) ? OrderDate::fromArray($data['firstFeePaid']) : null,
            dispatchInfo: isset($data['dispatchInfo']) && is_array($data['dispatchInfo']) ? DispatchInfo::fromArray($data['dispatchInfo']) : null,
            originStorageInfo: isset($data['originStorageInfo']) && is_array($data['originStorageInfo']) ? StorageInfo::fromArray($data['originStorageInfo']) : null,
            destinationStorageInfo: isset($data['destinationStorageInfo']) && is_array($data['destinationStorageInfo']) ? StorageInfo::fromArray($data['destinationStorageInfo']) : null,
            orderDetailAnalysis: isset($data['orderDetailAnalysis']) && is_array($data['orderDetailAnalysis']) ? array_map(static fn ($i) => is_array($i) ? OrderDetailAnalysis::fromArray($i) : $i, $data['orderDetailAnalysis']) : null,
            dispatchTaxes: isset($data['dispatchTaxes']) && is_array($data['dispatchTaxes']) ? array_map(static fn ($i) => is_array($i) ? DispatchTaxes::fromArray($i) : $i, $data['dispatchTaxes']) : null,
            gloss: $data['gloss'] ?? null,
            isTransferDocument: $data['isTransferDocument'] ?? null,
        );
    }
}

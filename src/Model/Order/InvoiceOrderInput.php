<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Order;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var float|null $orderNumber
 * @var string|null $documentId
 * @var string|null $externalDocumentID
 * @var \Defontana\Sdk\Model\Order\GeneralAnalysis|null $clientAnalysis
 * @var \Defontana\Sdk\Model\Order\OrderDate|null $emissionDate
 * @var \Defontana\Sdk\Model\Order\OrderDate|null $firstFeePaid
 * @var list<\Defontana\Sdk\Model\Order\OrderDetailAnalysis>|null $orderDetailAnalysis
 * @var list<\Defontana\Sdk\Model\Order\DispatchTaxes>|null $invoiceTaxes
 * @var string|null $gloss
 * @var bool|null $isTransferDocument
 */
final class InvoiceOrderInput extends AbstractModel
{
    public function __construct(
        public ?float $orderNumber = null,
        public ?string $documentId = null,
        public ?string $externalDocumentID = null,
        public ?\Defontana\Sdk\Model\Order\GeneralAnalysis $clientAnalysis = null,
        public ?\Defontana\Sdk\Model\Order\OrderDate $emissionDate = null,
        public ?\Defontana\Sdk\Model\Order\OrderDate $firstFeePaid = null,
        public ?array $orderDetailAnalysis = null,
        public ?array $invoiceTaxes = null,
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
            documentId: $data['documentId'] ?? null,
            externalDocumentID: $data['externalDocumentID'] ?? null,
            clientAnalysis: isset($data['clientAnalysis']) && is_array($data['clientAnalysis']) ? GeneralAnalysis::fromArray($data['clientAnalysis']) : null,
            emissionDate: isset($data['emissionDate']) && is_array($data['emissionDate']) ? OrderDate::fromArray($data['emissionDate']) : null,
            firstFeePaid: isset($data['firstFeePaid']) && is_array($data['firstFeePaid']) ? OrderDate::fromArray($data['firstFeePaid']) : null,
            orderDetailAnalysis: isset($data['orderDetailAnalysis']) && is_array($data['orderDetailAnalysis']) ? array_map(static fn ($i) => is_array($i) ? OrderDetailAnalysis::fromArray($i) : $i, $data['orderDetailAnalysis']) : null,
            invoiceTaxes: isset($data['invoiceTaxes']) && is_array($data['invoiceTaxes']) ? array_map(static fn ($i) => is_array($i) ? DispatchTaxes::fromArray($i) : $i, $data['invoiceTaxes']) : null,
            gloss: $data['gloss'] ?? null,
            isTransferDocument: $data['isTransferDocument'] ?? null,
        );
    }
}

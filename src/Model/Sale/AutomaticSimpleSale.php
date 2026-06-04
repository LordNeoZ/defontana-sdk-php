<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $electronicCode
 * @var \Defontana\Sdk\Model\Sale\AutomaticSimpleSale_CreditNote|null $creditNoteInfo
 * @var int|null $firstFolio
 * @var string|null $externalDocumentID
 * @var \Defontana\Sdk\Model\Sale\AutomaticSimpleSale_DateInput|null $emissionDate
 * @var string|null $clientFile
 * @var \Defontana\Sdk\Model\Sale\AutomaticSimpleSale_ClientSaveInfo|null $clientData
 * @var string|null $sellerID
 * @var \Defontana\Sdk\Model\Sale\AutomaticSimpleSale_SellerSaveInfo|null $sellerData
 * @var string|null $district
 * @var string|null $shopID
 * @var list<\Defontana\Sdk\Model\Sale\AutomaticSimpleSale_DetailInput>|null $details
 * @var list<\Defontana\Sdk\Model\Sale\Modifiers>|null $ventaRecDesGlobal
 * @var string|null $gloss
 * @var bool|null $isTransferDocument
 */
final class AutomaticSimpleSale extends AbstractModel
{
    public function __construct(
        public ?string $electronicCode = null,
        public ?\Defontana\Sdk\Model\Sale\AutomaticSimpleSale_CreditNote $creditNoteInfo = null,
        public ?int $firstFolio = null,
        public ?string $externalDocumentID = null,
        public ?\Defontana\Sdk\Model\Sale\AutomaticSimpleSale_DateInput $emissionDate = null,
        public ?string $clientFile = null,
        public ?\Defontana\Sdk\Model\Sale\AutomaticSimpleSale_ClientSaveInfo $clientData = null,
        public ?string $sellerID = null,
        public ?\Defontana\Sdk\Model\Sale\AutomaticSimpleSale_SellerSaveInfo $sellerData = null,
        public ?string $district = null,
        public ?string $shopID = null,
        public ?array $details = null,
        public ?array $ventaRecDesGlobal = null,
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
            electronicCode: $data['electronicCode'] ?? null,
            creditNoteInfo: isset($data['creditNoteInfo']) && is_array($data['creditNoteInfo']) ? AutomaticSimpleSale_CreditNote::fromArray($data['creditNoteInfo']) : null,
            firstFolio: $data['firstFolio'] ?? null,
            externalDocumentID: $data['externalDocumentID'] ?? null,
            emissionDate: isset($data['emissionDate']) && is_array($data['emissionDate']) ? AutomaticSimpleSale_DateInput::fromArray($data['emissionDate']) : null,
            clientFile: $data['clientFile'] ?? null,
            clientData: isset($data['clientData']) && is_array($data['clientData']) ? AutomaticSimpleSale_ClientSaveInfo::fromArray($data['clientData']) : null,
            sellerID: $data['sellerID'] ?? null,
            sellerData: isset($data['sellerData']) && is_array($data['sellerData']) ? AutomaticSimpleSale_SellerSaveInfo::fromArray($data['sellerData']) : null,
            district: $data['district'] ?? null,
            shopID: $data['shopID'] ?? null,
            details: isset($data['details']) && is_array($data['details']) ? array_map(static fn ($i) => is_array($i) ? AutomaticSimpleSale_DetailInput::fromArray($i) : $i, $data['details']) : null,
            ventaRecDesGlobal: isset($data['ventaRecDesGlobal']) && is_array($data['ventaRecDesGlobal']) ? array_map(static fn ($i) => is_array($i) ? Modifiers::fromArray($i) : $i, $data['ventaRecDesGlobal']) : null,
            gloss: $data['gloss'] ?? null,
            isTransferDocument: $data['isTransferDocument'] ?? null,
        );
    }
}

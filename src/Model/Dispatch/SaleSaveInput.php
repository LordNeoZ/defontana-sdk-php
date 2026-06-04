<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Dispatch;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var int|null $action  Valores posibles: [0,1]
 * @var string|null $userId
 * @var string|null $clientId
 * @var string|null $companyId
 * @var string|null $sessionId
 * @var string|null $serviceId
 * @var string|null $shopId
 * @var string|null $clientFileId
 * @var string|null $sellerFileId
 * @var string|null $documentTypeId
 * @var string|null $paymentConditionId
 * @var string|null $priceListId
 * @var float|null $contactId
 * @var string|null $giro
 * @var string|null $district
 * @var string|null $billingCoinId
 * @var float|null $billingRate
 * @var string|null $incomeCoinId
 * @var float|null $incomeRate
 * @var string|null $contactIndex
 * @var string|null $gloss
 * @var string|null $creditDebitNoteType
 * @var string|null $realCreditDebitNoteType
 * @var int|null $serie
 * @var string|null $serieAlfa
 * @var int|null $firstFolio
 * @var int|null $lastFolio
 * @var bool|null $isTransferDocument
 * @var string|null $dispatchType
 * @var string|null $assetsType
 * @var string|null $transactionType
 * @var \Defontana\Sdk\Model\Dispatch\SaleStockInput|null $originStorage
 * @var \Defontana\Sdk\Model\Dispatch\SaleStockInput|null $destinationStorage
 * @var bool|null $isTransferDispatch
 * @var \Defontana\Sdk\Model\Dispatch\NovaAnalysisInput|null $clientAnalysis
 * @var \Defontana\Sdk\Model\Dispatch\NovaDateInput|null $firstFeePaid
 * @var \Defontana\Sdk\Model\Dispatch\NovaDateInput|null $dueDate
 * @var \Defontana\Sdk\Model\Dispatch\NovaDateInput|null $emissionDate
 * @var \Defontana\Sdk\Model\Dispatch\SaleExportDataInput|null $exportData
 * @var list<\Defontana\Sdk\Model\Dispatch\SaleDetailInput>|null $details
 * @var list<\Defontana\Sdk\Model\Dispatch\TaxInput>|null $taxes
 * @var list<\Defontana\Sdk\Model\Dispatch\ModifierInput>|null $modifiers
 * @var list<\Defontana\Sdk\Model\Dispatch\AttachedDocumentInput>|null $attachedDocuments
 * @var list<\Defontana\Sdk\Model\Dispatch\CustomFieldInput>|null $customFields
 */
final class SaleSaveInput extends AbstractModel
{
    public function __construct(
        public ?int $action = null,
        public ?string $userId = null,
        public ?string $clientId = null,
        public ?string $companyId = null,
        public ?string $sessionId = null,
        public ?string $serviceId = null,
        public ?string $shopId = null,
        public ?string $clientFileId = null,
        public ?string $sellerFileId = null,
        public ?string $documentTypeId = null,
        public ?string $paymentConditionId = null,
        public ?string $priceListId = null,
        public ?float $contactId = null,
        public ?string $giro = null,
        public ?string $district = null,
        public ?string $billingCoinId = null,
        public ?float $billingRate = null,
        public ?string $incomeCoinId = null,
        public ?float $incomeRate = null,
        public ?string $contactIndex = null,
        public ?string $gloss = null,
        public ?string $creditDebitNoteType = null,
        public ?string $realCreditDebitNoteType = null,
        public ?int $serie = null,
        public ?string $serieAlfa = null,
        public ?int $firstFolio = null,
        public ?int $lastFolio = null,
        public ?bool $isTransferDocument = null,
        public ?string $dispatchType = null,
        public ?string $assetsType = null,
        public ?string $transactionType = null,
        public ?\Defontana\Sdk\Model\Dispatch\SaleStockInput $originStorage = null,
        public ?\Defontana\Sdk\Model\Dispatch\SaleStockInput $destinationStorage = null,
        public ?bool $isTransferDispatch = null,
        public ?\Defontana\Sdk\Model\Dispatch\NovaAnalysisInput $clientAnalysis = null,
        public ?\Defontana\Sdk\Model\Dispatch\NovaDateInput $firstFeePaid = null,
        public ?\Defontana\Sdk\Model\Dispatch\NovaDateInput $dueDate = null,
        public ?\Defontana\Sdk\Model\Dispatch\NovaDateInput $emissionDate = null,
        public ?\Defontana\Sdk\Model\Dispatch\SaleExportDataInput $exportData = null,
        public ?array $details = null,
        public ?array $taxes = null,
        public ?array $modifiers = null,
        public ?array $attachedDocuments = null,
        public ?array $customFields = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            action: $data['action'] ?? null,
            userId: $data['userId'] ?? null,
            clientId: $data['clientId'] ?? null,
            companyId: $data['companyId'] ?? null,
            sessionId: $data['sessionId'] ?? null,
            serviceId: $data['serviceId'] ?? null,
            shopId: $data['shopId'] ?? null,
            clientFileId: $data['clientFileId'] ?? null,
            sellerFileId: $data['sellerFileId'] ?? null,
            documentTypeId: $data['documentTypeId'] ?? null,
            paymentConditionId: $data['paymentConditionId'] ?? null,
            priceListId: $data['priceListId'] ?? null,
            contactId: $data['contactId'] ?? null,
            giro: $data['giro'] ?? null,
            district: $data['district'] ?? null,
            billingCoinId: $data['billingCoinId'] ?? null,
            billingRate: $data['billingRate'] ?? null,
            incomeCoinId: $data['incomeCoinId'] ?? null,
            incomeRate: $data['incomeRate'] ?? null,
            contactIndex: $data['contactIndex'] ?? null,
            gloss: $data['gloss'] ?? null,
            creditDebitNoteType: $data['creditDebitNoteType'] ?? null,
            realCreditDebitNoteType: $data['realCreditDebitNoteType'] ?? null,
            serie: $data['serie'] ?? null,
            serieAlfa: $data['serieAlfa'] ?? null,
            firstFolio: $data['firstFolio'] ?? null,
            lastFolio: $data['lastFolio'] ?? null,
            isTransferDocument: $data['isTransferDocument'] ?? null,
            dispatchType: $data['dispatchType'] ?? null,
            assetsType: $data['assetsType'] ?? null,
            transactionType: $data['transactionType'] ?? null,
            originStorage: isset($data['originStorage']) && is_array($data['originStorage']) ? SaleStockInput::fromArray($data['originStorage']) : null,
            destinationStorage: isset($data['destinationStorage']) && is_array($data['destinationStorage']) ? SaleStockInput::fromArray($data['destinationStorage']) : null,
            isTransferDispatch: $data['isTransferDispatch'] ?? null,
            clientAnalysis: isset($data['clientAnalysis']) && is_array($data['clientAnalysis']) ? NovaAnalysisInput::fromArray($data['clientAnalysis']) : null,
            firstFeePaid: isset($data['firstFeePaid']) && is_array($data['firstFeePaid']) ? NovaDateInput::fromArray($data['firstFeePaid']) : null,
            dueDate: isset($data['dueDate']) && is_array($data['dueDate']) ? NovaDateInput::fromArray($data['dueDate']) : null,
            emissionDate: isset($data['emissionDate']) && is_array($data['emissionDate']) ? NovaDateInput::fromArray($data['emissionDate']) : null,
            exportData: isset($data['exportData']) && is_array($data['exportData']) ? SaleExportDataInput::fromArray($data['exportData']) : null,
            details: isset($data['details']) && is_array($data['details']) ? array_map(static fn ($i) => is_array($i) ? SaleDetailInput::fromArray($i) : $i, $data['details']) : null,
            taxes: isset($data['taxes']) && is_array($data['taxes']) ? array_map(static fn ($i) => is_array($i) ? TaxInput::fromArray($i) : $i, $data['taxes']) : null,
            modifiers: isset($data['modifiers']) && is_array($data['modifiers']) ? array_map(static fn ($i) => is_array($i) ? ModifierInput::fromArray($i) : $i, $data['modifiers']) : null,
            attachedDocuments: isset($data['attachedDocuments']) && is_array($data['attachedDocuments']) ? array_map(static fn ($i) => is_array($i) ? AttachedDocumentInput::fromArray($i) : $i, $data['attachedDocuments']) : null,
            customFields: isset($data['customFields']) && is_array($data['customFields']) ? array_map(static fn ($i) => is_array($i) ? CustomFieldInput::fromArray($i) : $i, $data['customFields']) : null,
        );
    }
}

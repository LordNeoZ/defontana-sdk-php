<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Accounting;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $accountCode
 * @var float|null $debit
 * @var float|null $credit
 * @var float|null $secondaryDebit
 * @var float|null $secondaryCredit
 * @var float|null $exchangeRate
 * @var string|null $comment
 * @var string|null $fileId
 * @var string|null $documentType
 * @var string|null $documentSeries
 * @var float|null $documentNumber
 * @var string|null $originDocumentType
 * @var string|null $originDocumentSeries
 * @var string|null $originDocumentNumber
 * @var string|null $documentExpirationDate
 * @var string|null $bussinessCenterId
 * @var string|null $classifier1Id
 * @var string|null $classifier2Id
 * @var string|null $referenceCurrencyId
 * @var float|null $referenceExchangeRate
 * @var string|null $movementTypeId
 * @var string|null $movementSeries
 * @var string|null $movementNumber
 * @var float|null $accountAmountRate
 * @var float|null $ctaCreditOrDebitAmount
 */
final class InsertVoucherDetail extends AbstractModel
{
    public function __construct(
        public ?string $accountCode = null,
        public ?float $debit = null,
        public ?float $credit = null,
        public ?float $secondaryDebit = null,
        public ?float $secondaryCredit = null,
        public ?float $exchangeRate = null,
        public ?string $comment = null,
        public ?string $fileId = null,
        public ?string $documentType = null,
        public ?string $documentSeries = null,
        public ?float $documentNumber = null,
        public ?string $originDocumentType = null,
        public ?string $originDocumentSeries = null,
        public ?string $originDocumentNumber = null,
        public ?string $documentExpirationDate = null,
        public ?string $bussinessCenterId = null,
        public ?string $classifier1Id = null,
        public ?string $classifier2Id = null,
        public ?string $referenceCurrencyId = null,
        public ?float $referenceExchangeRate = null,
        public ?string $movementTypeId = null,
        public ?string $movementSeries = null,
        public ?string $movementNumber = null,
        public ?float $accountAmountRate = null,
        public ?float $ctaCreditOrDebitAmount = null,
    ) {
    }
}

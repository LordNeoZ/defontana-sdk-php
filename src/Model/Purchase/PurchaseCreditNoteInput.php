<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Purchase;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $accountingDate
 * @var int|null $canceledDocumentNumber
 * @var string|null $canceledDocumentType
 * @var string|null $documentEmissionDate
 * @var int|null $documentNumber
 * @var string|null $documentType
 * @var string|null $providerId
 * @var string|null $documentPlatformId
 */
final class PurchaseCreditNoteInput extends AbstractModel
{
    public function __construct(
        public ?string $accountingDate = null,
        public ?int $canceledDocumentNumber = null,
        public ?string $canceledDocumentType = null,
        public ?string $documentEmissionDate = null,
        public ?int $documentNumber = null,
        public ?string $documentType = null,
        public ?string $providerId = null,
        public ?string $documentPlatformId = null,
    ) {
    }
}

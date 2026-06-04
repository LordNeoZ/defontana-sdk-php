<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $creditNoteTypeId
 * @var int|null $creditNoteType
 * @var string|null $documentType
 * @var int|null $folio
 */
final class DocumentCreditNote extends AbstractModel
{
    public function __construct(
        public ?string $creditNoteTypeId = null,
        public ?int $creditNoteType = null,
        public ?string $documentType = null,
        public ?int $folio = null,
    ) {
    }
}

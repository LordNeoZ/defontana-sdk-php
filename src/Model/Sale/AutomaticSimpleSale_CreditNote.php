<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var int|null $creditNoteType
 * @var string|null $documentType
 * @var int|null $folio
 */
final class AutomaticSimpleSale_CreditNote extends AbstractModel
{
    public function __construct(
        public ?int $creditNoteType = null,
        public ?string $documentType = null,
        public ?int $folio = null,
    ) {
    }
}

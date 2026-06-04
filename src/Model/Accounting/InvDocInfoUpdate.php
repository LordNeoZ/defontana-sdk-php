<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Accounting;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $fiscalYear
 * @var int|null $folio
 * @var string|null $documentTypeId
 */
final class InvDocInfoUpdate extends AbstractModel
{
    public function __construct(
        public ?string $fiscalYear = null,
        public ?int $folio = null,
        public ?string $documentTypeId = null,
    ) {
    }
}

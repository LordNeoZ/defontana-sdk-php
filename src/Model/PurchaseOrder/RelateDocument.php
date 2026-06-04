<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\PurchaseOrder;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $documentTypeId
 * @var float|null $documentNumber
 */
final class RelateDocument extends AbstractModel
{
    public function __construct(
        public ?string $documentTypeId = null,
        public ?float $documentNumber = null,
    ) {
    }
}

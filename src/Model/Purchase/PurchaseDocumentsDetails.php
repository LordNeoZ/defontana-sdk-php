<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Purchase;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $documentTypeId
 * @var int|null $number
 */
final class PurchaseDocumentsDetails extends AbstractModel
{
    public function __construct(
        public ?string $documentTypeId = null,
        public ?int $number = null,
    ) {
    }
}

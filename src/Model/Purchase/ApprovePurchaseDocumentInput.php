<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Purchase;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $providerID
 * @var string|null $electronicCode
 * @var int|null $number
 * @var string|null $comment
 */
final class ApprovePurchaseDocumentInput extends AbstractModel
{
    public function __construct(
        public ?string $providerID = null,
        public ?string $electronicCode = null,
        public ?int $number = null,
        public ?string $comment = null,
    ) {
    }
}

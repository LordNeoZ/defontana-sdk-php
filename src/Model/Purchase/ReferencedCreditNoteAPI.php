<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Purchase;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var int|null $reason
 * @var string|null $comment
 */
final class ReferencedCreditNoteAPI extends AbstractModel
{
    public function __construct(
        public ?int $reason = null,
        public ?string $comment = null,
    ) {
    }
}

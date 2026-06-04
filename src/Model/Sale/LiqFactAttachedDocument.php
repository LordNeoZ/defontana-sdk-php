<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $documentTypeId
 * @var string|null $folio
 * @var string|null $comment
 * @var bool|null $isExempt
 */
final class LiqFactAttachedDocument extends AbstractModel
{
    public function __construct(
        public ?string $documentTypeId = null,
        public ?string $folio = null,
        public ?string $comment = null,
        public ?bool $isExempt = null,
    ) {
    }
}

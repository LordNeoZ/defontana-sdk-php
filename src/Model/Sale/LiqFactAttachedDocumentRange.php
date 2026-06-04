<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $documentTypeId
 * @var string|null $fromFolio
 * @var string|null $toFolio
 * @var string|null $comment
 * @var float|null $amount
 */
final class LiqFactAttachedDocumentRange extends AbstractModel
{
    public function __construct(
        public ?string $documentTypeId = null,
        public ?string $fromFolio = null,
        public ?string $toFolio = null,
        public ?string $comment = null,
        public ?float $amount = null,
    ) {
    }
}

<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $documentTypeId
 * @var int|null $firstFolio
 * @var string|null $message
 * @var string|null $errorMessage
 */
final class LogNewPDFInput extends AbstractModel
{
    public function __construct(
        public ?string $documentTypeId = null,
        public ?int $firstFolio = null,
        public ?string $message = null,
        public ?string $errorMessage = null,
    ) {
    }
}

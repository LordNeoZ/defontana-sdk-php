<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\PurchaseOrder;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var int|null $line
 * @var string|null $productId
 * @var float|null $quantity
 * @var float|null $total
 * @var string|null $conceptType
 * @var bool|null $isService
 * @var string|null $businessCenter
 * @var string|null $classifier01
 * @var string|null $classifier02
 * @var string|null $comment
 */
final class LegacyReceptionDocumentDetail extends AbstractModel
{
    public function __construct(
        public ?int $line = null,
        public ?string $productId = null,
        public ?float $quantity = null,
        public ?float $total = null,
        public ?string $conceptType = null,
        public ?bool $isService = null,
        public ?string $businessCenter = null,
        public ?string $classifier01 = null,
        public ?string $classifier02 = null,
        public ?string $comment = null,
    ) {
    }
}

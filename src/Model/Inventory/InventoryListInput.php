<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Inventory;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var int|null $itemsPerPage
 * @var int|null $pageNumber
 * @var string|null $documentName
 * @var int|null $documentNumber
 * @var string|null $startDate
 * @var string|null $finishDate
 */
final class InventoryListInput extends AbstractModel
{
    public function __construct(
        public ?int $itemsPerPage = null,
        public ?int $pageNumber = null,
        public ?string $documentName = null,
        public ?int $documentNumber = null,
        public ?string $startDate = null,
        public ?string $finishDate = null,
    ) {
    }
}

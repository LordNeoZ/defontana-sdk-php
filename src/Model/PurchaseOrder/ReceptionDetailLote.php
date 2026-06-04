<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\PurchaseOrder;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var float|null $amount
 * @var string|null $bacthNumber
 * @var string|null $expirationDate
 * @var bool|null $usesBatchList
 */
final class ReceptionDetailLote extends AbstractModel
{
    public function __construct(
        public ?float $amount = null,
        public ?string $bacthNumber = null,
        public ?string $expirationDate = null,
        public ?bool $usesBatchList = null,
    ) {
    }
}

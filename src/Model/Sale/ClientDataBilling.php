<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $sellerId
 * @var float|null $priceListId
 * @var string|null $shopId
 * @var string|null $paymentConditionId
 */
final class ClientDataBilling extends AbstractModel
{
    public function __construct(
        public ?string $sellerId = null,
        public ?float $priceListId = null,
        public ?string $shopId = null,
        public ?string $paymentConditionId = null,
    ) {
    }
}

<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\PurchaseOrder;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $documentType
 * @var string|null $providerType
 * @var string|null $paymentCondition
 * @var string|null $shopId
 */
final class Purchase extends AbstractModel
{
    public function __construct(
        public ?string $documentType = null,
        public ?string $providerType = null,
        public ?string $paymentCondition = null,
        public ?string $shopId = null,
    ) {
    }
}

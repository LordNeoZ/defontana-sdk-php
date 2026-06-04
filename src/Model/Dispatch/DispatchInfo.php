<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Dispatch;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $assetsType
 * @var string|null $dispatchType
 * @var string|null $transactionType
 * @var bool|null $isTransferDispatch
 */
final class DispatchInfo extends AbstractModel
{
    public function __construct(
        public ?string $assetsType = null,
        public ?string $dispatchType = null,
        public ?string $transactionType = null,
        public ?bool $isTransferDispatch = null,
    ) {
    }
}

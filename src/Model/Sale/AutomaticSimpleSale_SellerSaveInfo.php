<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $code
 * @var string|null $email
 * @var string|null $name
 * @var string|null $phone
 */
final class AutomaticSimpleSale_SellerSaveInfo extends AbstractModel
{
    public function __construct(
        public ?string $code = null,
        public ?string $email = null,
        public ?string $name = null,
        public ?string $phone = null,
    ) {
    }
}

<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $code
 * @var string|null $name
 * @var string|null $email
 * @var string|null $phone
 * @var string|null $role
 */
final class SellerinputData extends AbstractModel
{
    public function __construct(
        public ?string $code = null,
        public ?string $name = null,
        public ?string $email = null,
        public ?string $phone = null,
        public ?string $role = null,
    ) {
    }
}

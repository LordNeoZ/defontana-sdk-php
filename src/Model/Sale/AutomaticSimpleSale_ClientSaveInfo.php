<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $legalCode
 * @var string|null $name
 * @var string|null $address
 * @var string|null $district
 * @var string|null $email
 * @var string|null $business
 * @var string|null $rubroId
 * @var string|null $giro
 * @var string|null $city
 */
final class AutomaticSimpleSale_ClientSaveInfo extends AbstractModel
{
    public function __construct(
        public ?string $legalCode = null,
        public ?string $name = null,
        public ?string $address = null,
        public ?string $district = null,
        public ?string $email = null,
        public ?string $business = null,
        public ?string $rubroId = null,
        public ?string $giro = null,
        public ?string $city = null,
    ) {
    }
}

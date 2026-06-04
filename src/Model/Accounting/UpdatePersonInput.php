<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Accounting;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $fileId
 * @var string|null $name
 * @var string|null $apPaterno
 * @var string|null $apMaterno
 * @var string|null $address
 * @var string|null $district
 * @var string|null $city
 * @var string|null $state
 * @var string|null $country
 * @var string|null $email
 * @var string|null $phone
 * @var bool|null $activoPersona
 */
final class UpdatePersonInput extends AbstractModel
{
    public function __construct(
        public ?string $fileId = null,
        public ?string $name = null,
        public ?string $apPaterno = null,
        public ?string $apMaterno = null,
        public ?string $address = null,
        public ?string $district = null,
        public ?string $city = null,
        public ?string $state = null,
        public ?string $country = null,
        public ?string $email = null,
        public ?string $phone = null,
        public ?bool $activoPersona = null,
    ) {
    }
}

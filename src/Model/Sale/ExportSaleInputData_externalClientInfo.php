<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $fileID
 * @var string|null $name
 * @var string|null $address
 * @var string|null $city
 * @var string|null $district
 * @var string|null $giro
 * @var string|null $phone
 */
final class ExportSaleInputData_externalClientInfo extends AbstractModel
{
    public function __construct(
        public ?string $fileID = null,
        public ?string $name = null,
        public ?string $address = null,
        public ?string $city = null,
        public ?string $district = null,
        public ?string $giro = null,
        public ?string $phone = null,
    ) {
    }
}

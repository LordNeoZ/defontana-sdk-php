<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var float|null $maderaComunaRolOrigen
 * @var float|null $maderaManzanaRolOrigen
 * @var float|null $maderaPredioRolOrigen
 * @var string|null $maderaCodigoPlanCONAF
 * @var string|null $maderaLatitudOrigen
 * @var string|null $maderaLongitudOrigen
 * @var float|null $maderaSistemaReferencia
 */
final class SaleInputData_WoodManagementData extends AbstractModel
{
    public function __construct(
        public ?float $maderaComunaRolOrigen = null,
        public ?float $maderaManzanaRolOrigen = null,
        public ?float $maderaPredioRolOrigen = null,
        public ?string $maderaCodigoPlanCONAF = null,
        public ?string $maderaLatitudOrigen = null,
        public ?string $maderaLongitudOrigen = null,
        public ?float $maderaSistemaReferencia = null,
    ) {
    }
}

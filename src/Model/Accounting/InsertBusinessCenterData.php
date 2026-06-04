<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Accounting;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $idNegocio
 * @var string|null $descripcion
 * @var bool|null $imputable
 * @var bool|null $local
 * @var string|null $direccion
 * @var string|null $idElectronico
 * @var bool|null $activo
 */
final class InsertBusinessCenterData extends AbstractModel
{
    public function __construct(
        public ?string $idNegocio = null,
        public ?string $descripcion = null,
        public ?bool $imputable = null,
        public ?bool $local = null,
        public ?string $direccion = null,
        public ?string $idElectronico = null,
        public ?bool $activo = null,
    ) {
    }
}

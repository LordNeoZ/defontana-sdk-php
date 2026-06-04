<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var list<string>|null $code
 */
final class ProductObjectList extends AbstractModel
{
    public function __construct(
        public ?array $code = null,
    ) {
    }
}

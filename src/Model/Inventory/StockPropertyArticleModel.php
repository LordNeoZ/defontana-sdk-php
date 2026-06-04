<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Inventory;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var list<string>|null $values
 */
final class StockPropertyArticleModel extends AbstractModel
{
    public function __construct(
        public ?array $values = null,
    ) {
    }
}

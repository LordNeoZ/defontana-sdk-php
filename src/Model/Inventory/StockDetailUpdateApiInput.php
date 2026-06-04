<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Inventory;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $articleId
 * @var string|null $description
 * @var float|null $count
 * @var string|null $comment
 * @var float|null $price
 * @var string|null $serialPrefix
 * @var string|null $serialSufix
 * @var string|null $serialStart
 * @var list<string>|null $serials
 * @var list<\Defontana\Sdk\Model\Inventory\Batch>|null $lotes
 * @var \Defontana\Sdk\Model\Inventory\StockAnalysisModel|null $analysis
 */
final class StockDetailUpdateApiInput extends AbstractModel
{
    public function __construct(
        public ?string $articleId = null,
        public ?string $description = null,
        public ?float $count = null,
        public ?string $comment = null,
        public ?float $price = null,
        public ?string $serialPrefix = null,
        public ?string $serialSufix = null,
        public ?string $serialStart = null,
        public ?array $serials = null,
        public ?array $lotes = null,
        public ?\Defontana\Sdk\Model\Inventory\StockAnalysisModel $analysis = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            articleId: $data['articleId'] ?? null,
            description: $data['description'] ?? null,
            count: $data['count'] ?? null,
            comment: $data['comment'] ?? null,
            price: $data['price'] ?? null,
            serialPrefix: $data['serialPrefix'] ?? null,
            serialSufix: $data['serialSufix'] ?? null,
            serialStart: $data['serialStart'] ?? null,
            serials: $data['serials'] ?? null,
            lotes: isset($data['lotes']) && is_array($data['lotes']) ? array_map(static fn ($i) => is_array($i) ? Batch::fromArray($i) : $i, $data['lotes']) : null,
            analysis: isset($data['analysis']) && is_array($data['analysis']) ? StockAnalysisModel::fromArray($data['analysis']) : null,
        );
    }
}

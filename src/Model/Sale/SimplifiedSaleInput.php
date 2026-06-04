<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $electronicCode
 * @var int|null $firstFolio
 * @var string|null $externalDocumentID
 * @var \Defontana\Sdk\Model\Sale\SimplifiedSaleInput_DateInput|null $emissionDate
 * @var string|null $clientFile
 * @var string|null $district
 * @var list<\Defontana\Sdk\Model\Sale\SimplifiedSaleInput_DetailInput>|null $details
 * @var list<\Defontana\Sdk\Model\Sale\Modifiers>|null $ventaRecDesGlobal
 * @var string|null $gloss
 * @var bool|null $isTransferDocument
 */
final class SimplifiedSaleInput extends AbstractModel
{
    public function __construct(
        public ?string $electronicCode = null,
        public ?int $firstFolio = null,
        public ?string $externalDocumentID = null,
        public ?\Defontana\Sdk\Model\Sale\SimplifiedSaleInput_DateInput $emissionDate = null,
        public ?string $clientFile = null,
        public ?string $district = null,
        public ?array $details = null,
        public ?array $ventaRecDesGlobal = null,
        public ?string $gloss = null,
        public ?bool $isTransferDocument = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            electronicCode: $data['electronicCode'] ?? null,
            firstFolio: $data['firstFolio'] ?? null,
            externalDocumentID: $data['externalDocumentID'] ?? null,
            emissionDate: isset($data['emissionDate']) && is_array($data['emissionDate']) ? SimplifiedSaleInput_DateInput::fromArray($data['emissionDate']) : null,
            clientFile: $data['clientFile'] ?? null,
            district: $data['district'] ?? null,
            details: isset($data['details']) && is_array($data['details']) ? array_map(static fn ($i) => is_array($i) ? SimplifiedSaleInput_DetailInput::fromArray($i) : $i, $data['details']) : null,
            ventaRecDesGlobal: isset($data['ventaRecDesGlobal']) && is_array($data['ventaRecDesGlobal']) ? array_map(static fn ($i) => is_array($i) ? Modifiers::fromArray($i) : $i, $data['ventaRecDesGlobal']) : null,
            gloss: $data['gloss'] ?? null,
            isTransferDocument: $data['isTransferDocument'] ?? null,
        );
    }
}

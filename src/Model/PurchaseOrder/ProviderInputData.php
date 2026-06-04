<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\PurchaseOrder;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $legalCode
 * @var string|null $fileid
 * @var string|null $name
 * @var string|null $address
 * @var string|null $district
 * @var string|null $email
 * @var string|null $business
 * @var string|null $rubroId
 * @var string|null $giro
 * @var string|null $city
 * @var string|null $phone
 * @var \Defontana\Sdk\Model\PurchaseOrder\Purchase|null $purchase
 */
final class ProviderInputData extends AbstractModel
{
    public function __construct(
        public ?string $legalCode = null,
        public ?string $fileid = null,
        public ?string $name = null,
        public ?string $address = null,
        public ?string $district = null,
        public ?string $email = null,
        public ?string $business = null,
        public ?string $rubroId = null,
        public ?string $giro = null,
        public ?string $city = null,
        public ?string $phone = null,
        public ?\Defontana\Sdk\Model\PurchaseOrder\Purchase $purchase = null,
    ) {
    }
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            legalCode: $data['legalCode'] ?? null,
            fileid: $data['fileid'] ?? null,
            name: $data['name'] ?? null,
            address: $data['address'] ?? null,
            district: $data['district'] ?? null,
            email: $data['email'] ?? null,
            business: $data['business'] ?? null,
            rubroId: $data['rubroId'] ?? null,
            giro: $data['giro'] ?? null,
            city: $data['city'] ?? null,
            phone: $data['phone'] ?? null,
            purchase: isset($data['purchase']) && is_array($data['purchase']) ? Purchase::fromArray($data['purchase']) : null,
        );
    }
}

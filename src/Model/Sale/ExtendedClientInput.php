<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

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
 * @var list<\Defontana\Sdk\Model\Sale\ClientCustomFields>|null $customFields
 * @var string|null $fantasyname
 * @var float|null $maxDiscount
 * @var string|null $phone
 * @var string|null $country
 * @var string|null $region
 * @var \Defontana\Sdk\Model\Sale\ClientDataBilling|null $dataBilling
 */
final class ExtendedClientInput extends AbstractModel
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
        public ?array $customFields = null,
        public ?string $fantasyname = null,
        public ?float $maxDiscount = null,
        public ?string $phone = null,
        public ?string $country = null,
        public ?string $region = null,
        public ?\Defontana\Sdk\Model\Sale\ClientDataBilling $dataBilling = null,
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
            customFields: isset($data['customFields']) && is_array($data['customFields']) ? array_map(static fn ($i) => is_array($i) ? ClientCustomFields::fromArray($i) : $i, $data['customFields']) : null,
            fantasyname: $data['fantasyname'] ?? null,
            maxDiscount: $data['maxDiscount'] ?? null,
            phone: $data['phone'] ?? null,
            country: $data['country'] ?? null,
            region: $data['region'] ?? null,
            dataBilling: isset($data['dataBilling']) && is_array($data['dataBilling']) ? ClientDataBilling::fromArray($data['dataBilling']) : null,
        );
    }
}

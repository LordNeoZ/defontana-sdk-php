<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Sale;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var string|null $fileID
 * @var float|null $contactId
 * @var string|null $contactName
 * @var string|null $contactAddress
 * @var string|null $contactDistrict
 * @var string|null $contactCity
 * @var string|null $contactState
 * @var string|null $contactCountry
 * @var string|null $contactPhone
 * @var string|null $contactFax
 * @var string|null $contactEmail
 * @var string|null $contactPosition
 * @var string|null $contactArea
 * @var string|null $contactZip
 * @var string|null $contactPO
 * @var list<float>|null $contactAttributes
 */
final class ContactUpdateData extends AbstractModel
{
    public function __construct(
        public ?string $fileID = null,
        public ?float $contactId = null,
        public ?string $contactName = null,
        public ?string $contactAddress = null,
        public ?string $contactDistrict = null,
        public ?string $contactCity = null,
        public ?string $contactState = null,
        public ?string $contactCountry = null,
        public ?string $contactPhone = null,
        public ?string $contactFax = null,
        public ?string $contactEmail = null,
        public ?string $contactPosition = null,
        public ?string $contactArea = null,
        public ?string $contactZip = null,
        public ?string $contactPO = null,
        public ?array $contactAttributes = null,
    ) {
    }
}

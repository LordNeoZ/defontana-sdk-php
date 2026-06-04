<?php

declare(strict_types=1);

namespace Defontana\Sdk\Model\Payment;

use Defontana\Sdk\Model\AbstractModel;

/**
 * @var float|null $total
 * @var string|null $externalID
 * @var string|null $email
 * @var string|null $legalCode
 * @var string|null $name
 * @var string|null $surname
 * @var string|null $phoneNumber
 * @var string|null $description
 * @var string|null $returnUrl
 * @var string|null $webhookUrl
 */
final class PaymentCreateInput extends AbstractModel
{
    public function __construct(
        public ?float $total = null,
        public ?string $externalID = null,
        public ?string $email = null,
        public ?string $legalCode = null,
        public ?string $name = null,
        public ?string $surname = null,
        public ?string $phoneNumber = null,
        public ?string $description = null,
        public ?string $returnUrl = null,
        public ?string $webhookUrl = null,
    ) {
    }
}

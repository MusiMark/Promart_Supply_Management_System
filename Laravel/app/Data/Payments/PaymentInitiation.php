<?php

namespace App\Data\Payments;

final readonly class PaymentInitiation
{
    public function __construct(
        public string $providerReference,
        public ?string $redirectUrl = null,
        public ?string $customerMessage = null,
    ) {
    }
}

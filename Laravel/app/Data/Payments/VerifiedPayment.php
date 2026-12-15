<?php

namespace App\Data\Payments;

use App\Enums\PaymentStatus;

final readonly class VerifiedPayment
{
    public function __construct(
        public string $providerReference,
        public PaymentStatus $status,
        public string $amount,
        public string $currency,
    ) {
    }
}

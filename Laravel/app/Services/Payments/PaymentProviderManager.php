<?php

namespace App\Services\Payments;

use App\Contracts\Payments\PaymentProvider;
use RuntimeException;

class PaymentProviderManager
{
    public function driver(?string $name = null): PaymentProvider
    {
        $name ??= config('payments.default');
        $providerClass = $name ? config("payments.providers.{$name}") : null;

        if (
            ! is_string($providerClass)
            || ! is_a($providerClass, PaymentProvider::class, true)
        ) {
            throw new RuntimeException('No valid payment provider is configured.');
        }

        return app($providerClass);
    }
}

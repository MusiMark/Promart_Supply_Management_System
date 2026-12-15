<?php

namespace App\Contracts\Payments;

use App\Data\Payments\PaymentInitiation;
use App\Data\Payments\VerifiedPayment;
use App\Models\Order;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;

interface PaymentProvider
{
    public function initiate(
        Order $order,
        ?PaymentMethod $method,
        string $idempotencyKey,
    ): PaymentInitiation;

    public function verifyWebhook(Request $request): VerifiedPayment;
}

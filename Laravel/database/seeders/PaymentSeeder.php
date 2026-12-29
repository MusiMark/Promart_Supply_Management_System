<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use App\Models\PaymentPreference;
use App\Models\PaymentTransaction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    // 'phone_encrypted' => $method['phone']
    //                         ? Crypt::encryptString($method['phone'])
    //                         : null,

    }
    // public function run(): void
    // {
    //     //Read and execute the SQL file
    //     // $path = database_path('payments-demo.sql');
    //     // $sql = File::get($path);

    //     // DB::unprepared($sql);
    
    //     $customerId = 'CUS-QQR68SW5';

    //     $orderIds = [
    //         'ORD-IWNYROEA',
    //         'ORD-09PUDSLD',
    //         'ORD-UOY76ZPL',
    //         'ORD-DDZ09VYC',
    //         'ORD-NFG7IGZR'
    //     ];


    //     DB::transaction(function () use ($customerId, $orderIds) {

    //         /*
    //         |--------------------------------------------------------------------------
    //         | 1. Saved Payment Methods
    //         |--------------------------------------------------------------------------
    //         */

    //         $methods = [
    //             [
    //                 'type' => 'mobile_money',
    //                 'provider' => 'mtn_momo_ug',
    //                 'provider_method_ref' => 'SANDBOX-MTN-001',
    //                 'phone' => '+256771234567',
    //                 'brand' => null,
    //                 'last_four' => null,
    //                 'nickname' => 'MTN Mobile Money',
    //                 'status' => 'active',
    //             ],
    //             [
    //                 'type' => 'mobile_money',
    //                 'provider' => 'airtel_money_ug',
    //                 'provider_method_ref' => 'SANDBOX-AIRTEL-002',
    //                 'phone' => '+256751234567',
    //                 'brand' => null,
    //                 'last_four' => null,
    //                 'nickname' => 'Airtel Money',
    //                 'status' => 'active',
    //             ],
    //             [
    //                 'type' => 'card',
    //                 'provider' => 'pesapal',
    //                 'provider_method_ref' => 'SANDBOX-CARD-003',
    //                 'phone' => null,
    //                 'brand' => 'Visa',
    //                 'last_four' => '4242',
    //                 'nickname' => 'Personal Visa Card',
    //                 'status' => 'active',
    //             ],
    //             [
    //                 'type' => 'card',
    //                 'provider' => 'pesapal',
    //                 'provider_method_ref' => 'SANDBOX-CARD-004',
    //                 'phone' => null,
    //                 'brand' => 'Mastercard',
    //                 'last_four' => '5555',
    //                 'nickname' => 'Backup Mastercard',
    //                 'status' => 'disabled',
    //             ],
    //         ];

    //         $paymentMethods = [];

    //         foreach ($methods as $index => $method) {

    //              $paymentMethod = PaymentMethod::firstOrCreate(
    //                 [
    //                     'user_id' => $customerId,
    //                     'provider_method_ref' => $method['provider_method_ref'],
    //                 ],
    //                 [
    //                     'type' => $method['type'],
    //                     'provider' => $method['provider'],
    //                     'brand' => $method['brand'],
    //                     'last_four' => $method['last_four'],
    //                     'phone_encrypted' => $method['phone'],
    //                     'account_holder_name' => 'John Doe',
    //                     'expiry_month' => $method['type'] === 'card' ? 12 : null,
    //                     'expiry_year' => $method['type'] === 'card' ? 2028 : null,
    //                     'nickname' => $method['nickname'],
    //                     'status' => $method['status'],
    //                     'verified_at' => $method['status'] === 'active'
    //                         ? now()
    //                         : null,
    //                 ]
    //             );

    //             $paymentMethods[$index] = $paymentMethod;
    //         }

    //         /*
    //         |--------------------------------------------------------------------------
    //         | 2. Payment Transactions
    //         |--------------------------------------------------------------------------
    //         */

    //         $transactions = [
    //             [
    //                 'order_id' => $orderIds[0],
    //                 'payment_method_id' => $paymentMethods[0]->id,
    //                 'provider' => 'mtn_momo_ug',
    //                 'provider_reference' => 'MTN-REF-001',
    //                 'method_type' => 'mobile_money',
    //                 'amount' => 150000,
    //                 'status' => 'succeeded',
    //                 'metadata' => [
    //                     'network' => 'MTN',
    //                     'country' => 'UG',
    //                     'channel' => 'mobile_money',
    //                     'phone' => '+25677****567',
    //                 ],
    //             ],
    //             [
    //                 'order_id' => $orderIds[1],
    //                 'payment_method_id' => $paymentMethods[1]->id,
    //                 'provider' => 'airtel_money_ug',
    //                 'provider_reference' => 'AIRTEL-REF-002',
    //                 'method_type' => 'mobile_money',
    //                 'amount' => 85000,
    //                 'status' => 'succeeded',
    //                 'metadata' => [
    //                     'network' => 'AIRTEL',
    //                     'country' => 'UG',
    //                     'channel' => 'mobile_money',
    //                     'phone' => '+25675****567',
    //                 ],
    //             ],
    //             [
    //                 'id' => 'TXN-003-X2Z2325T',
    //                 'order_id' => $orderIds[2],
    //                 'payment_method_id' => $paymentMethods[2]->id,
    //                 'provider' => 'pesapal',
    //                 'provider_reference' => 'PESAPAL-REF-003',
    //                 'method_type' => 'card',
    //                 'amount' => 250000,
    //                 'status' => 'pending',
    //                 'metadata' => [
    //                     'card_brand' => 'Visa',
    //                     'country' => 'UG',
    //                     'channel' => 'card',
    //                 ],
    //             ],
    //             [
    //                 'id' => 'TXN-004-X2Z2325T',
    //                 'order_id' => $orderIds[3],
    //                 'payment_method_id' => $paymentMethods[3]->id,
    //                 'provider' => 'pesapal',
    //                 'provider_reference' => 'PESAPAL-REF-004',
    //                 'method_type' => 'card',
    //                 'amount' => 120000,
    //                 'status' => 'failed',
    //                 'metadata' => [
    //                     'card_brand' => 'Visa',
    //                     'country' => 'UG',
    //                     'failure_reason' => 'Payment declined',
    //                 ],
    //             ],
    //         ];

    //         foreach ($transactions as $transaction) {

    //             PaymentTransaction::updateOrCreate(
    //                 [
    //                     'provider' => $transaction['provider'],
    //                     'provider_reference' => $transaction['provider_reference'],
    //                 ],
    //                 [
    //                     'order_id' => $transaction['order_id'],
    //                     'user_id' => $customerId,
    //                     'payment_method_id' => $transaction['payment_method_id'],
    //                     'provider' => $transaction['provider'],
    //                     'method_type' => $transaction['method_type'],
    //                     'amount' => $transaction['amount'],
    //                     'currency' => 'UGX',
    //                     'status' => $transaction['status'],
    //                     'paid_at' => $transaction['status'] === 'succeeded'
    //                         ? now()
    //                         : null,
    //                     'metadata' => $transaction['metadata'],
    //                 ]
    //             );
    //         }

    //         /*
    //         |--------------------------------------------------------------------------
    //         | 3. Customer Payment Preferences
    //         |--------------------------------------------------------------------------
    //         */

    //         PaymentPreference::updateOrCreate(
    //             ['user_id' => $customerId],
    //             [
    //                 'default_method_type' => 'saved_method',
    //                 'default_payment_method_id' => $paymentMethods[0]->id,
    //                 'cash_on_delivery_enabled' => true,
    //             ]
    //         );
    //     });
    // }
}


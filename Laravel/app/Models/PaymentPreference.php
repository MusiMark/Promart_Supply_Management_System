<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentPreference extends Model
{
    protected $table = 'customer_payment_preferences';
    protected $primaryKey = 'user_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'default_method_type',
        'default_payment_method_id',
        'cash_on_delivery_enabled',
    ];

    protected $casts = [
        'cash_on_delivery_enabled' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function defaultPaymentMethod(): BelongsTo
    {
        return $this->belongsTo(
            PaymentMethod::class,
            'default_payment_method_id',
            'id'
        );
    }
}
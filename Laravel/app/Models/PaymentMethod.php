<?php

namespace App\Models;

use App\Functions\Randomizer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaymentMethod extends Model
{
    protected $table = 'customer_payment_methods';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'type',
        'provider',
        'brand',
        'last_four',
        'phone_encrypted',
        'account_holder_name',
        'expiry_month',
        'expiry_year',
        'nickname',
        'status',
        'verified_at',
    ];

    protected $hidden = [
        'provider_method_ref',
        'phone_encrypted',
    ];

    protected $casts = [
        'phone_encrypted' => 'encrypted',
        'expiry_month' => 'integer',
        'expiry_year' => 'integer',
        'verified_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (PaymentMethod $method) {
            if (empty($method->id)) {
                $method->id = Randomizer::generateID('PMT');
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class, 'payment_method_id', 'id');
    }

    public function defaultForPreferences(): HasMany
    {
        return $this->hasMany(PaymentPreference::class, 'default_payment_method_id', 'id');
    }
}
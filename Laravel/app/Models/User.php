<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use AddressInfo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Functions\Randomizer;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $keyType = 'string';       
    public $incrementing = false;  

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (User $user) {
            if (empty($user->id)) {
                $user->id = Randomizer::generateID('CUS');
            }
        });
    }

    protected function getInitialsAttribute(): string
    {
        return collect(explode(' ', $this->name))
        ->filter()
        ->map(fn($name) => strtoupper(substr($name, 0, 1)))
        ->take(2)
        ->implode('');
    }

    public function dashboardRoute(): string
    {
        return match ($this->role) {
            'admin' => route('admin'),
            'seller' => route('seller'),
            default => route('home'),
        };
    }

    /**
     * Customer helper functions
     *
     */
    public function customer()
    {
        return $this->hasOne(Customer::class, 'id', 'id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'user_id', 'id');
    }

    public function addresses()
    {
        return $this->hasMany(Address::class, 'user_id', 'id');
    }
    
    public function paymentMethods(): HasMany
    {
        return $this->hasMany(PaymentMethod::class, 'user_id', 'id');
    }

    public function paymentPreference(): HasOne
    {
        return $this->hasOne(PaymentPreference::class, 'user_id', 'id');
    }

    public function paymentTransactions(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class, 'user_id', 'id');
    }    
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Functions\Randomizer;

class Address extends Model
{
    protected $table = 'address';
    public $incrementing = false;
    protected $keyType = 'string';

     protected $fillable = [
        'id',
        'user_id',
        'label',
        'address',
        'city',
        'region',
        'country',
        'zipcode',
    ];

    protected static function booted(): void
    {
        static::creating(function (Address $address) {
            if (empty($address->id)) {
                $address->id = Randomizer::generateID('ADR');
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model{

    protected $table = 'customers';
    protected $primaryKey = 'id';
    public $incrementing = false;              
    protected $keyType = 'string'; 

    protected $fillable = [
        'id',
        'phone',
        'date_of_birth',
        'primary_address_id',
        'bio',
        'gender',
        'age_group',
        'income_bracket',
        'purchase_frequency',
        'shopping_preferences'
    ];

    protected $casts = [
        'date_of_birth' => 'date:Y-m-d',
        'shopping_preferences' => 'array',
    ];


    public function user() {
        return $this->belongsTo(User::class, 'id', 'id');
    }

    public function primaryAddress() {
        return $this->belongsTo(Address::class, 'primary_address_id', 'id');
    }
}

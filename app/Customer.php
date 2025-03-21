<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['fullName', 'emailAddress', 'phoneNumber', 'gender', 'dateOfBirth', 'address1', 'city', 'countryCode', 'state', 'postcode', 'weight', 'height', 'client_id'];

    public function getFillable()
    {
        return $this->fillable;
    }

    public function jumps()
    {
        return $this->hasMany('App\Jump');
    }

    public function merch()
    {
        return $this->belongsToMany('App\Merch', 'bills')->withPivot('paymentMethod', 'paymentStatus', 'price', 'notes')->withTimestamps();
    }
}

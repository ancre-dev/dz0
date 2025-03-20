<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Merch extends Model
{
    //
    protected $fillable = ['name', 'price', 'm_l', 'colour', 'size', 'qty', 'category'];

    public function client()
    {
        return $this->belongsTo('App\Client', 'client_id');
    }

    public function customers()
    {
        return $this->belongsToMany('App\Customer', 'bills')->withPivot('paymentMethod', 'paymentStatus', 'price', 'notes')->withTimestamps();
    }
}

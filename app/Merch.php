<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Merch extends Model
{
    //
    protected $fillable = ['name', 'price','m_l','colour','size','qty','category'];

     public function customers()
    {
        return $this->belongsToMany('App\Customer','bills');
    }
}

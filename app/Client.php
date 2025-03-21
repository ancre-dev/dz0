<?php

namespace App;

use GoldSpecDigital\LaravelEloquentUUID\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = ['company', 'apiKey', 'timezone', 'settings'];

    public function products()
    {
        return $this->hasMany('App\Product');
    }

    public function merch()
    {
        return $this->hasMany('App\Merch');
    }
}

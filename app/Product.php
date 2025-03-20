<?php

namespace App;

// use GoldSpecDigital\LaravelEloquentUUID\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'productId', 'productCode', 'code', 'price', 'client_id'];

    public function client()
    {
        return $this->belongsTo('App\Client', 'client_id');
    }
}

<?php

namespace App\Models;

use GoldSpecDigital\LaravelEloquentUUID\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name','description','productId','productCode','price'];

    public function client()
	{
		return $this->belongsTo('App\Client','client_id');
	}
}

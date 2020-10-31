<?php

namespace App\Models;

//use Illuminate\Database\Eloquent\Model;
use GoldSpecDigital\LaravelEloquentUUID\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = ['company','uuid','apiKey'];

     public function products()
	{
	    return $this->hasMany('Product');
	}
}

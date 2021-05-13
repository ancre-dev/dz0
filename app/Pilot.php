<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Pilot extends Model
{
    protected $fillable = ['name', 'weight','status'];


    public function flights()
	{
	    return $this->hasMany('App\Flight');
	}

    
}

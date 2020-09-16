<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Merch extends Model
{
    //
    protected $fillable = ['name', 'price','m_l','colour','size','qty'];

    public function jumps()
	{
	    return $this->belongsToMany('AppJump');
	}
}

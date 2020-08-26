<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Instructor extends Model
{
    protected $fillable = ['name', 'weight'];

    public function jumps()
	{
	    return $this->hasMany('Jump');
	}
}

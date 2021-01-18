<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Plain extends Model
{

	protected $fillable = ['name','spots'];
    
  public function aircraft_log()
	{
	    return $this->hasMany('AircraftLogs');
	}
}

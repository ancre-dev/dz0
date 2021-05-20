<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Component extends Model
{
    protected $fillable = ["name", "component_type_id","type", "SN", "madeDate", "jumpNumCheck","jumps","jumpsLeft", "interval", "intervalType","description","status","lastInspectionDate","lastCheckNotes","nextInspectionDate"];


	public function rigs()
    {
        return $this->belongsToMany('App\Rig')->withTimestamps();
    }


	public function component_type()
	{
		return $this->belongsTo('App\ComponentType','component_type_id');
	}

	public function component_logs()
	{
	    return $this->hasMany('App\ComponentLogs');
	}


}

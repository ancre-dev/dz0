<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Component extends Model
{
    protected $fillable = ["name", "component_type_id","type", "SN", "madeDate", "jumpNumCheck", "interval", "intervalType","description","status","lastInspectionDate","nextInspectionDate","rig_id"];


	public function rig()
	{
		return $this->belongsTo('App\Rig');
	}


	public function component_type()
	{
		return $this->belongsTo('App\ComponentType','component_type_id');
	}


}

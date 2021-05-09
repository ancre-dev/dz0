<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Rig extends Model
{

	// ['Main Parachute', 'Reserve Parachute', 'AAD', 'Main Lineset', 'D Bag', 'Drogue', 'Kill line', 'Drogue Bridle upper', 'Drogue Bridle lower', 'Closing loop', 'Risers', 'Toggles', 'reserve handle', 'cutaway handle', 'Freebag', 'Reserve Pilot Chute', 'Slider', 'Disk', 'Disk Cover', 'Recoil ripcord', 'Skyhook']
	
    protected $fillable = ["name","status","client_id"];




    public function components()
	{
	    return $this->belongsToMany('App\Component');
	}

	public function packing_jobs()
	{
	    return $this->hasMany('App\PackingJob');
	}

	// public function reserveParachute()
	// {
	//     return $this->hasOne('App\Component',"reserveParachute_id");
	// }

	// public function AAD()
	// {
	//     return $this->hasOne('App\Component',"AAD_id");
	
}

<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PackingJob extends Model
{
    protected $fillable = ['jobs','cutaways','discrepancy','packDate','reason'];

    public function rigs()
	{
		return $this->belongsToMany('App\Rig','packs')->withPivot('jobs','cutaways')->withTimestamps();
	}





}

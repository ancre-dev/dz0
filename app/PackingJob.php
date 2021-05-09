<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PackingJob extends Model
{
    $fillable = ['jobs','cutaways','discrepancy','packDate','reason','rig_id'];

    public function rig()
	{
		return $this->belongsTo('App\Rig','rig_id'); 
	}
}

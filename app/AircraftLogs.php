<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AircraftLogs extends Model
{
    protected $fillable = ['plain_id', 'hobbs', 'tachtime', 'oil', 'fuel', 'squacks', 'client_id'];
    

    public function plain()
	{
		return $this->belongsTo('App\Plain','plain_id'); 
	}

}

<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Load extends Model
{
    protected $fillable = ['number', 'status', 'booked_time', 'departed_time', 'land_time', 'total_weight', 'canopies', 'notes', 'plain_id', 'pilot_id'];

    protected $table = 'loads';

    // public function plain()
    // {
    // 	return $this->belongsTo('App\Plain','plain_id');
    // }

    // public function pilot()
    // {
    // 	return $this->belongsTo('App\Pilot','pilot_id');
    // }

    public function jumps()
    {
        return $this->hasMany('Jump');
    }
}

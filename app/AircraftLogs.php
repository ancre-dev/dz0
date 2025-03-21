<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AircraftLogs extends Model
{
    protected $fillable = ['loadDate', 'plain_id', 'hobbs', 'tachtime', 'oil', 'fuel', 'squawks', 'client_id'];

    public function plain()
    {
        return $this->belongsTo('App\Plain', 'plain_id');
    }
}

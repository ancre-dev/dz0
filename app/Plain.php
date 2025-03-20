<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Plain extends Model
{
    protected $fillable = ['name', 'spots', 'status', 'description'];

    public function aircraft_logs()
    {
        return $this->hasMany('AircraftLogs');
    }
}

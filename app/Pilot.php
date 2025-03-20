<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Pilot extends Model
{
    protected $fillable = ['name', 'weight', 'status', 'user_id'];

    public function flights()
    {
        return $this->hasMany('App\Flight');
    }

    public function user()
    {

        return $this->belongsTo('App\User');
    }
}

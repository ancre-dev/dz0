<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    protected $fillable = ['name', 'email', 'commission', 'prepaid'];

    public function jumps()
    {
        return $this->hasMany('Jump');
    }
}

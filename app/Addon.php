<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Addon extends Model
{
    protected $fillable = ['name', 'price'];

    public function jumps()
    {
        return $this->hasMany('Jump');
    }
}

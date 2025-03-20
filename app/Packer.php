<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Packer extends Model
{
    protected $fillable = ['name', 'status', 'user_id'];
    // protected $with = ['packs'];

    public function packs()
    {

        return $this->hasMany('App\Pack');
    }

    public function user()
    {

        return $this->belongsTo('App\User');
    }
}

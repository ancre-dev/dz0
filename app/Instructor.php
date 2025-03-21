<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Instructor extends Model
{
    protected $fillable = ['name', 'weight', 'status', 'user_id'];

    public function jumps()
    {
        return $this->hasMany('Jump');
    }

    public function user()
    {

        return $this->belongsTo('App\User');
    }
}

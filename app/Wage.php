<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Wage extends Model
{
    protected $fillable = ["task_id","wage_id"];

    public function tasks()
    {
        return $this->belongsToMany('App\Task','task_wage')->withTimestamps();
    }

    public function user()
    {
        return $this->belongsTo('App\User','user_id');
    }
}

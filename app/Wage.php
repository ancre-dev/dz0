<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Wage extends Model
{
    protected $fillable = ['amount_owed', 'break', 'end_time', 'notworking', 'start_time', 'user_id', 'workDate', 'hrs', 'other'];

    public function tasks()
    {
        return $this->belongsToMany('App\Task', 'task_wage')->withTimestamps();
    }

    public function user()
    {
        return $this->belongsTo('App\User', 'user_id');
    }
}

<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Wage extends Model
{
    protected $fillable = ['amount_owed', 'amount_paid', 'break', 'detail', 'end_time', 'jumps', 'notworking', 'over_under', 'packs', 'start_time', 'user_id', 'wc1', 'wc2', 'workDate','hrs','other','flights'];

    public function tasks()
    {
        return $this->belongsToMany('App\Task','task_wage')->withTimestamps();
    }

    public function user()
    {
        return $this->belongsTo('App\User','user_id');
    }
}

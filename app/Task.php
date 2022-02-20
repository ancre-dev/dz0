<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ["name","type","status"];

    
    public function user()
    {
        return $this->belongsToMany('App\User','task_user')->withPivot('price');
    }   


    public function wage()
    {
        return $this->belongsToMany('App\Wage','task_wage')->withTimestamps();
    }


}

<?php

namespace App;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Silber\Bouncer\Database\HasRolesAndAbilities;

class User extends Authenticatable
{
    use Notifiable;
    use HasRolesAndAbilities;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password','client_id','status'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function instructor() {
        return $this->hasOne('App\Instructor');
    }

    public function pilot() {
        return $this->hasOne('App\Pilot');
    }

    public function packer() {
        return $this->hasOne('App\Packer');
    }


    public function tasks()
    {
        return $this->belongsToMany('App\Task','task_user')->withPivot('price');
    }


    public function wages()
    {
        return $this->hasMany('App\Wage','task_wage');
    }

    public function wages_reports()
    {
        return $this->hasMany('App\Wage\WagesReport','wages_reports');
    }
}

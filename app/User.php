<?php

namespace App;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Silber\Bouncer\Database\HasRolesAndAbilities;

class User extends Authenticatable
{
    use HasRolesAndAbilities;
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password', 'status', 'hourly_rate',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    public function instructor()
    {
        return $this->hasOne('App\Instructor');
    }

    public function pilot()
    {
        return $this->hasOne('App\Pilot');
    }

    public function packer()
    {
        return $this->hasOne('App\Packer');
    }

    public function tasks()
    {
        return $this->belongsToMany('App\Task')->withPivot('price');
    }

    public function wages()
    {
        return $this->hasMany('App\Wage');
    }

    public function wages_reports()
    {
        return $this->hasMany('App\Models\WagesReport');
    }
    /**
     * The attributes that should be cast to native types.
     *
     * @return array
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
        ];
    }
}

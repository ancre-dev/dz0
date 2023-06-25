<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class actionsLog extends Model
{
    //use HasFactory;
    protected $fillable = ['action'];

    public function user()
    {
        return $this->belongsTo('App\User','user_id');
        
    }
}

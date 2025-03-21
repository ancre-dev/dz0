<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Resource extends Model
{
    protected $fillable = ['name', 'unit', 'qty', 'category'];

    public function client()
    {
        return $this->belongsTo('App\Client', 'client_id');
    }

    public function resource_logs()
    {
        return $this->hasMany('ResourceLogs');
    }
}

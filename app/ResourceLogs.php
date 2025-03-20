<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ResourceLogs extends Model
{
    protected $fillable = ['checkDate', 'resource_id', 'qty'];

    public function resource()
    {
        return $this->belongsTo('App\Resource', 'resource_id');
    }
}

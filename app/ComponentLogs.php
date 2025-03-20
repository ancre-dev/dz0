<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ComponentLogs extends Model
{
    protected $fillable = ['checkDate', 'component_id', 'notes'];

    public function component()
    {
        return $this->belongsTo('App\Component', 'component_id');
    }
}

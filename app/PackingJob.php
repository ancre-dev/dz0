<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PackingJob extends Model
{
    protected $fillable = ['jobs', 'completeJumps', 'discrepancy', 'packDate', 'reason'];

    public function packs()
    {
        return $this->belongsToMany('App\Pack')->withTimestamps();
    }
}

<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Pack extends Model
{
    protected $fillable = ['jobs', 'cutaways', 'packDate', 'packer_id', 'rig_id'];

    protected $with = ['rig'];

    public function packer()
    {

        return $this->belongsTo('App\Packer');

    }

    public function rig()
    {

        return $this->belongsTo('App\Rig');
    }

    public function packing_jobs()
    {
        return $this->belongsToMany('App\PackingJob');
    }
}

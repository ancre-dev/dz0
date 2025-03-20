<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ComponentType extends Model
{
    protected $fillable = ['name', 'fieldName'];

    public function components()
    {
        return $this->hasMany('App\Component');
    }
}

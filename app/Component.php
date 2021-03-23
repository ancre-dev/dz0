<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Component extends Model
{
    protected $fillable = ["name", "type", "SN", "madeDate", "jumpNumCheck", "interval", "intervalType","description","sratus"];



}

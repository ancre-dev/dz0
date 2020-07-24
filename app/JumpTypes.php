<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class JumpTypes extends Model
{
    protected $fillable = ['name', 'price', 'eventId'];
}

<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Jump extends Model
{
    protected $fillable = ['status', 'overweight', 'discount', 'price', 'customer_id', 'instructor_id', 'agent_id', 'jump_type_id', 'payment_type_id', 'transport_id'];
}

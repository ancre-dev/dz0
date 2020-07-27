<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Jump extends Model
{
    //protected $fillable = ['status', 'overweight', 'discount', 'price', 'customer_id', 'instructor_id', 'agent_id', 'jump_type_id', 'payment_type_id', 'transport_id'];

    protected $fillable = ['status', 'startTime', 'customer_id'];


 //   public function agent()
	// {
	// 	return $this->belongsTo('App\Agent','agent_id');
	// }

	
	// public function instructor()
	// {
	// 	return $this->belongsTo('App\Instructor','instructor_id');
	// }


	public function customer()
	{
		return $this->belongsTo('App\Customer');
	}

	
// 	public function jumpType()
// 	{
// 		return $this->belongsTo('App\JumpType','jumpType_id');
// }
}
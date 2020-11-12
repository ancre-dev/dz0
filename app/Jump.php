<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Jump extends Model
{
	protected $fillable = ['status', 'overweight', 'discount', 'startTime', 'productId', 'productName', 'code', 'price', 'bookingNumber', 'customer_id', 'instructor_id', 'agent_id', 'flight_id', 'tips', 'paymentMethod', 'transport','notes', 'creationAgent', 'transportStatus','client_id'];

	protected $cast = ['instructor_id' => 'integer'];



   public function agent()
	{
		return $this->belongsTo('App\Agent','agent_id');
	}

	
	public function instructor()
	{
		return $this->belongsTo('App\Instructor','instructor_id');
	}


	public function customer()
	{
		return $this->belongsTo('App\Customer','customer_id');
	}

	// public function addon()
	// {
	// 	return $this->belongsTo('App\Addon','addon_id');
	// }


	// public function merch()
	// {
	// 	return $this->belongsToMany('App\Merch');
	// }


	public function flight() {
		return $this->belongsTo('App\Load','flight_id');
	}

	

}
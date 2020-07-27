<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    //protected $fillable = ['name', 'emailAddress', 'phoneNumber', 'streetAddress', 'dateOfBirth', 'weight', 'typeOfID'];
    protected $fillable = ['emailAddress'];


	public function jumps()
	{
	    return $this->hasMany('App\Jump');
	}

}

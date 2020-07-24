<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['name', 'emailAddress', 'phoneNumbers', 'streetAddress', 'dateOfBirth', 'weight', 'typeOfID'];


	public function jumps()
	{
	    return $this->hasMany('Jump');
	}

}

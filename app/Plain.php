<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Plain extends Model
{

	protected $fillable = ['name','spots'];
    
 //     public function loads()
	// {
	//     return $this->hasMany('Load');
	// }
}

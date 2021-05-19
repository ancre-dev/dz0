<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Packer extends Model
{
 		protected $fillable = ['name','status'];
 		//protected $with = ['packs'];



 		public function packs() {

 			return $this->hasMany('App\Pack');
 		}
}

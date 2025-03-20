<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WagesReport extends Model
{
    use HasFactory;

    protected $fillable = ['amount_owed', 'amount_paid',  'detail', 'jumps',  'over_under', 'packs', 'user_id', 'wc1', 'wc2', 'tips', 'staff_tips', 'startDate', 'endDate', 'hrs', 'flights'];

    public function user()
    {
        return $this->belongsTo('App\User', 'user_id');
    }
}

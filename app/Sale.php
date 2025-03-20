<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = ['ccSales', 'ccTerminal', 'ccDiscrepancy', 'ccNotes', 'ones', 'fives', 'tens', 'twenties', 'fifties', 'hundreds', 'cashOnHand', 'cashStart', 'cashTomoStart', 'report', 'cashSales', 'cashDiscrepancy', 'cashNotes', 'deposited', 'client_id', 'saleDate', 'banked'];

    public function client()
    {
        return $this->belongsTo('App\Client', 'client_id');
    }
}

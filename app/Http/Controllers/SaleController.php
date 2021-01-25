<?php

namespace App\Http\Controllers;

use App\Customer;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($date)
    {

        $filter_date = $date && $date != 'today'  ? $date : date('Y-m-d');
        
        $totalSalesQ = "SELECT SUM( IF(paymentMethod = 'CC', `price`,0)) as ccSales, 
        SUM( IF(paymentMethod = 'prepaid', `price`,0)) as prepaidSales,
        SUM( IF(paymentMethod = 'Cash', `price`,0)) as cashSales
        FROM `bills` 
        WHERE DATE(created_at) = '".$filter_date."' AND paymentStatus = 'paid'";


        $dailyJumpsCountQ = "SELECT SUM(IF(status = -1, 1, 0)) as 'TakenOffandCancelled',
    SUM(IF(status = 0, 1, 0)) as 'Cancelled',
    SUM(IF(status >= 1 && status < 4, 1, 0)) as 'Incomplete',
    SUM(IF(status = 4, 1, 0)) as 'Complete'
        FROM `jumps` j
        WHERE DATE(startTime) = '".$filter_date."'";


        $dailyLoadsCountQ = "SELECT SUM(IF(status = -1, 1, 0)) as 'TakenOffandCancelled',
    SUM(IF(status = 0, 1, 0)) as 'Cancelled',
    SUM(IF(status >= 1 && status < 4, 1, 0)) as 'Incomplete',
    SUM(IF(status = 4, 1, 0)) as 'Complete'
        FROM `flights` j
        WHERE DATE(created_at) = '".$filter_date."'";


        $totalSales = DB::select( DB::raw($totalSalesQ));
        $dailyJumpsCount = DB::select( DB::raw($dailyJumpsCountQ));
        $dailyLoadsCount = DB::select( DB::raw($dailyLoadsCountQ));

        $meta['totalSales'] = collect($totalSales);
        $meta['totalJumps'] = collect($dailyJumpsCount);
        $meta['totalLoads'] = collect($dailyLoadsCount);


        return $meta;

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}

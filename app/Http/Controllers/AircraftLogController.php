<?php

namespace App\Http\Controllers;

use App\AircraftLogs;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class AircraftLogController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index() {

        return AircraftLogs::all();
    }


    public function byDate($date) { 



        $filter_date = $date && $date != 'today'  ? $date : date('Y-m-d'); 


        $q ='SELECT p.id plainID, p.name, l.id as logID, hobbs, tachtime, oil, fuel, squacks
        FROM plains p 
        INNER JOIN flights f ON f.plain_id = p.id AND DATE(f.created_at) = "'.$filter_date.'"
        LEFT JOIN aircraft_logs l ON l.plain_id = p.id AND DATE(l.created_at) = "'.$filter_date.'"';

            //DB::enableQueryLog(); // Enable query log
            $logs = DB::select( DB::raw($q));
            //dd(DB::getQueryLog()); 
          
            return $logs;//->values()->all();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        return AircraftLogs::create($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }


    // public function report($date)
    // {

        
    // }


    


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $plain = AircraftLogs::find($id);
        $plain->update($request->all());

        return $plain;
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

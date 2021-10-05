<?php

namespace App\Http\Controllers;

use App\AircraftLogs;
use App\Resource;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class AircraftLogController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request) {

    $filter =  isset($request->filter) ? json_decode($request->filter) : null;

    // return AircraftLogs::whereRaw("DATE(loadDate) between '".$filter->range[0]."' and '".$filter->range[1]."'")
    // ->get(); 


    $q = "SELECT L1.id, P.name as pilot, L1.tachtime, COALESCE(L1.tachtime - (SELECT L2.tachtime 
                                                   FROM aircraft_logs as L2
                                                   WHERE L2.id = L1.id - 1),
                             0) as tach_hrs, COUNT(1) AS completeLoads, COUNT(1)  AS timeXLoad, ROUND((L1.fuel / COUNT(1)), 2) AS fuelXLoad, L1.*, F.pilot_id 
FROM `aircraft_logs` L1 
LEFT JOIN flights F ON L1.loadDate = DATE(F.created_at) AND F.status = 4
LEFT JOIN pilots P ON F.pilot_id = P.id 
WHERE DATE(L1.loadDate) between '".$filter->range[0]."' and '".$filter->range[1]."'
GROUP BY DATE(L1.loadDate), F.pilot_id ORDER BY DATE(F.created_at) DESC";

        return DB::select( DB::raw($q));

        //return AircraftLogs::all();
    }



    public function byDate($date) { 

        $filter_date = $date && $date != 'today'  ? $date : date('Y-m-d'); 


        $q ='SELECT p.id plainID, p.name, l.id as logID, hobbs, tachtime, oil, fuel, squawks
        FROM plains p 
        INNER JOIN flights f ON f.plain_id = p.id AND DATE(f.created_at) = "'.$filter_date.'"
        LEFT JOIN aircraft_logs l ON l.plain_id = p.id AND DATE(l.loadDate) = "'.$filter_date.'" 
        GROUP BY f.plain_id';

            //DB::enableQueryLog(); // Enable query log
            $logs = DB::select( DB::raw($q));
            //dd(DB::getQueryLog()); 
          
            return $logs;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        
        $new =  AircraftLogs::create($request->all());

        $resources = Resource::where('category','=','Aircrafts')->get();  


        $oilStock = $fuelStock = 0;

        foreach ($resources as $r) {

            $qty = $r->qty;

            if ($r->name == "oil") {
                $oilStock = $qty - $request->oil;
            }

            if ($r->name == "fuel") {
                $fuelStock = $qty - $request->fuel;
            }
        }


        $oil = DB::table('resources')->where('name', "=", 'oil')
              ->update(['qty' =>  $oilStock]);

        $fuel = DB::table('resources')
                    ->where('name' , "=",'fuel')
              ->update(['qty' =>  $fuelStock]);


//return $resources;
        return ["oil" => $oilStock, "fuel" => $fuelStock];
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     * Aircraf ID not LOG id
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
        return $plain->update($request->all());
        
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

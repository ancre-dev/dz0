<?php

namespace App\Http\Controllers;

use App\Pilot;
use App\Flight;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FlightController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $flights = DB::table('flights')
        // ->select(DB::raw("flights.id as flightId, 
        //     number, flights.status, booked_time, departed_time, land_time, total_weight, canopies, flights.notes, pilots.name as pilotName, pilots.weight as pilotWeight, plains.name as plainName, plains.spots,
        //     GROUP_CONCAT(CONCAT('{jumpId:"', jumps.id, '", code:"',code,'"}')) assignedJumps"))
        // ->leftJoin('pilots', 'pilots.id', '=', 'flights.pilot_id')
        // ->leftJoin('plains', 'plains.id', '=', 'flights.plain_id')
        // ->leftJoin('jumps', 'jumps.flight_id', '=', 'flights.id')
        // ->whereDate('flights.created_at', '=', date('Y-m-d'))
        //     ->groupBy('flights.id')
        //     ->orderBy('number','ASC')
        //     ->get();

        $query = "SELECT flights.id as flightId, number, flights.status, booked_time, departed_time, land_time, total_weight, canopies, flights.notes, GROUP_CONCAT(CONCAT('{jumpId:\"', jumps.id, '\", code:\"',code,'\"}')) assignedJumps FROM `flights` LEFT JOIN jumps on jumps.flight_id = flights.id GROUP BY flights.id";

        $flights = DB::select( DB::raw($query));

         //return Flight::all();
        return $flights;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
           return Flight::create($request->all());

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

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $flight = Flight::find($id);
        $flight->update($request->all());

        return $flight;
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

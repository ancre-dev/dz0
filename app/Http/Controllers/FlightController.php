<?php

namespace App\Http\Controllers;

use App\Pilot;
use App\Flight;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;

class FlightController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $flights = DB::table('flights')
        ->select(DB::raw("flights.id as flightId, number, flights.status, booked_time, departed_time, land_time, total_weight, canopies, flights.notes, 

GROUP_CONCAT(CONCAT('{jumpId:\"', jumps.id, '\", code:\"',code,'\"}')) assignedJumps"))
        ->leftJoin('pilots', 'pilots.id', '=', 'flights.pilot_id')
        ->leftJoin('plains', 'plains.id', '=', 'flights.plain_id')
        ->leftJoin('jumps', 'jumps.flight_id', '=', 'flights.id')
        ->leftJoin('customers', 'customers.id', '=', 'jumps.customer_id')
        ->leftJoin('instructors', 'instructors.id', '=', 'jumps.instructor_id')
        
            ->groupBy('flights.id')
            ->get();


// list($k, $v) = explode(':', "jumpId:1");
// $resultS[ $k ] = $v;

//var_dump($resultS);

            

            

foreach ($flights as $f ) {

    if($f->assignedJumps) { 

        var_dump("this dumps is the same value on response: below");
        var_dump($f->assignedJumps);
        
     }
    # code...
}

            //collect($flights)->map(function ($c) {



            // if( $c->assignedJumps ) { 


            //     $c->assignedJumps = str_replace('\\', '', $c->assignedJumps);


            //     $jump = explode("|", $c->assignedJumps);

            //     array_pop($jump);

            //      $jump_attr = array_map(function($val) {
            //         return explode(',', $val);
            //     }, $jump);
                
            //     $jump_attr = Arr::flatten($jump_attr);

                


            //     $attrs = array_map(function($val) {

            //         //var_dump($val);

            // $a = explode(':', $val);


            // return $a;

            //         //return $result[ $k ] = $v;
            //     }, $jump_attr);


            //      var_dump($attrs);

            // }
             

            
            // });


   

         //return Flight::all();
        return  $flights;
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

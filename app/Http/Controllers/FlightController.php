<?php

namespace App\Http\Controllers;

use App\Customer;
use DateTime;
use App\Pilot;
use App\Flight;
use App\Jump;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;
use mikehaertl\pdftk\Pdf;
use App\Mail\jumpCompleted;
use Illuminate\Support\Facades\Mail;

class FlightController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($date)
    {
        

        $filter_date = $date && $date != 'today'  ? $date : date('Y-m-d'); 

        $flights = DB::table('flights')
        ->select(DB::raw("flights.id, number, flights.status, booked_time, departed_time, land_time, total_weight, flights.notes, pilot_id, plain_id, pilots.name as pilotName, pilots.weight as pilotWeight, plains.name as aircraft, assigned_jumps"))
        ->leftJoin('pilots', 'pilots.id', '=', 'flights.pilot_id')
        ->leftJoin('plains', 'plains.id', '=', 'flights.plain_id')
        ->whereDate('flights.created_at', '=', $filter_date)
            ->get();

  
        collect($flights)->map(function ($c) {

            if ($c->assigned_jumps ) {
                //var_dump();
                    $c->assigned_jumps = $c->assigned_jumps ? json_decode($c->assigned_jumps, true) : array();
            }   
                
        });

        return $flights;
        
    }


    public function totals(Request $request)
    {
        
        //DB::enableQueryLog(); // Enable query log
            

        $filter =  isset($request->filter) ? json_decode($request->filter) : null;

        $filter->range[1] = $filter->range[1] . " 23:59:59";

        $flights = DB::table('flights')
        ->select(DB::raw("pilot_id, plain_id, COUNT(flights.id) as total, pilots.name, pilots.weight as pilotWeight"))
        ->leftJoin('pilots', 'pilots.id', '=', 'flights.pilot_id')
        ->groupBy('pilots.id')
        ->where('flights.status','=',4)
        ->whereBetween('flights.created_at', $filter->range)
        ->get();


        //dd(DB::getQueryLog());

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


    public function depart(Request $request, $id)
    {

         $d = date('H:i:s');
         

        $flight = Flight::find($id);
        $flight->jumps()->update(['status' => 3]);

        if($flight->update([
            'departed_time' => $d,
            'status' => 3
        ]))

        return $flight;

        else return response('There was an error, please refresh the page and try again', 404);
    }


    public function land(Request $request, $id)
    {

         $d = date('H:i:s');

        $flight = Flight::find($id);

        $flight->jumps()->update(['status' => 4]);

        if( $flight->update([
            'land_time' => $d,
            'status' => 4
        ]))

        return $this->sendCertificates($id);

        else return response('There was an error, please refresh the page and try again', 404);

    }



    private function sendCertificates($flight_id) {

     // DB::enableQueryLog(); // Enable query log

      $jumpers = DB::table('customers')
            ->leftJoin('jumps', 'customers.id', '=', 'jumps.customer_id')
            //->whereDate('startTime', '=', date('Y-m-d'))
            //->where('customer_id',[297])
            ->where('jumps.flight_id', '=', $flight_id)
            ->get([
              'customer_id', 
              DB::raw('fullName AS name'),
              DB::raw('emailAddress AS email'),
              db::raw('DATE(startTime) AS date')
            ])->keyBy('email');

            $c = null;

        foreach ($jumpers as $jumper) {

          $c = Customer::find($jumper->customer_id);
          
          Mail::to([$jumper->email])->send(new jumpCompleted($c));
           
        }


        return $jumpers;
    }




    public function unland(Request $request, $id)
    {

         $d = date('H:i:s');

        $flight = Flight::find($id);

        $flight->jumps()->update(['status' => 3]);

        if( $flight->update([
            'land_time' => '',
            'status' => 3
        ]))

        return $flight;

        else return response('There was an error, please refresh the page and try again', 404);

        return $flight;
    }


    public function cancel(Request $request, $id)
    {

         $d = date('H:i:s');

        $flight = Flight::find($id);

        $canceled = $flight->status == 3 ? -1 : 0; //Cancelled and taken off

        $flight->jumps()->update(['status' => $canceled]);

        if ($flight->update([
            'status' => $canceled
        ]))
    
        return $flight;

        else return response('There was an error, please refresh the page and try again', 404);
    }


    

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        return Flight::destroy($id);
    

    }
}

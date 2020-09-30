<?php

namespace App\Http\Controllers;

use DateTime;

use App\Jump;
use App\Customer;
use App\Agent;
use App\Flight;
use App\Merch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

class JumpController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($filter)
    {
        


        if ( $filter == 'checked-in' ) {
           $customers = DB::table('customers')
           ->select(DB::raw('jumps.id as jumpId, code, startTime, fullName, customers.weight as customerW, instructors.name as instructorName, instructors.weight as instructorW, instructor_id as instructorId'))
            ->leftJoin('jumps', 'customers.id', '=', 'jumps.customer_id')
            ->leftJoin('instructors', 'instructors.id', '=', 'jumps.instructor_id')
            ->whereDate('startTime', '>=', date('Y-m-d'))
            ->where('status', '=', 2)
            ->orderBy('startTime','ASC')
            ->get();

            collect($customers)->map(function ($c) {
                $c->startTime = date("h:i A", strtotime($c->startTime));
            });
    
        }  else if ($filter == 'instructors') {

             $jumps = DB::table('jumps')
             ->leftJoin('instructors', 'instructors.id', '=', 'jumps.instructor_id')
              ->whereRaw("jumps.status = 2 && jumps.instructor_id is not null")
              ->orderBy('startTime','ASC')
              ->get(); 

        }
        else {

        $customers = DB::table('jumps')
            ->leftJoin('customers', 'jumps.customer_id', '=', 'customers.id')
            ->whereDate('startTime', '>=', date('Y-m-d'))
            ->where('status', '=', 1)
            ->orderBy('startTime','ASC')
            ->get(); 


        collect($customers)->map(function ($c) {
            $c->startTime = date("Y-m-d\TH:i:s", strtotime($c->startTime));
        });

        }
 

        return $customers;
    }

     /**
     * Assign jumps to a flight.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    function assign(Request $request, $id)
    {

         $affected = DB::table('jumps')
                    ->whereIn('id', $request->all())
              ->update(['status' => 3, 'flight_id' => $id]);

        
        
         return $this->getJson($id);
    }



    function unassign(Request $request, $id)
    {

         $affected = DB::table('jumps')
                    ->where('id', '=', $request->jumpId)
              ->update(['status' => 2, 'flight_id' => NULL]);

        return $this->getJson($id);
    }



    /**
     * Assign Instructor to a Jump.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    function assignInstructor(Request $request, $id)
    {

         $jump = DB::table('jumps')
                    ->where('id',$id)
              ->update(['status' => 3, 'flight_id' => $request->flightId,'instructor_id' => $request->selectedInstructor]);

         return $this->getJson($request->flightId);
    }


    function removeInstructor($id)
    {

         return DB::table('jumps')
                    ->where('id', $id)
              ->update(['instructor_id' => NULL]);

    }

    private function getJson($id) {

        $jumps = DB::table('jumps')
           ->select(DB::raw('jumps.id as jumpId, flight_id as flightId, instructor_id as instructorId, code, startTime, fullName, customers.weight as customerW, instructors.name as instructorName, instructors.weight as instructorW'))
            ->leftJoin('customers', 'customers.id', '=', 'jumps.customer_id')
            ->leftJoin('instructors', 'instructors.id', '=', 'jumps.instructor_id')
            
            ->where('jumps.flight_id', $id)
            ->orderBy('startTime','ASC')
            ->get()->toJson();


        $f = DB::table('flights')
                    ->where('id', '=', $id)
        ->update(['assigned_jumps' => $jumps]);
        
         return $jumps;

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $jump_fields = ["overweight", "paymentMethod", "price", "tips", "transport", "agent_id", "code", "discount","instructor_id", "notes","startTime"];


        $customer = Customer::create($request->all());

        $jump = new Jump;


         foreach ( $jump_fields as $j ) {
         
           $jump->$j = $request->$j;
       }


        
        $customer->jumps()->save($jump);


        if ( !empty($request->billItems) ) {
            
            $merch = Merch::find($request->billItems);
            $customer->merch()->attach($merch);

        }


        return $customer;
        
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

        $jump = Jump::find($id);


        $customer = Customer::find($request->customer_id);
        // $merch = $customer->merch->modelKeys();

        //var_dump($customer->merch());

       // $customer->merch()->sync($request->billItems);
        //$customer->merch()->attach();

        foreach ($customer->getFillable() as $field) {
            
            $jump->customer->$field = $request->$field;
        }

        foreach ($jump->getFillable() as $field) {

            $jump->$field = $request->$field;

            // // var_dump($field);
            // // var_dump($jump->$field);

            // if( $field == "status" && $jump->$field == 1 ) {
            //          $jump->status = 2; //checked-in
            // }

            if($field == "status"){ echo $field; var_dump($jump->$field);}
            
        }
            

        if( $jump->status == 1) {

            $jump->status = 2; //checked-in
            $customer->merch()->attach($request->billItems);

            
        } else {
            $customer->merch()->sync($request->billItems);
        }
        
        // $jump->instructor_id = $request->instructor_id;
        // $jump->agent_id = $request->agent_id;
        // $jump->flight_id = $request->flight_id;

        // if( $jump->status == 1) {
        //     $jump->status = 2; //checked-in
        // }
        
        // $jump->overweight = $request->overweight;
        // $jump->discount = $request->discount;
        // $jump->price = $request->price;
        // $jump->tips = $request->tips;
        // $jump->paymentMethod = $request->paymentMethod;
        // $jump->transport = $request->transport;
        // $jump->notes = $request->notes;
        // $jump->code = $request->code;
        // $jump->startTime = $request->startTime;

        // $jump->customer->fullName = $request->fullName;
        // $jump->customer->emailAddress = $request->emailAddress;
        // $jump->customer->weight = $request->weight;
        // $jump->customer->height = $request->height;
        // $jump->customer->IDnumber = $request->IDnumber;
        // $jump->customer->dateOfBirth = $request->dateOfBirth;
        // $jump->customer->gender = $request->gender;
        // $jump->customer->address1 = $request->address1;
        // $jump->customer->city = $request->city;
        // $jump->customer->state = $request->state;
        // $jump->customer->postcode = $request->postcode;
        // $jump->customer->countryCode = $request->countryCode;
        // $jump->customer->phoneNumber = $request->phoneNumber;

         $jump->push();
         return $jump;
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

    /**
     * Find jumps
     *
     * @param  array  $request
     * @return $jumps
     */
    public function search(Request $request) {


     if($request->filter) {


        $range = json_decode($request->filter);
        $from = date($range->start);
        $to = date($range->end . " 23:59:00");


          $jumps = DB::table('jumps')
            ->leftJoin('customers', 'customers.id', '=', 'jumps.customer_id')
            ->whereRaw("startTime >= '".$from."' && startTime <= '".$to."'")
              ->orderBy('startTime','DESC')
              ->get(); 

         } else {

        //$users = User::whereRaw('YEAR(created_at) == ? AND MONTH(created_at) == ?', [date('Y'),date('m')])->get();


            $fields = 'status, overweight, discount, startTime, productId, productName, code, 
price, bookingNumber, jumps.customer_id, instructor_id, agent_id, flight_id, tips, 
paymentMethod, transport, notes, creationAgent, transportStatus, fullName, 
emailAddress, phoneNumber, gender, dateOfBirth, address1, city, countryCode, 
state, postcode, weight,height';


            $currentMonth = date('m');

          $jumps = DB::table('jumps')
            ->select(DB::raw($fields .', jumps.id as id, GROUP_CONCAT(bills.merch_id) as billItems'))
            ->leftJoin('customers', 'customers.id', '=', 'jumps.customer_id')
            ->leftJoin('bills','bills.customer_id', '=','customers.id')
            ->whereRaw('MONTH(startTime) = ? AND jumps.status != 1',[$currentMonth])
            ->groupBy('bills.customer_id')
              ->orderBy('fullName','DESC')
              ->get();


            // $jumps = Jump::with('customer')
            // ->whereRaw('MONTH(startTime) = ? AND jumps.status != 1',[$currentMonth])
            // ->get();

         }


            collect($jumps)->map(function ($j) {
                $j->billItems = array_map('intval', explode(",", $j->billItems) );
            });


        return $jumps;
    }

    public function cancel($id) { 

        $jump = Jump::find($id);
        $jump->status = 0;
        $jump->push();
        return $jump;
    }


    public function canceled() {

          $jumps = DB::table('jumps')->select(DB::raw('count(id) as jumps, startTime'))
              ->where('status',0)
              ->groupBy('startTime')
              ->orderBy('startTime','ASC')
              ->get(); 

            collect($jumps)->map(function ($c) {
            $c->startTime = date("d M Y", strtotime($c->startTime));
        });


        return $jumps;
    }


    public function reports($by) {

        $jumps = DB::table('jumps')
              ->where('status',2)
              ->orderBy('startTime','ASC')
              ->toSql(); dd($jumps);

        //$jumps = $jumps->groupBy('instructor_id');

        return $jumps;
    }



    public function totals() {
        //agents
        //  "SELECT WEEK(startTime) AS weekNum, a.id agentID, a.name, productName, count(j.id) as total FROM jumps j LEFT JOIN agents as a ON a.id = j.agent_id WHERE status = 2 GROUP BY a.id, WEEK(startTime), productId ORDER BY startTime, a.name";

        $query = 'SELECT WEEK(startTime) AS week, SUM( IF(productId = "41556Y6CJRH1735A07AC58_MFAPYKWW", 1, 0) ) as "Naked", SUM( IF(productId = "41556Y6CJRH1735A07AC58_PNUXUNMH", 1, 0) ) as "Canyon", SUM( IF(productId = "41556Y6CJRH1735A07AC58_XTLJMYUJ", 1, 0) ) as "Extreme" FROM `jumps` j  WHERE status = 3 GROUP BY WEEK(startTime) ORDER BY WEEK(startTime)';

         $totals = DB::select( DB::raw($query));


         foreach ($totals as $t ) {
             
             $w = $t->week + 1;
             $range = $this->getStartAndEndDate($w, 2020);
             $t->week = $range['week_start'] . " - " . $range['week_end'];

         }

        return $totals;
    }


    private function getStartAndEndDate($week, $year) {
      $dto = new \DateTime();
      $dto->setISODate($year, $week);
      $ret['week_start'] = $dto->format('d M');
      $dto->modify('+6 days');
      $ret['week_end'] = $dto->format('d M Y');
      return $ret;
    }
}

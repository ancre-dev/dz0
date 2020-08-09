<?php

namespace App\Http\Controllers;

use DateTime;

use App\Jump;
use App\Customer;
use App\Agent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JumpController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $customers = DB::table('customers')
            ->leftJoin('jumps', 'customers.id', '=', 'jumps.customer_id')
            ->whereDate('startTime', '>=', date('Y-m-d'))
            ->orderBy('startTime','ASC')
            ->get(); 
        //return Jump::all();

        return $customers;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        
        return Jump::create($request->all());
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


        $jump->instructor_id = $request->instructor_id;
        $jump->agent_id = $request->agent_id;
        $jump->status = 2; //completed
        $jump->overweight = $request->overweight;
        $jump->discount = $request->discount;
        $jump->price = $request->price;
        $jump->paymentMethod = $request->paymentMethod;
        $jump->transport = $request->transport;

        $jump->customer->fullName = $request->fullName;
        $jump->customer->emailAddress = $request->emailAddress;
        $jump->customer->weight = $request->weight;
        $jump->customer->height = $request->height;
        $jump->customer->IDnumber = $request->IDnumber;
        $jump->customer->dateOfBirth = $request->dateOfBirth;
        $jump->customer->gender = $request->gender;
        $jump->customer->address1 = $request->address1;
        $jump->customer->city = $request->city;
        $jump->customer->state = $request->state;
        $jump->customer->postcode = $request->postcode;
        $jump->customer->countryCode = $request->countryCode;
        $jump->customer->phoneNumber = $request->phoneNumber;
        $jump->customer->previousJumps = $request->previousJumps;
        $jump->customer->uspaNum = $request->uspaNum;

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


    public function totals() {
        //agents
        //  "SELECT WEEK(startTime) AS weekNum, a.id agentID, a.name, productName, count(j.id) as total FROM jumps j LEFT JOIN agents as a ON a.id = j.agent_id WHERE status = 2 GROUP BY a.id, WEEK(startTime), productId ORDER BY startTime, a.name";

        $query = 'SELECT WEEK(startTime) AS week, SUM( IF(productId = "41556Y6CJRH1735A07AC58_MFAPYKWW", 1, 0) ) as "Naked", SUM( IF(productId = "41556Y6CJRH1735A07AC58_PNUXUNMH", 1, 0) ) as "Canyon", SUM( IF(productId = "41556Y6CJRH1735A07AC58_XTLJMYUJ", 1, 0) ) as "Extreme" FROM `jumps` j WHERE status = 2 GROUP BY WEEK(startTime) ORDER BY startTime';

         $totals = DB::select( DB::raw($query));


     //    $totals = DB::table('agents')->select(
     //    DB::raw('WEEK(startTime) AS weekNum'),
     //     DB::raw('agents.id agentID'),
     //     DB::raw('agents.name agentName'),
     //     'productName',
     //    DB::raw('count(jumps.id) as total'),


     // )
     //        ->leftJoin('jumps', 'agent_id', '=', 'agents.id')
     //        ->where('status', '=', 2)
     //        ->groupBy('agents.id',
     //            DB::raw('WEEK(startTime)'),
     //            'productId')
     //        ->orderByRaw(DB::raw('WEEK(startTime) ASC'), 'agentID ASC')
     //        ->get(); 

         foreach ($totals as $t ) {
             
             $range = $this->getStartAndEndDate($t->week, 2020);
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

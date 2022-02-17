<?php

namespace App\Http\Controllers;
use App\Wage;
use App\Jump;
use App\Flight;
use App\Pack;
use App\Packer;
use App\User;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Bouncer;

class WagesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth()->user();

        if (Bouncer::is($user)->a('admin', 'manager') )
        { 
            return Wage::with('tasks')->get(); 

        } else {
// WHERE DATE(startTime) = '".$filter_date."'";
            return Wage::with('tasks')->where('user_id','=',Auth()->user()->id)->get(); 
        }

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        
        $user = User::find($request->user_id);
        $wage = Wage::create($request->all());


        return $wage->tasks()->attach($request->tasks);

        

    }


    private function getAmountOwed($wage){

        $user = User::find($wage->user_id);

        if (Bouncer::is($user)->a('instructor') ) {


            $completeJumps = Jump::where('status','=',4)
            ->leftJoin('customers', 'customers.id', '=', 'jumps.customer_id')
            ->whereRaw("DATE(startTime) = '".$wage->workDate."'")
            ->get([
                DB::raw('COUNT(jumps.id) as completeJumps, SUM( IF(weight >= 210, 1, 0)) as wc, SUM( IF(weight >= 230, weight - 230, 0) ) as wc2'),
            ]);


            $wage->update([
                'jumps' => $completeJumps[0]->completeJumps,
                'wc1' => $completeJumps[0]->wc1,
                'wc2' => $completeJumps[0]->wc2,
            ]);


        }

        if (Bouncer::is($user)->a('pilot') ) {

            $completeLoads = Flight::where('status','=',4)
                        ->whereRaw("DATE(created_at) = '".$wage->workDate."'")
                        ->count();

            $wage->update([
                'flights' => $completeLoads,

            ]);

            
        }

        if (Bouncer::is($user)->a('packer') ) {

            $packer = Packer::where('user_id','=',$wage->user_id)->first();

            $pack = Pack::where('packer_id','=',$packer->id)
                ->whereRaw("packDate = '".$wage->workDate."'")
                ->first([DB::raw('SUM(jobs) as jobs')]);

            $wage->update([
                'packs' => $pack->jobs
            ]);

        }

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

        return Wage::with('user','tasks')
        ->where('workDate','=', $filter_date)
        ->get();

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
        $wage = Wage::find($id);
        $wage->update($request->all());

        return $wage->tasks()->sync($request->tasks);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // return Wage::destroy($id);
    }
}

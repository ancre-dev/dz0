<?php

namespace App\Http\Controllers;
use App\Wage;
use App\Jump;
use App\Flight;
use App\Pack;
use App\Packer;
use App\User;
use App\Task;
use App\Instructor;
use App\Pilot;

use Carbon\Carbon;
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

        if (Bouncer::is($user)->a('admin') )
        { 
            return Wage::with('tasks')->get(); 

        } else {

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

        $start = new Carbon($wage->start_time);
        $end = new Carbon($wage->end_time);
        $total_mins = $end->diffInMinutes($start) - intval($wage->break) - intval($wage->notworking);
        $total_hrs = $total_mins/60;

        $totals['hrs'] = $total_hrs;
        $owed = 0;

        $pack_price = $jump_price = $load_price = 0;


        $completedTasksIds = $wage->tasks->pluck('id')->toArray();

        foreach ($user->tasks as $t) {


            if (in_array($t['id'], $completedTasksIds)) {
            
                        $price = $t['pivot']['price'];
                        $owed = $t['type'] == 'hr' ? $owed + ($price * $total_hrs) : $owed + $price;

                        $pack_price = $t['name'] == 'pack' ? $price : 0;
                        $jump_price = $t['name'] == 'jump' ? $price : 0;
                        $load_price = $t['name'] == 'load' ? $price : 0;
                    }

        }

        $totals['amount_owed'] = $owed;
        return $totals;
        //$wage->update($totals);

        if (Bouncer::is($user)->a('instructor') ) {


            $completeJumps = Jump::where([
                ['status','=',4],
                ['instructor_id', '=',]
            ])
                ->leftJoin('customers', 'customers.id', '=', 'jumps.customer_id')
                ->whereRaw("DATE(startTime) = '".$wage->workDate."'")
                ->get([
                    DB::raw('COUNT(jumps.id) as completeJumps, SUM( IF(weight >= 210, 1, 0)) as wc, SUM( IF(weight >= 230, weight - 230, 0) ) as wc2'),
                ])->first();


            $wage->update([
                'jumps' => $completeJumps->completeJumps,
                'wc1' => $completeJumps->wc1,
                'wc2' => $completeJumps->wc2,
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

        $wage->tasks()->sync($request->tasks);

        return $this->getAmountOwed($wage);

        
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

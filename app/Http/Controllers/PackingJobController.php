<?php

namespace App\Http\Controllers;

use App\PackingJob;
use Illuminate\Support\Facades\DB; 
use Illuminate\Http\Request;

class PackingJobController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        
    }


    public function byDate($date) { 

        $filter_date = $date && $date != 'today'  ? $date : date('Y-m-d'); 


        // $q ='SELECT p.id plainID, p.name, l.id as logID, hobbs, tachtime, oil, fuel, squawks
        // FROM plains p 
        // INNER JOIN flights f ON f.plain_id = p.id AND DATE(f.created_at) = "'.$filter_date.'"
        // LEFT JOIN aircraft_logs l ON l.plain_id = p.id AND DATE(l.loadDate) = "'.$filter_date.'" 
        // GROUP BY f.plain_id';

return DB::table('rigs')
        ->leftJoin('packing_jobs', function($join){

            $join->on('rigs.id','=','packing_jobs.rig_id');
            $join->on('packing_jobs.packDate', '=', $filter_date)
        })
        
        ->where('rigs.status',1);
        //->orderBy('rig.name','ASC')
        //->groupBy('rigs.id')
        ->get(['rigs.id as rigID', 'rigs.status', 'rigs.name',
            DB::raw('MIN(components.nextInspectionDate) as upcoming_inspection'), 
            DB::raw('MIN(components.jumpsLeft) as jumps_left'),
            'packing_jobs.id as logID', 'jobs', 'cutaways', 'discrepancy', 'packDate', 'reason'
            ]);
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
        //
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

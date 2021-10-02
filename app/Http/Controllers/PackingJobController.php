<?php

namespace App\Http\Controllers;

use App\PackingJob;
use App\Packer;
use App\Rig;
use Illuminate\Support\Facades\DB; 
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class PackingJobController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

    $filter =  isset($request->filter) ? json_decode($request->filter) : null;

    return DB::table('packing_jobs')
        ->leftJoin('jumps',

            function ($join) {
                $join->on('packing_jobs.packDate','=',DB::raw('DATE(startTime)'))
                    ->where('jumps.status',4);

            })
        ->whereRaw('date(packing_jobs.packDate) >= "'.$filter->range[0].'" AND date(packing_jobs.packDate) <= "'.$filter->range[1].'"')
        ->groupBy('packing_jobs.packDate')
        ->orderBy('packing_jobs.packDate','DESC')
        ->get(['packing_jobs.packDate as JobDate','jobs',DB::raw('COUNT(1) as jumps'),'discrepancy','reason']); 

        
    }

//   public function totalsbypacker(Request $request) {

//     $filter =  isset($request->filter) ? json_decode($request->filter) : null;

//      $cols = 'packers.name';

//         $rigs = Rig::all()->each(function($r) use (&$cols){

//             $rigName = str_replace(" ","_", $r->name);

//             $cols = $cols . ", SUM(IF(rigs.id = ". $r->id .", packs.jobs,0)) AS " . $rigName;

//         });


// DB::enableQueryLog(); // Enable query log
  
//          DB::table('packing_jobs')
//         ->leftJoin('packs','packing_jobs.packDate','=','packs.packDate')
//         ->leftJoin('rigs','packs.rig_id','=','rigs.id')
//         ->leftJoin('packers','packs.packer_id','=','packers.id')
//         ->whereRaw('date(packs.packDate) >= "'.$filter->range[0].'" AND date(packs.packDate) <= "'.$filter->range[1].'"')
//         ->groupBy('packs.packer_id')
//         ->get([DB::raw($cols)]); 


// dd(DB::getQueryLog()); 

//   }




    public function totalsbypacker(Request $request) {

    $filter =  isset($request->filter) ? json_decode($request->filter) : null;

     $cols = 'packers.name';

        $rigs = Rig::where('status',1)->each(function($r) use (&$cols){


            $rigName = strlen($r->name) == 1 ? 'Rig_' . $r->name : str_replace(" ","_", $r->name);

            $cols = $cols . ", SUM(packs.jobs) AS total, SUM(IF(rigs.id = ". $r->id .", packs.jobs,0)) AS " . $rigName;

        });

// return $cols;
//DB::enableQueryLog(); // Enable query log
//dd(DB::getQueryLog()); 

        return DB::table('packing_jobs')
        ->leftJoin('packs','packing_jobs.packDate','=','packs.packDate')
        ->leftJoin('rigs','packs.rig_id','=','rigs.id')
        ->leftJoin('packers','packs.packer_id','=','packers.id')
        ->whereRaw('date(packs.packDate) >= "'.$filter->range[0].'" AND date(packs.packDate) <= "'.$filter->range[1].'"')
        ->groupBy('packs.packer_id')

        ->get([DB::raw($cols)]); 

  }





  public function detailbypacker(Request $request) {

    $filter =  isset($request->filter) ? json_decode($request->filter) : null;

     $cols = 'packers.id, packs.packDate, SUM(packs.jobs) as total';

        $rigs = Rig::where('status',1)->each(function($r) use (&$cols){

            $rigName = str_replace(" ","_", $r->name);

            $cols = $cols . ", SUM(IF(rigs.id = ". $r->id .", packs.jobs,0)) AS " . $rigName;

        });


//DB::enableQueryLog(); // Enable query log
  
        return DB::table('packing_jobs')
        ->leftJoin('packs','packing_jobs.packDate','=','packs.packDate')
        ->leftJoin('rigs','packs.rig_id','=','rigs.id')
        ->leftJoin('packers','packs.packer_id','=','packers.id')
        ->whereRaw('date(packs.packDate) >= "'.$filter->range[0].'" AND date(packs.packDate) <= "'.$filter->range[1].'"')
        ->groupBy('packs.packer_id','packs.packDate')
        ->orderBy('packs.packer_id','DESC')
        ->orderBy('packs.packDate','DESC')
        ->get([DB::raw($cols)]); 


//dd(DB::getQueryLog()); 

  }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $log = PackingJob::create($request->all());

        $packer = Packer::find($request->packer_id);
        $packer->packs()->createMany($request->packedRigs);


        return $log;
        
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
        $report = PackingJob::find($id);


        if ( $request->packedRigs )

        {
            $updatedReport = $report->update($request->all());
            $packer = Packer::find($request->packer_id);
            $packer->packs()->createMany($request->packedRigs);


        } else {

            $updatedReport = $report->update(['reason' => $request->reason]);

        }

        return $report;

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

        $meta['packsReport'] = PackingJob::where('packDate','=', $filter_date)->get();

 


        $meta['packs'] = Packer::with(['packs' => function ($query) use($filter_date){

                $query->where('packs.packDate', '=', $filter_date);

                }])->whereHas('packs', function (Builder $query) use($filter_date) {
                    $query->where('packDate', '=', $filter_date);
                    })->get();

 

         $meta['packers'] = Packer::whereDoesntHave('packs', function (Builder $query) use($filter_date) {
                $query->where('packDate', '=', $filter_date);
            })
         ->where('status','=',1)
         ->get();


        return $meta;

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

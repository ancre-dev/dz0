<?php

namespace App\Http\Controllers;

use App\PackingJob;
use App\Packer;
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
    public function index()
    {

        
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

        //$items = collect($request->packedRigs)->keyBy('rig_id');

        // $extra_fields = ['logID' => null, 'name' => null, 'rigID' => null, 'selected' => null, 'status' => null];
        // $jobs = [];
        //remove unnecessary for bills table

        // foreach ($items as $id => $item) {
        //     $jobs[$id] = array_diff_key($item, $extra_fields);
        // }

        // $log->rigs()->attach($jobs);

        $packer = Packer::find($request->packer_id);

        $packer->packs()->createMany($request->packedRigs);

        return $log;
        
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

 //DB::enableQueryLog(); // Enable query log

        // $meta['packs'] = DB::table('packers')
        //                  ->leftJoin('packs', function($join) {
        //                     $join->on('packers.id','=','packs.packer_id');
        //                     $join->on('packs.packDate', '=', DB::raw('?'));
        //                  })
        //                  ->setBindings([$filter_date])
        //                  ->leftJoin('rigs','packs.rig_id','=','rigs.id')
        //                  //->where('packs.packDate',$filter_date)
        //                  ->get(['rigs.id as rigID', 'rigs.status', 'rigs.name as rig',
        //         'packs.id as logID', 
        //         DB::raw('IF(packs.jobs IS NULL, 0, packs.jobs) as jobs'), 'cutaways',
        //         'packers.name as packer'

        //         ])->keyBy('packer');
    

         $packJobs = Packer::whereHas('packs', function (Builder $query) use($filter_date) {
                    $query->where('packDate', '=', $filter_date);
                    })->get(['id','name']);

          $meta['packs'] = $packJobs->load(['packs']);
         // ->where('packers.status','=',1)
        // ->whereDate('packs.packDate', '=', $filter_date)
        // ->get();


       //  dd(DB::getQueryLog()); 

        return $meta;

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

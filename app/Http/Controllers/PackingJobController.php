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


  

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $log = PackingJob::create($request->all());

        $items = collect($request->packedRigs)->keyBy('rig_id');

        $extra_fields = ['logID' => null, 'name' => null, 'rigID' => null, 'selected' => null, 'status' => null];

        $jobs = [];

        //remove unnecessary for bills table

        foreach ($items as $id => $item) {

            $jobs[$id] = array_diff_key($item, $extra_fields);
        }


        $log->rigs()->attach($jobs);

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

        $meta['packs'] =  DB::table('rigs')
                ->rightJoin('packs','rigs.id','=','packs.rig_id')
                ->leftJoin('packing_jobs', function($join){

                    $join->on('packing_jobs.id','=','packs.packing_job_id');
                    $join->on('packing_jobs.packDate', '=', DB::raw('?'));
                })
                ->setBindings([$filter_date])
                ->where('rigs.status',1)
            //->orderBy('rig.name','ASC')
            //->groupBy('rigs.id')
            ->get(['rigs.id as rigID', 'rigs.status', 'rigs.name',
                'packs.id as logID', DB::raw('IF(packs.jobs IS NULL, 0, packs.jobs) as jobs'), 'cutaways'
                ]);


        //dd(DB::getQueryLog()); 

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

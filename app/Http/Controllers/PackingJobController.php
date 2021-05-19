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

        

        //    $this->updateComponents($request);

        // $components = collect($request->packedRigs)->map( function($item, $key) {

        // });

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
            // $packer = Packer::find($request->packer_id);
            // $packer->packs()->createMany($request->packedRigs);


            $this->updateComponents($request);

        //     $components = $rig->components()->map( function($item, $key) use($jobs) {

        //     $item->jumpsLeft = $item->jumpsLeft ? $item->jumpsLeft - $jobs : $jobs;
        //     $item->jumps = $item->jumps ? $item->jumps + $jobs : $jobs;

            

        // });
            //$this->updateComponents($request->packedRigs['rig_id'], $request->packedRigs['jobs']);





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

 

         $packJobs = Packer::whereHas('packs', function (Builder $query) use($filter_date) {
                    $query->where('packDate', '=', $filter_date);
                    })->get();

          $meta['packs'] = $packJobs->load(['packs.rig']);


         $meta['packers'] = Packer::whereDoesntHave('packs', function (Builder $query) use($filter_date) {
                $query->where('packDate', '=', $filter_date);
            })
         ->where('status','=',1)
         ->get();

//DB::enableQueryLog(); // Enable query log
  //       dd(DB::getQueryLog()); 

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

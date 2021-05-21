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

 
  //DB::enableQueryLog(); // Enable query log       

         $meta['packs'] = Packer::with(['packs' => function ($query) use($filter_date){

                $query->where('packs.packDate', '=', $filter_date);

}])->whereHas('packs', function (Builder $query) use($filter_date) {
                    $query->where('packDate', '=', $filter_date);
                    })->get();
 
       //   $meta['packs'] = $packJobs->load(['packs.rig']);
 //dd(DB::getQueryLog()); 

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

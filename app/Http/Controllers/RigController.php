<?php

namespace App\Http\Controllers;

use App\Rig;
use App\Component;

use Illuminate\Support\Facades\DB; 
use Illuminate\Http\Request;

class RigController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //return Rig::with('components')->get();
        //  DB::enableQueryLog(); // Enable query log

        return DB::table('rigs')
        ->leftJoin('component_rig','rigs.id','=','component_rig.rig_id')
        ->leftJoin('components','component_rig.component_id','=','components.id')
        ->leftJoin('component_types','component_types.id','=','components.component_type_id')
        ->orderBy('components.nextInspectionDate','ASC')
        ->groupBy('rigs.id')
        ->get(['rigs.id', 'rigs.status', 'rigs.name as rig',
            DB::raw('MIN(components.nextInspectionDate) as upcoming_inspection'), 
            DB::raw('MIN(components.jumpsLeft) as jumps_left'),
            
            ]);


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

        $rig = Rig::create($request->all());

        // $components =  DB::table('components') 
        // ->whereIn("id",)->get();

         $rig->components()->attach($request->components); 

        // $rig->refresh();
        //return $rig->components();
        return $rig;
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
        $rig = Rig::find($id);
        $rig->update($request->all());
        $rig->components()->sync($request->components);

        return $rig;
    }


    public function updateStatus(Request $request, $id)
    {
        $rig = Rig::find($id);
        $rig->update(['status' => $request->status]);

        return $rig;
    }


    public function updateComponents(Request $request) {


      //  return  Rig::whereIn("id",$request->rigs)->components;


       // $components = Component::with('rig')




        // $packer = Packer::find($id);
        // $packer->packs()->createMany($reportRequest->packedRigs);

         // $components = $rigs->components->each( function($item, $key) use($jobs) {

         //        var_dump($item);
         //        $item->jumpsLeft = $item->jumpsLeft ? $item->jumpsLeft - $jobs : 0;
         //        $item->jumps = $item->jumps ? $item->jumps + $jobs : $jobs;

         //    });


         //    $rigs->components->each(function ($c, $k) use ($components) { $c->update([
         //            'jumpsLeft' => $components[$k]->jumpsLeft ?? null,
         //            'jumps' => $components[$k]->jumps ?? null, 
         //        ]);

         //        });


    //     $packedRigs = collect($reportRequest->packedRigs)->map( function($item, $key) {

    //         $rig = Rig::find($reportRequest->rig_id);

    //        

    // });

        // $rig->refresh();

        // return $rig->components();

    } 

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $rig = Rig::find($id);

        $rig->components()->detach();
        return $rig->destroy($id);
    }
}

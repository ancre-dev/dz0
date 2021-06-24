<?php

namespace App\Http\Controllers;

use App\ComponentLogs;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ComponentLogController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
       //  DB::enableQueryLog(); // Enable query log


        $filter =  isset($request->filter) ? json_decode($request->filter) : null;
        

         //return ComponentLogs::with('component.component_type')->get();
      return DB::table('component_logs')
      ->leftJoin('components','component_logs.component_id','=','components.id')
        ->leftJoin('component_types','component_types.id','=','components.component_type_id')
        ->orderBy('components.nextInspectionDate','ASC')
        ->whereRaw('date(component_logs.created_at) >= "'.$filter->range[0].'" AND date(component_logs.created_at) <= "'.$filter->range[1].'"')
        ->get([
            'component_logs.checkDate',
            'component_types.name as type',
            'components.name as component',
            'component_logs.notes',
        ]);

      //  dd(DB::getQueryLog());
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

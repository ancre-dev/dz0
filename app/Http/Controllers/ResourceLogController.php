<?php

namespace App\Http\Controllers;

use App\Resource;
use App\ResourceLogs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResourceLogController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
     $filter =  isset($request->filter) ? json_decode($request->filter) : null;

//DB::enableQueryLog(); // Enable query log
      
    return ResourceLogs::with('resource')->whereRaw('date(resource_logs.created_at) >= "'.$filter->range[0].'" AND date(resource_logs.created_at) <= "'.$filter->range[1].'"')
        ->get([DB::raw('date(resource_logs.created_at) as checkDate'), 'qty','resource_id']);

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
        $r = Resource::find($request->resource_id);


        if ( $r->update(['qty' => $r->qty + $request->qty]) ) {
            
            return ResourceLogs::create($request->all());
        }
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

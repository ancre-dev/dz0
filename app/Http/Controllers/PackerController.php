<?php

namespace App\Http\Controllers;

use App\Packer;
use Illuminate\Http\Request;

class PackerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Packer::all();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        return Packer::create($request->all());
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
        $packer = Packer::find($id);
        $packer->update($request->all());

        return $packer;
    }


    public function updateStatus(Request $request, $id)
    {
        $packer = Packer::find($id);
         $packer->update(['status' => $request->status]);

         
         return $packer;
    }


    public function addJobs(Request $request, $id) 
    {
        $packer = Packer::find($request->packer_id);
        return $packer->packs()->createMany($request->packedRigs);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        return Packer::destroy($id);
    }
}

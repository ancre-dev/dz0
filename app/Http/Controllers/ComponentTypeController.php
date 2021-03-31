<?php

namespace App\Http\Controllers;

use App\ComponentType;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ComponentTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return ComponentType::all();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        return DB::table('component_types')->insert([
    ['name' => 'Main Parachute'], ['name' => 'Reserve Parachute'], ['name' => 'AAD'], ['name' => 'Main Lineset'], ['name' => 'D Bag'], ['name' => 'Drogue'], ['name' => 'Kill line'], ['name' => 'Drogue Bridle upper'], ['name' => 'Drogue Bridle lower'], ['name' => 'Closing loop'], ['name' => 'Risers'], ['name' => 'Toggles'], ['name' => 'reserve handle'], ['name' => 'cutaway handle'], ['name' => 'Freebag'], ['name' => 'Reserve Pilot Chute'], ['name' => 'Slider'], ['name' => 'Disk'], ['name' => 'Disk Cover'], ['name' => 'Recoil ripcord'], ['name' => 'Skyhook']
]);

        //return ComponentType::create($request->all());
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

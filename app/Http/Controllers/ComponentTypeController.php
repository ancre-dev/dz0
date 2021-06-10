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
        //return ComponentType::all();
        return DB::table('component_types')
        ->select(DB::raw('component_types.*, COUNT(components.id) as totalComponents'))
        ->leftJoin('components','components.component_type_id','=','component_types.id')
        ->groupBy('component_types.id')
        ->get();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        return ComponentType::create($request->all());
        
        // return DB::table('component_types')->insert([
        //     ['name' => 'Main Parachute', 'fieldName' => 'mainParachute_id'], 
        // ['name' => 'Reserve Parachute', 'fieldName' => 'reserveParachute_id'], 
        // ['name' => 'AAD', 'fieldName' => 'aad_id'], 
        // ['name' => 'Main Lineset', 'fieldName' => 'mainLineset_id'], 
        // ['name' => 'D Bag', 'fieldName' => 'Dbag_id'], 
        // ['name' => 'Drogue', 'fieldName' => 'Drogue_id'], 
        // ['name' => 'Kill line', 'fieldName' => 'killLane_id'], 
        // ['name' => 'Drogue Bridle upper', 'fieldName' => 'drogueBridleUpper_id'], 
        // ['name' => 'Drogue Bridle lower', 'fieldName' => 'drogueBridleLower_id'], 
        // ['name' => 'Closing loop', 'fieldName' => 'closingLoop_id'], 
        // ['name' => 'Risers', 'fieldName' => 'risers_id'], 
        // ['name' => 'Toggles', 'fieldName' => 'toggles_id'], 
        // ['name' => 'reserve handle', 'fieldName' => 'reserveHandle_id'], 
        // ['name' => 'cutaway handle', 'fieldName' => 'cutawayHandle_id'], 
        // ['name' => 'Freebag', 'fieldName' => 'freebag_id'], 
        // ['name' => 'Reserve Pilot Chute', 'fieldName' => 'reservePilotChute_id'], 
        // ['name' => 'Slider', 'fieldName' => 'slider_id'], 
        // ['name' => 'Disk', 'fieldName' => 'disk_id'], 
        // ['name' => 'Disk Cover', 'fieldName' => 'diskCover_id'], 
        // ['name' => 'Recoil ripcord', 'fieldName' => 'recoilRipcord_id'], 
        // ['name' => 'Skyhook','fieldName' => 'sliderBumpers_id']
        // ]);

        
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
        $all = [
            ['name' => 'Main Parachute', 'fieldName' => 'mainParachute_id'], 
            ['name' => 'Reserve Parachute', 'fieldName' => 'reserveParachute_id'], 
            ['name' => 'AAD', 'fieldName' => 'aad_id'], 
            ['name' => 'Main Lineset', 'fieldName' => 'mainLineset_id'], 
            ['name' => 'D Bag', 'fieldName' => 'Dbag_id'], 
            ['name' => 'Drogue', 'fieldName' => 'Drogue_id'], 
            ['name' => 'Kill line', 'fieldName' => 'killLane_id'], 
            ['name' => 'Drogue Bridle upper', 'fieldName' => 'drogueBridleUpper_id'], 
            ['name' => 'Drogue Bridle lower', 'fieldName' => 'drogueBridleLower_id'], 
            ['name' => 'Closing loop', 'fieldName' => 'closingLoop_id'], 
            ['name' => 'Risers', 'fieldName' => 'risers_id'], 
            ['name' => 'Toggles', 'fieldName' => 'toggles_id'], 
            ['name' => 'reserve handle', 'fieldName' => 'reserveHandle_id'], 
            ['name' => 'cutaway handle', 'fieldName' => 'cutawayHandle_id'], 
            ['name' => 'Freebag', 'fieldName' => 'freebag_id'], 
            ['name' => 'Reserve Pilot Chute', 'fieldName' => 'reservePilotChute_id'], 
            ['name' => 'Slider', 'fieldName' => 'slider_id'], 
            ['name' => 'Disk', 'fieldName' => 'disk_id'], 
            ['name' => 'Disk Cover', 'fieldName' => 'diskCover_id'], 
            ['name' => 'Recoil ripcord', 'fieldName' => 'recoilRipcord_id'], 
            ['name' => 'Skyhook','fieldName' => 'sliderBumpers_id']
        ];

        foreach ($all as $type) {

            $affected = DB::table('component_types')
                    ->where('name', '=', $type['name'])
              ->update(['fieldName' => $type['fieldName'] ]);
            
        }

        return $all;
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

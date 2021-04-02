<?php

namespace App\Http\Controllers;

use App\Component;
use Illuminate\Http\Request;

class ComponentController extends Controller
{
    /**
     * Display a listing of the component.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
         return Component::all()->load('component_type','rigs');

    }

    /**
     * Store a newly created component in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        
        for($i = 1; $i <= $request->qty; $i++){

            $tmp = $request->all();
            $tmp["name"] = $tmp["name"] ?  $tmp["name"] . " " . $i : $i;

            Component::create($tmp);

        }

        return $request->all();
    }

    /**
     * Display the specified component.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Update the specified component in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $component = Component::find($id);
        return $component->update($request->all());
    }

    /**
     * Remove the specified component from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}

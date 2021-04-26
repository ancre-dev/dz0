<?php

namespace App\Http\Controllers;

use App\Component;
use Illuminate\Http\Request;
use Carbon\Carbon;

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

            $madeDate = new Carbon($tmp['madeDate']);


            switch ($tmp['intervalType']) {

                case 'days':
                    $tmp["nextInspectionDate"] = $madeDate->addDays($tmp['interval']);
                break;

                case 'months':
                    $tmp["nextInspectionDate"] = $madeDate->addMonths($tmp['interval']);
                break;

                case 'years':
                $tmp["nextInspectionDate"] = $madeDate->addYears($tmp['interval']);

                break;
            }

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
        $component = Component::find($id);

        $interval = new DateInterval('P180D');
        $start = new DateTime($component->madeDate);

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


    public function updateStatus(Request $request, $id)
    {
        $component = Component::find($id);
         $component->update(['status' => $request->status]);

         if ($request->updateRig ){
                  $component->rigs()->update(['status' => $request->status]);
              }

         return $component->updateRig;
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

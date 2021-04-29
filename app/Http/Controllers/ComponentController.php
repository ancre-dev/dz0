<?php

namespace App\Http\Controllers;

use App\Component;
use Illuminate\Http\Request;
use Carbon\Carbon;
use DateTime;
use DatePeriod;
use DateInterval;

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
            $interval = false;


            switch ($tmp['intervalType']) {

                case 'days':
                    $interval = 'P'.$tmp['interval'].'D';

                break;

                case 'months':
                    $interval = 'P'.$tmp['interval'].'M';

                break;

                case 'years':
                    $interval = 'P'.$tmp['interval'].'Y';
                break;
            }



    if ($interval) {

        $start = new DateTime($tmp['madeDate']);
        $end = new DateTime();
        $interval = new DateInterval($interval);

        $days = new DatePeriod($start, $interval, $end);
            
        foreach ($days as $day) {
            
                $lastOcurrance = $day->format("Y-m-d");
            }
            
        $last = new Carbon($lastOcurrance);
        $today = new Carbon($end);

        

        //var_dump($last->addDays($tmp['interval']));

        switch ($tmp['intervalType']) {

                case 'days':
                   
                   $tmp["nextInspectionDate"] = $last->addDays($tmp['interval']);
                break;

                case 'months':
                  
                    $tmp["nextInspectionDate"] = $last->addMonths($tmp['interval']);
                break;

                case 'years':
                    
                $tmp["nextInspectionDate"] = $last->addYears($tmp['interval']);

                break;
            }

          //  return  $last->addDays($tmp['interval'])->diffInDays($today);
     //$diff = $tmp['interval'] - $today->diffInDays($last); 

            //return //$today->addDays($diff);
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
        $end = new DateTime();


        $days = new DatePeriod($start, $interval, $end);


        foreach ($days as $day) {
           
            //$dates[] = $day->format("Y-m-d");

            $lastOcurrance = $day->format("Y-m-d");

          }

   // $lastOcurrance = end($dates);
    $last = new Carbon($lastOcurrance);
    $today = new Carbon($end);

          var_dump($last);
return  $last->addDays(180)->diffInDays($today);

    
        //return [$start, $interval, $end];
       // return $plusInt;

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
            return Component::destroy($id);
    }
}

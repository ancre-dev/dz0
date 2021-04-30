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

        $tmp = $request->all();

        
        $startDate = $request->lastInspectionDate ? $request->lastInspectionDate : $request->madeDate;

        $nextInspectionDate = $this->getnextInspectionDate($startDate, $request->interval, $request->intervalType);

        for($i = 1; $i <= $request->qty; $i++) {

            $tmp = $request->all();

            
            $tmp["name"] = $tmp["name"] ?  $tmp["name"] . " " . $i : $i;
            $tmp["nextInspectionDate"] = $nextInspectionDate;

            Component::create($tmp);

        } 

        return $tmp;
      
    }


    public function getNextInspectionDate($startDate, $intervalNum, $intervalType)
    {

            $madeDate = new Carbon($startDate);
            $interval = false;


            switch ($intervalType) {

                case 'days':
                    $interval = 'P'.$intervalNum.'D';

                break;

                case 'months':
                    $interval = 'P'.$intervalNum.'M';

                break;

                case 'years':
                    $interval = 'P'.$intervalNum.'Y';
                break;
            }

        $nextInspectionDate = null;

        if ($interval) {

            $start = new DateTime($startDate);
            $end = new DateTime();
            $interval = new DateInterval($interval);

            $days = new DatePeriod($start, $interval, $end);
                
            foreach ($days as $day) {
                
                    $lastOcurrance = $day->format("Y-m-d");
                }
                
            $last = new Carbon($lastOcurrance);
            $today = new Carbon($end);

            

            switch ($intervalType) {

                    case 'days':
                       
                       $nextInspectionDate  = $last->addDays($interval);
                    break;

                    case 'months':
                      
                        $nextInspectionDate = $last->addMonths($interval);
                    break;

                    case 'years':
                        
                        $nextInspectionDate = $last->addYears($interval);

                    break;
                }

              
        }

        return $nextInspectionDate;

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

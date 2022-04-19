<?php

namespace App\Http\Controllers;

use App\Component;
use Illuminate\Http\Request;
use Carbon\Carbon;
use DateTime;
use DatePeriod;
use DateInterval;

use Illuminate\Support\Facades\DB; 
use Illuminate\Database\Eloquent\Builder;

class ComponentController extends Controller
{
    /**
     * Display a listing of the component.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()

    {
        //DB::enableQueryLog(); // Enable query log
         return Component::with('component_type','rig')
         ->orderBy('jumpsLeft','ASC')
         ->orderBy('nextInspectionDate','ASC')
         ->get();
          //dd(DB::getQueryLog()); 
    }


    public function updateJumpsCount(Request $request, $action)
    {


//DB::enableQueryLog(); // Enable query log
        $packedRigs = collect($request->all())->each(function ($packedRig, $k) use($action){

             
            // $components = Component::whereHas('rigs', function (Builder $query) use ($packedRig, $action) {
            //     $query->where('rigs.id', $packedRig['rig_id']);
            // })->get(); 


            $components = Component::where('rig_id','=',$packedRig['rig_id'])->get();

            $jobs = $packedRig['jobs'];

            $newValues = $components->each( function($item, $key) use ($jobs, $action) {

                if($action == 'add')
                {                    

                    $item->jumpsLeft = $item->jumpsLeft ? $item->jumpsLeft - $jobs : 0;
                    $item->jumps = $item->jumps ? $item->jumps + $jobs : $jobs;

                 } else {


                    $item->jumpsLeft = $item->jumpsLeft ? $item->jumpsLeft + $jobs : 0;
                    $item->jumps = $item->jumps ? $item->jumps - $jobs : $jobs;

                 }

            });


            $components->each(function ($c, $k) use ($newValues) { $c->update([

                    'jumpsLeft' => $newValues[$k]->jumpsLeft ?? null,
                    'jumps' => $newValues[$k]->jumps ?? null, 
                ]);

            });


        });
    return $packedRigs;
    // dd(DB::getQueryLog()); 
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

        $nextInspectionDate = $this->getNextInspectionDate($startDate, $request->interval, $request->intervalType);

        for($i = 1; $i <= $request->qty; $i++) {

            $tmp = $request->all();

            
            $tmp["name"] = $tmp["name"] ?  $tmp["name"] . " " . $i : $i;
            $tmp["nextInspectionDate"] = $nextInspectionDate;
            $tmp['jumpsLeft'] = $tmp['jumpNumCheck'];

            Component::create($tmp);

        } 

        return $tmp;
      
    }


    public function getNextInspectionDate($startDate, $intervalNum, $intervalType)
    
    {

            $madeDate = new Carbon($startDate);
            $interval = false;

            $start = new DateTime($startDate);
            $end = new DateTime();


        if ($intervalNum > 0 )

            {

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
            
                        
                        $interval = new DateInterval($interval);
            
                        $days = new DatePeriod($start, $interval, $end);
                            
                        foreach ($days as $day) {
                            
                                $lastOcurrance = $day;
                            }
                        $lastOcurrance = $lastOcurrance->format("Y-m-d");
            
                        $last = new Carbon();
                        $today = new Carbon($end);
            
            
                        switch ($intervalType) {
            
                                case 'days':
                                   $nextInspectionDate  = $last->addDays($intervalNum);
            
                                break;
            
                                case 'months':
                                  
                                    $nextInspectionDate = $last->addMonths($intervalNum);
                                break;
            
                                case 'years':
                                    
                                    $nextInspectionDate = $last->addYears($intervalNum);
            
                                break;
                            }
            
                          
                    }

                } else {

                    $nextInspectionDate = $end;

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


    public function reset(Request $request, $id)
    {
        $component = Component::find($id);
        $jumpNumCheck = $component->jumpNumCheck;

        $today = date('Y-m-d');


        $nextInspectionDate = $this->getNextInspectionDate($today, $component->interval, $component->intervalType);


            $updated = $component->update([
                     'nextInspectionDate' => $nextInspectionDate,
                     'lastInspectionDate' => $today,
                     'lastCheckNotes' => $request->lastCheckNotes,
                     'jumps' => 0, 
                     'jumpsLeft' => $jumpNumCheck
                 ]);

            $component->component_logs()->create([
                'notes' => $request->lastCheckNotes,
                'checkDate' => $today
            ]);

            return [
                'nextInspectionDate' => $nextInspectionDate->format('d M Y'),
                'lastInspectionDate' => $today,
                'jumps' => 0, 
                'jumpsLeft' => $jumpNumCheck
            ];


        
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

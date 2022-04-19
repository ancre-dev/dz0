<?php

namespace App\Http\Controllers;

use App\Rig;
use App\Component;
use Carbon\Carbon;
use DateTime;
use DatePeriod;
use DateInterval;

use Illuminate\Support\Facades\DB; 
use Illuminate\Http\Request;

class RigController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //return Rig::with('components')->get();
        //  DB::enableQueryLog(); // Enable query log

        //$rigs = DB::table('rigs')
        


       //return 

       //return DB::table('rigs')
       return Rig::with('components')
        //->leftJoin('rigs','rigs.id','=','components.rig_id')
        ->leftJoin('components','components.rig_id','=','rigs.id')
        ->leftJoin('component_types','component_types.id','=','components.component_type_id')
        ->orderBy('components.nextInspectionDate','ASC')
        ->groupBy('rigs.id')
        ->get(['rigs.id', 'rigs.status', 'rigs.name as rig', 'rigs.name', 
            DB::raw('MIN(components.nextInspectionDate) as upcoming_inspection'), 
            DB::raw('MIN(components.jumpsLeft) as jumps_left'),
            ]);

      //  return $rigs->load('components');


        //dd(DB::getQueryLog());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $rig = Rig::create($request->all());


        Component::whereIn('id',$request->componentIDs)->update(['rig_id' => $rig->id]);

        return $rig;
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
        $rig = Rig::find($id);
        $rig->update($request->all());

        Component::whereIn('id',$request->componentIDs)->update(['rig_id' => $id]);

        return $rig;
    }


    public function updateStatus(Request $request, $id)
    {
        $rig = Rig::find($id);
        $rig->update(['status' => $request->status]);

        return $rig;
    }



    public function reset(Request $request, $id)
    {

        $rig = Rig::find($id);
        $lastCheckNotes = $request->lastCheckNotes;

        // $component = Component::find($id);
       

        $today = date('Y-m-d');

        //return $rig->components()->where('jumpNumCheck','=',25)
        return Component::where('rig_id','=', $id )->each(function ($component, $k) 

            use($today, $lastCheckNotes) {        

        $jumpNumCheck = $component->jumpNumCheck;
        $nextInspectionDate = $this->getNextInspectionDate($today, $component->interval, $component->intervalType);


            $updated = $component->update([
                     'nextInspectionDate' => $nextInspectionDate,
                     'lastInspectionDate' => $today,
                     'lastCheckNotes' => $lastCheckNotes,
                     'jumps' => 0, 
                     'jumpsLeft' => $jumpNumCheck
                 ]);

            $component->component_logs()->create([
                'notes' => $lastCheckNotes,
                'checkDate' => $today
            ]);


            }); //Exclude Reserve Parachute

            // return [
            //     'nextInspectionDate' => $nextInspectionDate->format('d M Y'),
            //     'lastInspectionDate' => $today,
            //     'jumps' => 0, 
            //     'jumpsLeft' => $jumpNumCheck
            // ];


        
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
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $rig = Rig::find($id);

        //$rig->components()->detach();
        Component::where('rig_id','=',$id)->update(['rig_id' => 0]);
        
        return $rig->destroy($id);
    }
}

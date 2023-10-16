<?php

namespace App\Http\Controllers;

use App\Pilot;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Bouncer;

class PilotController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (Bouncer::is(Auth::user())->a('pilot')) {
            //return Auth::user();
            return Pilot::where('user_id','=', Auth::user()->id)->get();
        }
        else 
        { return Pilot::orderBy('status','DESC')->orderBy('created_at','DESC')->get(); }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {



        return Pilot::create($request->all());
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


    public function detail(Request $request)

    {   
        $filterLoggedInPilot = " ";

        if (Bouncer::is(Auth::user())->an('pilot'))

        { $filterLoggedInPilot = " AND p.user_id = " . Auth::user()->id; }

        $filter =  isset($request->filter) ? json_decode($request->filter) : null;

        $query = 'SELECT date(f.created_at) as loadDate, p.id, p.name, COUNT(f.pilot_id) as completed
        from flights f
        INNER join pilots p ON p.id = f.pilot_id 
        WHERE date(f.created_at) >= "'.$filter->range[0].'" AND date(f.created_at) <= "'.$filter->range[1].'" and f.status = 4 
        '.$filterLoggedInPilot.' 
        GROUP BY date(f.created_at), f.pilot_id
        ORDER BY p.name, f.created_at DESC';
//DB::enableQueryLog(); // Enable query log

        $detail = DB::select( DB::raw($query));
//dd(DB::getQueryLog());
        //return DB::getQueryLog();
        return $detail;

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
        $pilot = Pilot::find($id);
        $pilot->update($request->all());

        return $pilot;
    }

    public function updateStatus(Request $request, $id)
    {
        $pilot = Pilot::find($id);
         $pilot->update(['status' => $request->status]);

         
         return $pilot;
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        return Pilot::destroy($id);
    }
}

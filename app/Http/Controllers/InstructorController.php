<?php

namespace App\Http\Controllers;

use App\Instructor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

use Illuminate\Support\Facades\Auth;
use Bouncer;

class InstructorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (Bouncer::is(Auth::user())->an('instructor')) {
            
            return Instructor::where('user_id','=', Auth::user()->id)->get();
        } else {
        return Instructor::orderBy('status','DESC')->orderBy('created_at','DESC')->get();
        }
    }




    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        return Instructor::create($request->all());
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

    
    }



        public function detail(Request $request)
    {

        $filterLoggedInInstructor = " ";

        if (Bouncer::is(Auth::user())->an('instructor'))

        { $filterLoggedInInstructor = " AND i.user_id = " . Auth::user()->id; }

        $filter =  isset($request->filter) ? json_decode($request->filter) : null;

        $query = 'SELECT date(j.startTime) as startTime, i.id, i.name, COUNT(j.instructor_id) as jumps,
            SUM( IF(c.weight >= 210, 1, 0)) as wc,
            SUM( IF(c.weight >= 230, c.weight - 230, 0) ) as wc2
                            
            FROM jumps j
            LEFT join customers c ON j.customer_id = c.id
            INNER JOIN instructors i ON j.instructor_id = i.id
            
        WHERE date(startTime) >= "'.$filter->range[0].'" AND date(startTime) <= "'.$filter->range[1].'" and j.status = 4 
        '.$filterLoggedInInstructor.' 
        GROUP BY date(j.startTime), j.instructor_id
        ORDER BY i.name, j.startTime DESC';

//DB::enableQueryLog(); // Enable query log
            
        $detail = DB::select( DB::raw($query));
//dd(DB::getQueryLog());

        // collect($detail)->map(function ($d) {
        //         $d->wc1 = intval($d->wc1);
        //         $d->wc2 = intval($d->wc2);
        //     });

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
        $instructor = Instructor::find($id);
        $instructor->update($request->all());

        return $instructor;
    }


    public function updateStatus(Request $request, $id)
    {
        $instructor = Instructor::find($id);
         $instructor->update(['status' => $request->status]);

         
         return $instructor;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        return Instructor::destroy($id);
    }
}

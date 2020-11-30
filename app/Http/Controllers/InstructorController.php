<?php

namespace App\Http\Controllers;

use App\Instructor;
use Illuminate\Http\Request;

class InstructorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Instructor::all();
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



        public function detail($id)
    {

        $filter =  isset($request->filter) ? json_decode($request->filter) : null;

        $query = 'SELECT i.name, COUNT(j.instructor_id) as jumps, 
        SUM( IF(j.overweight >= 35 && j.overweight <= 35,1, 0) ) as wc1,
        SUM( IF(j.overweight >= 50,1, 0) ) as wc2, i.id as detail
        from jumps j
        INNER join instructors i ON i.id = j.instructor_id 
        WHERE date(startTime) >= "'.$filter->range[0].'" AND date(startTime) <= "'.$filter->range[1].'" and j.status = 4
        GROUP BY j.instructor_id
        ORDER BY i.name ASC';

        $detail = DB::select( DB::raw($query));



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

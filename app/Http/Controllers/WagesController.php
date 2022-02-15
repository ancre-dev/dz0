<?php

namespace App\Http\Controllers;
use App\Wage;

use Illuminate\Http\Request;
use Bouncer;

class WagesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth()->user();

        if (Bouncer::is($user)->a('admin', 'manager') )
        { 
            return Wage::with('tasks')->get(); 

        } else {

            return Auth()->user()->id;
            return Wage::with('tasks')->where('user_id','=',Auth()->user()->id)->get(); 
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
        

            $wage = Wage::create($request->all());

            return $wage->tasks()->attach($request->tasks);

        

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($date)
    {
        $filter_date = $date && $date != 'today'  ? $date : date('Y-m-d');

        return Wage::with('user','tasks')->get();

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
        $wage = Wage::update($request->all());
        return $wage->tasks()->attach($request->tasks);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // return Wage::destroy($id);
    }
}

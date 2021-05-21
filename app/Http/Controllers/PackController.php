<?php

namespace App\Http\Controllers;

use App\Pack;
use App\PackingJob;

use Illuminate\Support\Facades\DB; 
use Illuminate\Http\Request;

class PackController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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

        $p = Pack::find($id);
  
        $report = PackingJob::where('packDate', $p->packDate)->get();

        $minusJumps = $report[0]->jobs - $p->jobs;
        $disc = $report[0]->discrepancy + $p->jobs;
        

         if ( $report->toQuery()->update([
            'jobs' => $minusJumps,
            'discrepancy' => $disc
        ]) ) {

                return Pack::destroy($id);

         }   else {
                return response('There was an error try again', 500);
         }
    }
}

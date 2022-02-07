<?php

namespace App\Http\Controllers;

use Bouncer;
use Silber\Bouncer\Database\Ability;
use Illuminate\Http\Request;
use App\User;


class AbilitiesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {


         // Bouncer::allow('test title')->to('sales-access');
        //  Bouncer::allow('pilot')->to('aircraft-logs-mgmt');
        //  Bouncer::allow('packer')->to('packing-jobs-mgmt');


        if (Bouncer::is(auth()->user())->a('admin','manager'))

            return Ability::all()->pluck('name');

        else

       return auth()->user()->getAbilities()->pluck('name');
       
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
        //
    }
}

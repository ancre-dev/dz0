<?php

namespace App\Http\Controllers;

use App\Jump;
use App\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JumpController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $customers = DB::table('customers')
            ->leftJoin('jumps', 'customers.id', '=', 'jumps.customer_id')
            ->whereDate('startTime', '>=', date('Y-m-d'))
            ->get(); 
        //return Jump::all();

        return $customers;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        
        return Jump::create($request->all());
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


        $jump = Jump::find($id);


        $jump->instructor_id = $request->instructor_id;
        $jump->agent_id = $request->agent_id;
        $jump->status = 2; //completed
        $jump->overweight = $request->overweight;
        $jump->discount = $request->discount;
        $jump->price = $request->price;
        $jump->paymentMethod = $request->paymentMethod;
        $jump->transport = $request->transport;


        $jump->customer->fullName = $request->fullName;
        $jump->customer->emailAddress = $request->emailAddress;
        $jump->customer->weight = $request->weight;
        $jump->customer->height = $request->height;
        $jump->customer->IDnumber = $request->IDnumber;
        $jump->customer->dateOfBirth = $request->dateOfBirth;
        $jump->customer->gender = $request->gender;
        $jump->customer->address1 = $request->address1;
        $jump->customer->city = $request->city;
        $jump->customer->state = $request->state;
        $jump->customer->postcode = $request->postcode;
        $jump->customer->countryCode = $request->countryCode;
        $jump->customer->phoneNumber = $request->phoneNumber;
        $jump->customer->previousJumps = $request->previousJumps;
        $jump->customer->uspaNum = $request->uspaNum;

        $jump->push();
        
        return $jump;

        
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

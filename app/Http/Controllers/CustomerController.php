<?php

namespace App\Http\Controllers;

use App\Customer;
use App\Jump;
use Illuminate\Http\Request;
//use mikehaertl\pdftk\Pdf; 


use Illuminate\Support\Facades\Log;


class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
           return Customer::all();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $item = $request->item['customer'];
        
        //$customer = Customer::create(['emailAddress' => $request->customer['emailAddress']]);

        //$newc = ['emailAddress' => $item['customer']['emailAddress']];

        $newc = array();


        $newc['fullName'] = $item['firstName'] . " ".$item['lastName'];
        $newc['emailAddress'] = $item['emailAddress'];
        $newc['phoneNumber'] = $item['phoneNumbers'][0]['number'];
        $newc['gender'] = $item['gender'];

        if ( array_key_exists("dateOfBirth", $item) ) 
            $newc['dateOfBirth'] = date("Y-m-d", strtotime($item['dateOfBirth']));


        $address = array("address1","city","countryCode","state","postcode");

        foreach ( $address as $k ) {

            if ( array_key_exists($k, $item['streetAddress']) ) {

                $newc[$k] = $item['streetAddress'][$k];

            }
        }


        $customer = Customer::create($newc);
        
        $jump = new Jump;
        $jump->startTime = date("Y-m-d H:i:s", strtotime($request->item['startTime']));
        return $customer->jumps()->save($jump);


    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $customer = Customer::find($id);
        
        return $customer;
    }


    //     public function fill() 
    // {

    
    //         // Get data
    //         $pdf = new Pdf('digital_waiver2019.pdf');

    //         // return ($pdf->fillForm([
    //         //     'Full Name'=>'sanjay',
    //         //     'Photo Identification Number (License/Passport)' => 'G14626555',
    //         //     'Sex/Gender' => "Female"

    //         // ])
    //         //     ->needAppearances()
    //         //     ->send('dfilled.pdf'));

    //         //Check for errors
    //         if (!$pdf->fillForm([
    //             'Full Name'=>'sanjay',
    //             'Photo Identification Number (License/Passport)' => 'G14626555',
    //             'Sex/Gender' => "Female"

    //         ])
    //             ->needAppearances()
    //             ->send('dfilled.pdf')) {

    //             $error = $pdf->getError();
    //             var_dump($error);
    //             echo "Error";
    //         }

    // }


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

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



        //$item = $request->item;

//dd(gettype($request));
        //$customer = new Customer();
        $customer = Customer::create();
        

        $item = (object)$request->item['customer'];

        
        $customer->fullName = $item->firstName . " ".$item->lastName;
        $customer->emailAddress = $item->emailAddress;
        $customer->phoneNumber = $item->phoneNumbers[0]['number'];
        $customer->gender = $item->gender;

        if (property_exists($item, 'dateOfBirth'))
        $customer->dateOfBirth = date("Y-m-d", strtotime($item->dateOfBirth));

        $address = array("address1","city","countryCode","state","postcode");

        foreach ( $address as $k ) {

            if ( array_key_exists($k, $item->streetAddress) ) {

                $customer->$k = $item->streetAddress[$k];

            }


        }

      //  $data = $item->only($customer->getFillable());
       // $customer->save();


        //$newc = ['emailAddress' => $item['customer']['emailAddress']];

        //$newc = $item['customer']; dd($item);
        // dd($request->item['customer']);
         //$customer = Customer::create();

dd($customer);
        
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

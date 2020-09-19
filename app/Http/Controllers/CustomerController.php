<?php

namespace App\Http\Controllers;

use App\Customer;
use App\Jump;
use App\Load;
use Illuminate\Http\Request;
use mikehaertl\pdftk\Pdf;  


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

     From bookeo
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     *
     * The client uses bookeo.com as their booking system
     * This is the endpoint that their webhook calls whenever there is a new booking
     * https://www.bookeo.com/api/webhooks/
     *
     */
    public function store(Request $request)
    {


        $item = $request->item['customer'];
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


        $booking = $request->item;

         $jump = new Jump;




         $jump->startTime = date("Y-m-d H:i:s", strtotime($booking['startTime']));

        $jump->price = $booking['price']['totalGross']['amount'];

        $bookeo_fields = ['productId', 'productName', 'bookingNumber','paymentMethod', 'transport', 'creationAgent'];

        foreach ( $bookeo_fields as $b ) {

         if (array_key_exists($b, $booking))
           $jump->$b = $booking[$b];

        }


        switch ($booking['productId']) {

            case '41556Y6CJRH1735A07AC58_MFAPYKWW': //naked
                $jump->code = 'NS';
                break;
                
            case '41556Y6CJRH1735A07AC58_PNUXUNMH': //canyon
                $jump->code = 'CExp';
                break;
            case '41556Y6CJRH1735A07AC58_XTLJMYUJ': //extreme
                $jump->code = 'EExp';
                break;
            default:
                $jump->code = '';
                break;
        }


        // $customer->jumps()->save($jump);

        //  $category = Category::find([3, 4]);
        // $product->categories()->attach($category);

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
     * Generates Digital Waiver to be signed by hardware 
     * See  routes/web.php Id like to keep that download file functionality along with the api and the vue front end
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */


        public function fill($pdf,$id) 
    {   

            $c = Customer::find($id);
    
            $filename = str_replace(" ","_",$c->fullName) . str_replace(" ","_",$c->created_at) . ".pdf";


            // Get data
            $pdf = new Pdf($pdf . ".pdf");


            $dob=date_create($c->dateOfBirth);

            
            if (!$pdf->fillForm([
                'Full Name'=> $c->fullName,
                'Photo Identification Number (License/Passport)' => $c->IDnumber,
                'State/Country of License/Passport' => $c->state ."/". $c->countryCode,
                'Birth Date' => date_format($dob,"m/d/Y"),
                'Sex/Gender' => $c->gender,
                'Weight' => $c->weight,
                'Height' => $c->height,
                'Street' => $c->address1,
                'City' => $c->city,
                'State' => $c->state,
                'Zipcode' => $c->postcode,
                'Country' => $c->countryCode,
                'Phone Number' => $c->phoneNumber,
                'Email Address' => $c->emailAddress,
                // 'Number of Previous Jumps' => $c->previousJumps,
                // 'USPA Number' => $c->uspaNum,

            ])
                ->needAppearances()
                ->send($filename)) {

                $error = $pdf->getError();
                
                echo "Error";
            }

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

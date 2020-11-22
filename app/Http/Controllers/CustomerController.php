<?php

namespace App\Http\Controllers;

use App\Customer;
use App\Product;
use App\Jump;
use App\Load;
use App\Client;
use Illuminate\Http\Request;
use mikehaertl\pdftk\Pdf;  
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;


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

        return Customer::with(['jumps' => function ($query) {
            return $query->where('status', '=', 1);
            
        }])->get();
 

           // Customer::with('jumps','merch')
           //->leftJoin('jumps', 'customers.id', '=', 'jumps.customer_id')
           //->where('jumps.status' ,'>' , 1)
           //->where('id' ,'=' , 184)
           //->whereDate('jumps.startTime', '=', date('Y-m-d'))
          //  ->get();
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
    public function store(Request $request, $uuid)
    {

        $client = Client::find($uuid);
            
 

        if (!$client) {
            return response('Invalid URL', 404);
        } {

            $booking = $request->item !== null ? $request->item : $request->all();
            $products = $this->getProducts();
            
            $newc = array();
            $newc['client_id'] = $uuid;



            if( array_key_exists('participants', $booking) ) { 
            
                return $this->getparticipants($newc, $booking, $uuid, $products);

            } elseif( array_key_exists('customer', $booking) ) {


                $item = $booking['customer'];
                $newc = $this->getdetails($newc, $item);



            } else {

                $newc['fullName'] = $booking["title"];

            }
            

            return $this->savetodb($newc, $booking, $uuid, $products);

        }


    }


    /**
     * Batch import from bookeo.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function import(Request $request, $uuid)
    {
        
        $client = Client::find($uuid);

            if (!$client) {
                return response('Invalid URL', 404);
            } else {
                

                    if ( $request->data ) {

                        $products = $this->getProducts();

                        $bookeo_customers = [];
                        $newc = ['client_id' => $uuid];
                        $bookings = $request->data;
                        


                        foreach ($bookings as $b) {


                            if( array_key_exists('participants', $b) ) { 
            

                                $bookeo_customers[] = $this->getparticipants($newc, $b, $uuid, $products);


                            } else {

                                $newc['fullName'] = $b['title'];
                                $bookeo_customers[] = $this->savetodb($newc, $b, $uuid, $products);

                            }



                        }

                        return $bookeo_customers;


                    } else {
                        return response('Empty Body Not Allowed', 404);
                    }

                
            }
    }

    private function getparticipants($newc, $booking, $uuid, $products) {

                $participants = [];

                $bookeo_par = $booking['participants']['details'];


                

                foreach ($bookeo_par as $participant) {


                    if ( array_key_exists('personDetails', $participant) ){

                        $newc = $this->getdetails($newc, $participant['personDetails']);

                    } else {
                        $newc['fullName'] = $participant['personId'] . " ".$participant['categoryIndex'];
                    }

                    
                    
                    $participants[] = $this->savetodb($newc, $booking, $uuid, $products);
                }

                return $participants;
    }




    private function getdetails($newc, $item) {


            $newc['fullName'] = $item['firstName'] . " ".$item['lastName'];
            $newc['emailAddress'] = array_key_exists('emailAddress', $item) ? $item['emailAddress'] : '';
            $newc['phoneNumber'] = array_key_exists('phoneNumbers', $item) ? $item['phoneNumbers'][0]['number'] : '';
            $newc['gender'] = $item['gender'];

                if ( array_key_exists("dateOfBirth", $item) ) 
                    $newc['dateOfBirth'] = date("Y-m-d", strtotime($item['dateOfBirth']));


                $address = array("address1","city","countryCode","state","postcode");

                foreach ( $address as $k ) {

                    if ( array_key_exists($k, $item['streetAddress']) ) {

                        $newc[$k] = $item['streetAddress'][$k];

                    }
                }
        

        return $newc;

    }


    private function savetodb($newcustomer, $booking, $uuid, $products) {

            $customer = Customer::create($newcustomer);
            $jump = new Jump;


            $jump->client_id = $uuid;


            date_default_timezone_set('America/Phoenix');
             $jump->startTime = date("Y-m-d H:i:s", strtotime($booking['startTime']));


            $jump->price = $booking['price']['totalGross']['amount'];


            $bookeo_fields = ['productId', 'productName', 'bookingNumber','paymentMethod', 'transport', 'creationAgent'];

            foreach ( $bookeo_fields as $b ) {

             if (array_key_exists($b, $booking))
               $jump->$b = $booking[$b];

            }

            
            $jump->code = $products[$booking['productId']];

            return $customer->jumps()->save($jump);

    }


    /**
     * Find jumps
     *
     * @param  array  $request
     * @return $jumps
     */
    public function search(Request $request) {

     if($request->filter) {


        $range = json_decode($request->filter);
        $from = date($range->start);
        $to = date($range->end . " 23:59:00");


          $customers = DB::table('jumps')
            ->leftJoin('customers', 'customers.id', '=', 'jumps.customer_id')
            ->whereRaw("startTime >= '".$from."' && startTime <= '".$to."'")
              ->orderBy('startTime','DESC')
              ->get(); 

         } else {

            $currentMonth = date('m');

          $customers = DB::table('jumps')
            //->leftJoin('jumps', 'jumps.customer_id', '=', 'customers.id')
            ->leftJoin('customers', 'customers.id', '=', 'jumps.customer_id')
            ->whereRaw('MONTH(startTime) = ? AND jumps.status != 1',[$currentMonth])
              ->orderBy('fullName','DESC')
              ->get();
         }


            collect($customers)->map(function ($c) {

            $c->startTime = date("d M Y", strtotime($c->startTime));
            });


        return $customers;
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

        //var_dump($customer->merch);
        
        return $customer->merch;
    }



    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function getmerch($id)
    {


        $customer = Customer::find($id);

        return $customer->merch->pluck('id');
         
    }


    public function shop(Request $request, $id)
    {

        $customer = Customer::find($id);
        $customer->merch()->attach($request->billItems);


        if(isset($request->billItems)) {

             $stock = DB::table('merches')
              ->whereIn('id', $request->billItems)
              ->where('category','=','merch')
              ->decrement('qty');

              }

        

         return $customer->merch;

    }





    public function withaddons()
    {

        $query ="SELECT customers.id as customer_id, jumps.startTime, GROUP_CONCAT(bills.merch_id) as billItems, jumps.id, customers.fullName, jumps.code, GROUP_CONCAT(merches.name) as names
        FROM `customers`
        LEFT JOIN jumps ON  jumps.customer_id = customers.id
        left JOIN bills ON bills.customer_id = customers.id
        left join merches on merches.id = bills.merch_id
        WHERE date(jumps.startTime) = CURDATE() AND jumps.status > 1
        GROUP BY bills.customer_id

        UNION
        (SELECT customers.id as customer_id, jumps.startTime, NULL as billItems, jumps.id, customers.fullName, jumps.code,
        NULL as names
        FROM `customers`
        LEFT JOIN jumps ON  jumps.customer_id = customers.id

        WHERE jumps.status > 1 AND date(jumps.startTime) = CURDATE()
        GROUP BY jumps.id
         ORDER BY jumps.startTime DESC)";



         $q = '(SELECT jumps.id, jumps.startTime, customers.id as customer_id, GROUP_CONCAT(bills.merch_id) as billItems, customers.fullName, jumps.code, GROUP_CONCAT(merches.name) as names, IF( jumps.status < 1, true, false) as incomplete 
FROM `customers`
LEFT JOIN jumps ON  jumps.customer_id = customers.id
left JOIN bills ON bills.customer_id = customers.id
left join merches on merches.id = bills.merch_id
WHERE date(startTime) = CURDATE()  AND jumps.status > 1 
GROUP BY bills.customer_id
ORDER BY DATE(jumps.startTime) ASC LIMIT 30)
UNION
(SELECT jumps.id,  jumps.startTime, customers.id as customer_id, NULL as billItems, customers.fullName, jumps.code, NULL as names, IF( jumps.status < 1, true, false) as incomplete 
FROM `customers`
LEFT JOIN jumps ON  jumps.customer_id = customers.id

WHERE date(startTime) = CURDATE() AND jumps.status > 1
GROUP BY jumps.id
 ORDER BY date(jumps.startTime) ASC) LIMIT 30';

 $q1 = "(SELECT jumps.id, jumps.startTime, customers.id as customer_id, GROUP_CONCAT(bills.merch_id) as billItems, customers.fullName, jumps.code, GROUP_CONCAT(merches.name) as names, IF( jumps.status < 3, true, false) as incomplete 
FROM `customers`
LEFT JOIN jumps ON  jumps.customer_id = customers.id
left JOIN bills ON bills.customer_id = customers.id
left join merches on merches.id = bills.merch_id
WHERE date(startTime) < CURDATE()
GROUP BY bills.customer_id
ORDER BY DATE(jumps.startTime) ASC LIMIT 30)
UNION
(SELECT jumps.id,  jumps.startTime, customers.id as customer_id, NULL as billItems, customers.fullName, jumps.code, NULL as names, IF( jumps.status < 3, true, false) as incomplete 
FROM `customers`
LEFT JOIN jumps ON  jumps.customer_id = customers.id

WHERE date(startTime) < CURDATE()
GROUP BY jumps.id
 ORDER BY date(jumps.startTime) ASC) LIMIT 30";

     
            $jumps = DB::select( DB::raw($q1));

            $jumps = collect($jumps)->unique('id');

            return $jumps->values()->all();
            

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


    private function getProducts() {

        $products = Product::all();

        $p = [];


            $products = $products->all();

            foreach ($products as $val) {

                $p[$val->productId] = $val->code;
                
            }

        return $p;
    }
}

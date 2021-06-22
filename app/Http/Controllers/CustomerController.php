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

use App\Mail\jumpCompleted;
use Illuminate\Support\Facades\Mail;


class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

      //DB::enableQueryLog(); // Enable query log
      //dd(DB::getQueryLog());

        //  Customer::with(['jumps' => function ($query) {
        //     return $query->where('status', '=', 1)
        //     ->whereDate('jumps.startTime', '=', date('Y-m-d'));
            
        // }])->where('id','<',300)->get();




        $customers = Customer::with('merch')->rightJoin('jumps', 'customers.id', '=', 'jumps.customer_id')
           ->whereDate('jumps.startTime', '=', date('Y-m-d'))
           ->get(['customers.fullName','jumps.id as jumpId','jumps.*','customers.*']);

        collect($customers)->map(function ($c) {
                $c->startTime = date("Y-m-d\TH:i:s", strtotime($c->startTime));

            });


        return $customers;
//dd(DB::getQueryLog());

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


        $num_participants = $booking['participants']['numbers'][0]['number'];



        if ( array_key_exists('details', $booking['participants']) )  {

            $bookeo_par = $booking['participants']['details'];


                  foreach ($bookeo_par as $participant) {


                    if ( array_key_exists('personDetails', $participant) ){

                        $newc = $this->getdetails($newc, $participant['personDetails']);

                    } else {
                        $newc['fullName'] = $participant['personId'] . " " .$participant['categoryIndex'];
                    }
                    
                    $participants[] = $this->savetodb($newc, $booking, $uuid, $products);
                }

              } else {

                 $bookingtitle = $booking['title'];

                  if($num_participants > 1) {

                    $bookingtitle = $bookingtitle ." (". $num_participants .") pax";

                  }

                  $newc['fullName'] = $bookingtitle;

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


public function storeWalkin($uuid)
    {

        $client = Client::find($uuid);
            
 

        if (!$client) {

            return response('Invalid URL', 404);
        } else {

           $newcustomer['fullName'] = 'Walk In';
           $newcustomer['client_id'] = $uuid;
           $customer = Customer::create($newcustomer);
          //$customer->customer_id = $customer->id;

         return $customer;

        }
    }

    private function savetodb($newcustomer, $booking, $uuid, $products) {

            $customer = Customer::create($newcustomer);
            $jump = new Jump;


            $jump->client_id = $uuid;


            date_default_timezone_set('America/Phoenix');
             $jump->startTime = date("Y-m-d H:i:s", strtotime($booking['startTime']));

            
            $group_total = $booking['price']['totalGross']['amount'];
            $num_participants = $booking['participants']['numbers'][0]['number'];
      
            $jump->price = $group_total / $num_participants;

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

        // $customer->merch->each(function ($item, $key) {

        //      //Discard Discounts
        //     if ( $item->pivot->price < 0 ) {

        //         $customer->merch()->detach($item->id);

        //     } elseif ( $item->category == 'pckg') {


        //         $affected = DB::table('bills')
        //         ->where('id', '=', [$item->id])
        //       ->update(['paymentStatus' => 'refunded']);

        //     }


        // });

        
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

        $extra_fields = ['id' => null,'name' => null, 'm_l' => null, 'colour'=> null, 'size'=> null, 'qty'=> null, 'category' => null, 'client_id' => null, 'created_at' => null, 'updated_at' => null,
        'code' => null, 'productId' => null];


        $items = collect($request->billItems)->keyBy('id');

        $charges = [];

        //remove merch fields not necessary for bills table

        foreach ($items as $id => $item) {

            $charges[$id] = array_diff_key($item, $extra_fields);
        }

        
        

        foreach ($charges as $ch) {

//var_dump($ch);            

             $ch['paymentMethod'] = $ch['paymentMethod'] ? $ch['paymentMethod'] : "CC";

        }

       // var_dump($charges);
       // return $charges;

        if( $customer->merch()->attach($charges) ) {

            

             $stock = DB::table('merches')
              ->whereIn('id', $customer->merch->pluck('id'))
              ->where('category','=','merch')
              ->decrement('qty');

            return $customer->merch;

        } else {
            
            return "ERROR";

        }

        

    }



    public function void(Request $request, $id)
    {

        $customer = Customer::find($id);

        $merch_id = $request->item["id"];
            

            $affected = DB::table('bills')
                ->where('merch_id', '=', $request->item["id"])
                ->where('customer_id', '=', $id)->get();


            $affected =  $affected->update([
                'paymentStatus' => 'refunded',
                'price' => -$affected->price

            ]);



        //IF im just removing from cart at checkin

            $stock = DB::table('merches')
              ->whereIn('id', [$merch_id])
              ->where('category','=','merch')
              ->increment('qty');
        

        return $affected;
         
    }

    public function refundJump($id)
    {


        $customer = Customer::find($id);

            //Discard Discounts
             if ($customer->merch()) {

            $discountIDs = DB::table('bills')
                ->where('customer_id', '=', $id)
                ->where('price','<',0)->pluck('merch_id');

                if ( !empty($discountIDs) ) {
                    $customer->merch()->detach($discountIDs);
                }
        }



                $affected = DB::table('bills')
                ->leftJoin('merches', 'bills.merch_id', '=', 'merches.id')
                ->where('bills.customer_id', '=', $id)
                ->where('merches.category','=','pckg')
              ->update(['paymentStatus' => 'refunded']);



        $jump = Jump::where('customer_id','=',$id)->update([
            'paymentMethod' => 'refunded'
        ]);

        return $jump;

    }




    public function refund($id) {

        $customer = Customer::find($id);


        // $purchased = DB::table('merches')
        //       ->whereIn('id', $customer->merch->pluck('id'))
        //       ->where('category','!=','merch')
        //       ->pluck('id');

        $jump = Jump::where('customer_id','=',$id);
        $jump->update([
            
            'paymentMethod' => 'refunded'
        ]);

        $stock = DB::table('merches')
              ->whereIn('id', $customer->merch->pluck('id'))
              ->where('category','=','merch')
              ->increment('qty');


       return $customer->merch()->detach();


    }



    public function payTogether(Request $request) {
        

        $jumpers = collect($request->jumpers);


        $customers = $jumpers->pluck('customer_id');
        $jumpers = $jumpers->pluck('id');

        $affected = DB::table('bills')
                    ->whereIn('customer_id', $customers)
                    ->update(['paymentStatus' => "paid"]);

        return DB::table('jumps')->whereIn('id', $jumpers)->update(array('status' => 2));

    }



    public function sendCertificates() {

     // DB::enableQueryLog(); // Enable query log

      $jumpers = DB::table('customers')
            ->leftJoin('jumps', 'customers.id', '=', 'jumps.customer_id')
            //->whereDate('startTime', '=', date('Y-m-d'))
            ->where('customer_id',[297])
            //->where('jumps.status', '=', 4)
            ->get([
              'customer_id', 
              DB::raw('fullName AS name'),
              DB::raw('emailAddress AS email'),
              db::raw('DATE(startTime) AS date')
            ])->keyBy('email');

            $c = null;

        foreach ($jumpers as $jumper) {

          $c = Customer::find($jumper->customer_id);
          
          Mail::to([$jumper->email])->send(new jumpCompleted($c));
           
        }
         


      // if ( Mail::to(['miryamfv@gmail.com'])->send(new jumpCompleted($c)) )

      //   {return true;}

      // else {return false;}
        

 //        try {

 //          Mail::to(['miryamfv@gmail.com'])->send(new jumpCompleted($c));


 //  // Mail::send('emails.completedJump', [
 //  //  'msg' => 'body',
 //  //  'name' => 'nombre',
 //  //  'email' => 'miryamfv@gmail.com',

 //  // ],

 //  //    function ($mail)  {
 //  //      $mail->from('dzmgmt@skydivegc.com', 'DZ MGMT');
 //  //      $mail->to('miryamfv@gmail.com')->subject('Contact Message');
 //  //    }

 //  //  );
 // // Catch the error
 // } catch(\Swift_TransportException $e){
 //    if($e->getMessage()) {
 //       dd($e->getMessage());
 //    } 

    
 //}


// dd(DB::getQueryLog());

    }



    public function withaddons()
    {

      
    $customer_fields = ['fullName', 'emailAddress', 'phoneNumber', 'gender', 'dateOfBirth','address1', "city","countryCode","state","postcode", 'weight','height'];


    $jump_fields = ['status', 'discount', 'productName', 'jumps.code', 'jumps.price', 'bookingNumber', 'instructor_id', 'agent_id', 'flight_id', 'tips', 'jumps.paymentMethod', 'transport','jumps.notes', 'creationAgent', 'jumps.group'];


    $billItems = "GROUP_CONCAT(CONCAT('{ id : "."', bills.id, '"." ,  paymentStatus : ', bills.paymentStatus, '"." , notes : "."', bills.notes, '"." , price : "."', bills.price, '"." , category : "."', merches.category, '"." , merch_id : "."', merches.id, '"." }'))";



     $q1 = "(SELECT jumps.id, jumps.startTime, customers.id as customer_id, ". $billItems ." as billItems, customers.fullName, jumps.code, " .implode(",", $customer_fields) .", ".implode(",", $jump_fields)." 
    FROM `customers`
    LEFT JOIN jumps ON  jumps.customer_id = customers.id AND jumps.status != 1
    left JOIN bills ON bills.customer_id = customers.id
    left join merches on merches.id = bills.merch_id 
    WHERE date(startTime) = '".date('Y-m-d')."' AND jumps.status != 1 AND ((merches.category != 'pckg' AND bills.paymentStatus = 'paid') OR bills.paymentStatus = 'credit')
    GROUP BY bills.customer_id, jumps.id
    ORDER BY DATE(jumps.startTime) ASC)
    UNION
    (SELECT jumps.id,  jumps.startTime, customers.id as customer_id, NULL as billItems, customers.fullName, jumps.code, " .implode(",", $customer_fields) .", ".implode(",", $jump_fields)." 
    FROM `customers`
    LEFT JOIN jumps ON  jumps.customer_id = customers.id

    WHERE date(startTime) = '".date('Y-m-d')."' AND jumps.status != 1
    GROUP BY jumps.id
     ORDER BY date(jumps.startTime) ASC)";

            
     //return $q1;
      //DB::enableQueryLog(); // Enable query log
      $jumps = DB::select( DB::raw($q1));
      //dd(DB::getQueryLog()); 
            $jumps = collect($jumps)->unique('id');

            $jumps->map(function ($c) {

                $b = $c->billItems;
                
                $b = str_replace('{ ', '{"', $b);
                $b = str_replace(' : ', '":"', $b);
                $b = str_replace(', ', '","', $b);
                $b = str_replace(' }', '"}', $b);
                $b ="[". $b . "]";
              
                $b = json_decode($b);
                
                $purchased = [];

                foreach ($b as $item) {

                    $trimed = [];


                    foreach ($item as $key => $value) {

                        $trimed[trim($key)] = trim($value);
                    }

                    $purchased[] = $trimed;
                }
                
                 $c->billItems = $purchased;

            }); 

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



    public function getCertificate($id) {

      $c = DB::table('customers')
            ->leftJoin('jumps', 'customers.id', '=', 'jumps.customer_id')
            ->leftJoin('instructors', 'instructors.id', '=', 'jumps.instructor_id')
            //->whereDate('startTime', '=', date('Y-m-d'))
            ->where('customer_id',[297])
            //->where('jumps.status', '=', 4)
            ->get([
              'customers.*',
              DB::raw('instructors.name AS instructor'),
              DB::raw('DATE(startTime) AS date')
            ]);

//return $c;
      $filename = str_replace(" ","_",$c[0]->fullName) . str_replace(" ","_",$c[0]->created_at) . ".pdf";


            $pdf = new Pdf("cert.pdf");


            $jumpDate = date_create($c[0]->date);

            
            if (!$pdf->fillForm([
                'fullName'=> $c[0]->fullName,
                'date' => date_format($jumpDate,"m/d/Y"),
                'instructor' => $c[0]->instructor,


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



    public function setBillTimes() {


        $jumps = DB::table('jumps')->whereDate('startTime', '<=', '2021-01-23')->get();

        // return Customer::with(['jumps' => function ($query) {
        //     return $query->whereDate('created_at', '<', '2021-01-23')
            
        // }])->get();


        foreach ($jumps as $c => $v) {

            $affected = DB::table('bills')
                    ->where('customer_id', '=', [$v->customer_id])
              ->update(['created_at' => $v->startTime]);
        }

        
        return $jumps;
        



    }
}

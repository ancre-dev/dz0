<?php

namespace App\Http\Controllers;

use DateTime;

use App\Jump;
use App\Customer;
use App\Product;
use App\Agent;
use App\Flight;
use App\Merch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Collection;

class JumpController extends Controller
{
    /**
     * Display a listing of the cource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($filter, Request $request)
    {


        if ( $filter == 'checked-in' ) {

           $customers = DB::table('customers')
           ->select(DB::raw('jumps.id as jumpId, code, startTime, fullName, customers.weight as customerW, instructors.name as instructorName, instructors.weight as instructorW, instructor_id as instructorId'))
            ->leftJoin('jumps', 'customers.id', '=', 'jumps.customer_id')
            ->leftJoin('instructors', 'instructors.id', '=', 'jumps.instructor_id')
            ->whereDate('startTime', '=', date('Y-m-d'))
            ->where('status', '=', 2)
            ->orderBy('startTime','ASC')
            ->get();

            collect($customers)->map(function ($c) {
                $c->startTime = date("h:i A", strtotime($c->startTime));
            });
    

         } else {

//DB::enableQueryLog(); // Enable query log
            // $customers = DB::table('jumps')
            //     ->leftJoin('customers', 'jumps.customer_id', '=', 'customers.id')
            //     ->leftJoin('bills', 'customers.id', '=', 'bills.customer_id')
            //     ->whereDate('startTime', '=', date('Y-m-d'))
            //     //->whereDate('startTime', '=', date('2020-12-31'))
            //     ->where('status', '=', 1)
            //     //->
            //     ->orderBy('startTime','ASC')
            //     ->get(['customers.id as customer_id','jumps.id', 'customers.*','jumps.*','bills.*']);
                //->toSql();
//dd(DB::getQueryLog()); 

            $customers = $this->withcredit();

            collect($customers)->map(function ($c) {
                $c->startTime = date("Y-m-d\TH:i:s", strtotime($c->startTime));
            });

        }
 

        return $customers;
    }

     /**
     * Assign jumps to a flight.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    function assign(Request $request, $id)
    {

         $affected = DB::table('jumps')
                    ->whereIn('id', $request->all())
              ->update(['status' => 3, 'flight_id' => $id]);

        
        
         return $this->getJson($id);
    }



    function unassign(Request $request, $id)
    {

         $affected = DB::table('jumps')
                    ->where('id', '=', $request->jumpId)
              ->update(['status' => 2, 'flight_id' => NULL]);

        return $this->getJson($id);
    }



    /**
     * Assign Instructor to a Jump.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    function assignInstructor(Request $request, $id)
    {

         $jump = DB::table('jumps')
                    ->where('id',$id)
              ->update(['status' => 3, 'flight_id' => $request->flightId,'instructor_id' => $request->selectedInstructor]);

         return $this->getJson($request->flightId);
    }


    function removeInstructor($id)
    {

         return DB::table('jumps')
                    ->where('id', $id)
              ->update(['instructor_id' => NULL]);

    }

    private function getJson($id) {

        $jumps = DB::table('jumps')
           ->select(DB::raw('jumps.id as jumpId, customers.id as customer_id, flight_id as flightId, instructor_id as instructorId, code, startTime, fullName, customers.weight as customerW, instructors.name as instructorName, instructors.weight as instructorW'))
            ->leftJoin('customers', 'customers.id', '=', 'jumps.customer_id')
            ->leftJoin('instructors', 'instructors.id', '=', 'jumps.instructor_id')
            
            ->where('jumps.flight_id', $id)
            ->orderBy('startTime','ASC')
            ->get()->toJson();


        $f = DB::table('flights')
                    ->where('id', '=', $id)
        ->update(['assigned_jumps' => $jumps]);
        
         return $jumps;

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $jump_fields = ["overweight", "paymentMethod", "price", "tips", "transport", "agent_id", "code", "discount","instructor_id","notes","creationAgent","startTime",'client_id'];


        $customer = Customer::create($request->all());
        $jump = new Jump;

        $jump->status = 1;


         foreach ( $jump_fields as $j ) {
         
           $jump->$j = $request->$j;
       }


        
        $newcustomer = $customer->jumps()->save($jump);


        $new = DB::table('jumps')
                ->leftJoin('customers', 'jumps.customer_id', '=', 'customers.id')
                ->where('customers.id',$newcustomer->customer_id)
                ->get(['customers.id as customer_id','jumps.id', 'customers.*','jumps.*']);


            collect($new)->map(function ($c) {
                $c->startTime = date("Y-m-d\TH:i:s", strtotime($c->startTime));
                
            });
       // $new->startTime = date("Y-m-d\TH:i:s", strtotime($new->startTime));
        return $new;
            
        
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


        $customer = Customer::find($request->customer_id);
        
        

        foreach ($customer->getFillable() as $field) {


            if (array_key_exists($field, $request->all())) {

                

                if ($request->$field !== NULL) { 
                    $jump->customer->$field = $request->$field;

                }

               
            }
        }

        foreach ($jump->getFillable() as $field) {

            if ($field != "client_id") $jump->$field = $request->$field;
            
            
        }

        // if( $jump->status == 1) {

        //    // $jump->status = 2; //checked-in
        //     $customer->merch()->attach($request->billItems);


            
        // } else {
        //     $customer->merch()->sync($request->billItems);
        // }
        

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

    /**
     * Find jumps
     *
     * @param  array  $request
     * @return $jumps
     */
    public function search(Request $request) {

        //date_default_timezone_set('America/Phoenix');
        


     if($request->filter) {



        $filter = json_decode($request->filter);
        $type = $filter->type;



        switch ($type) {

            case 'range':

                $range = json_decode($request->filter);
                $from = date($range->start);
                $to = date($range->end . " 23:59:59");


                  $q = '(SELECT jumps.id, jumps.startTime, jumps.status, jumps.paymentMethod, customers.id as customer_id, GROUP_CONCAT(bills.merch_id) as billItems, customers.fullName, jumps.code, GROUP_CONCAT(merches.name) as names, IF( jumps.status < 4 && date(startTime) < CURDATE(), true, false) as incomplete, transport, creationAgent, jumps.notes
FROM `customers`
LEFT JOIN jumps ON  jumps.customer_id = customers.id
left JOIN bills ON bills.customer_id = customers.id
left join merches on merches.id = bills.merch_id AND merches.category != "pckg" 
WHERE date(startTime) between "'.$from.'" and "'.$to.'" AND date(startTime) != CURDATE() 
GROUP BY bills.customer_id
ORDER BY DATE(jumps.startTime) ASC)
UNION
(SELECT jumps.id,  jumps.startTime,jumps.status, jumps.paymentMethod, customers.id as customer_id, NULL as billItems, customers.fullName, jumps.code, NULL as names, IF( jumps.status < 4 && date(startTime) < CURDATE(), true, false) as incomplete, transport, creationAgent, jumps.notes 
FROM `customers`
LEFT JOIN jumps ON  jumps.customer_id = customers.id 
WHERE date(startTime) between "'.$from.'" and "'.$to.'" AND date(startTime) != CURDATE() 
GROUP BY jumps.id
 ORDER BY date(jumps.startTime) ASC)';


            $jumps = DB::select( DB::raw($q));
            $jumps = collect($jumps)->unique('id');
            return $jumps->values()->all();

                break;

            case "today" :


                return DB::table('jumps')
                ->leftJoin('customers', 'customers.id', '=', 'jumps.customer_id')
                ->whereDate('startTime', '=', date('Y-m-d'))
                ->where('status', '!=', 1)
                ->orderBy('fullName','DESC')
                ->get(['customers.id as customer_id','jumps.id', 'customers.*','jumps.*']);
            
            default:


            return DB::table('jumps')
            ->select( DB::raw('customers.id as customer_id,jumps.id, customers.*,jumps.*,
                IF(startTime < "'.date('Y-m-d').'" && status < 4, true, false) as incomplete'))
            ->leftJoin('customers', 'customers.id', '=', 'jumps.customer_id')
            //->whereDate('startTime', '<', date('Y-m-d'))
            ->whereRaw('startTime BETWEEN NOW() - INTERVAL 1 DAY AND NOW()')
            ->orderBy('fullName','DESC')
            ->get();

                
                break;
        }
        
         

         } else {



            $q = '(SELECT jumps.id, jumps.startTime, jumps.status, customers.id as customer_id, GROUP_CONCAT(bills.merch_id) as billItems, customers.fullName, jumps.code, GROUP_CONCAT(merches.name) as names, IF( jumps.status < 4 && date(startTime) < CURDATE(), true, false) as incomplete, transport, creationAgent, jumps.notes  
FROM `customers`
LEFT JOIN jumps ON  jumps.customer_id = customers.id
left JOIN bills ON bills.customer_id = customers.id
left join merches on merches.id = bills.merch_id AND merches.category != "pckg" 
WHERE date(startTime) < CURDATE()
GROUP BY bills.customer_id
ORDER BY DATE(jumps.startTime) ASC LIMIT 30)
UNION
(SELECT jumps.id,  jumps.startTime,jumps.status, customers.id as customer_id, NULL as billItems, customers.fullName, jumps.code, NULL as names, IF( jumps.status < 4 && date(startTime) < CURDATE(), true, false) as incomplete, transport, creationAgent, jumps.notes  
FROM `customers`
LEFT JOIN jumps ON  jumps.customer_id = customers.id

WHERE date(startTime) < CURDATE()
GROUP BY jumps.id
 ORDER BY date(jumps.startTime) ASC) LIMIT 30';

            $jumps = DB::select( DB::raw($q));

             $jumps = collect($jumps)->unique('id');

            return $jumps->values()->all();


         }

    }


    public function reschedule($id) { 


        $d = date('Y-m-d H:i:s');
        $jump = Jump::find($id);

        $status =  1;

        if ( $jump->paymentMethod !== 'refunded' ) {

        $getBillItemsQ = "SELECT bills.id FROM `bills`
        LEFT JOIN merches m ON m.id = bills.merch_id 
        WHERE bills.customer_id = ".$jump->customer_id." AND paymentStatus = 'paid'";

            $bookingItems = DB::select( DB::raw($getBillItemsQ));
            $bookingItemIDs = collect($bookingItems)->pluck('id');

                $affected = DB::table('bills')
                    ->whereIn('id', $bookingItemIDs)
                    ->update(['paymentStatus' => "credit"]);
        }



        $jump->update([
            'startTime' => $d,
            'status' => 1,
            'instructor_id' => null,
            'group' => 0
        ]);

        // $f = DB::table('flights')
        //             ->where('id', '=', $id)
        // ->update(['assigned_jumps' => $jumps]);



        // $jump->update([
        //     'startTime' => $d,
        //     'status' => 2,

        // ]);

        return $jump;
    }





    public function cancel($id) { 

        $jump = Jump::find($id);
        $jump->update([
           'status' => 0
        ]);
        $jump->push();
        return $jump;
    }


    public function canceled() {

          $jumps = DB::table('jumps')->select(DB::raw('count(id) as jumps, startTime'))
              ->where('status',0)
              ->groupBy('startTime')
              ->orderBy('startTime','ASC')
              ->get(); 

            collect($jumps)->map(function ($c) {
            $c->startTime = date("d M Y", strtotime($c->startTime));
        });


        return $jumps;
    }


    public function totals(Request $request) {


        $filter =  isset($request->filter) ? json_decode($request->filter) : null;


        $query = 'SELECT i.name, COUNT(j.instructor_id) as jumps, 
        SUM( IF(j.overweight >= 35 && j.overweight <= 35,1, 0) ) as wc1,
        SUM( IF(j.overweight > 35,1, 0) ) as wc2, i.id as detail
        from jumps j
        INNER join instructors i ON i.id = j.instructor_id
        WHERE date(startTime) >= "'.$filter->range[0].'" AND date(startTime) <= "'.$filter->range[1].'" and j.status = 4
        GROUP BY j.instructor_id
        ORDER BY i.name ASC';

        $totals = DB::select( DB::raw($query));



        return $totals;

    }




    public function oldtotals(Request $request) {


        //date_default_timezone_set('America/Phoenix');
        $filter = json_decode($request->filter);

        
        $currentYear = date('Y');
        
        $year = $filter && isset($filter->year)? $filter->year : $currentYear;

        return $filter->range; die();   

 
      if ($filter->type == "instructors") {

        $query = 'SELECT WEEK(startTime) AS week, COUNT(j.instructor_id) as jumps,
        SUM( IF(j.overweight = 35,1, 0) ) as wc1,
        SUM( IF(j.overweight = 50,1, 0) ) as wc2
        from jumps j
        inner join instructors i ON i.id = j.instructor_id
        WHERE YEAR(startTime) = '.$year.' and j.status = 4 AND j.instructor_id = '.$filter->id.'
        ORDER BY WEEK(startTime, 0) DESC';

     

      } else {


        $products = $this->getProducts();
        $sql_colum = 'SUM( IF(productId = PRODUCTID, 1, 0) ) as CODE ';
        

        $colums = array();

        foreach ($products as $p => $val) {

            $p = '"'. $p .'"';
            $val =  '"'. $val .'"';
            
             $col = str_replace('PRODUCTID', $p, $sql_colum);
             $col = str_replace('CODE', $val , $col);
            $columns[] = $col;

        } 


        //GROUP_CONCAT(bookingNumber), 
     $query = 'SELECT WEEK(startTime, 0) AS week, '. implode(', ', $columns) .' FROM `jumps` j  WHERE status = 3 AND YEAR(startTime) = "'.$year.'" GROUP BY WEEK(startTime) ORDER BY WEEK(startTime)';




      }


     $totals = DB::select( DB::raw($query));


         foreach ($totals as $t ) {
             
            $w = $t->week + 1;

             $range = $this->getStartAndEndDate($w, $filter->year);

             if ($filter->type == 'instructors') $t->detail = $w;
             
             $t->week = $range['week_start'] . " - " . $range['week_end'];

         }


        return $totals;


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



    private function getStartAndEndDate($week, $year) {

        //date_default_timezone_set('America/Phoenix');

      $dto = new \DateTime();
      $dto->setISODate($year, $week);
      $ret['week_start'] = $dto->format('d M');
      $dto->modify('+6 days');
      $ret['week_end'] = $dto->format('d M Y');
      return $ret;
    }

    private function withcredit()
    {

      
    $customer_fields = ['fullName', 'emailAddress', 'phoneNumber', 'gender', 'dateOfBirth','address1', "city","countryCode","state","postcode", 'weight','height'];


    $jump_fields = ['status', 'discount', 'productId', 'productName', 'code', 'jumps.price', 'bookingNumber', 'instructor_id', 'agent_id', 'flight_id', 'tips', 'jumps.paymentMethod', 'transport','jumps.notes', 'creationAgent', 'jumps.group'];


    $billItems = "GROUP_CONCAT(CONCAT('{ id : "."', bills.id, '"." ,  paymentStatus : ', bills.paymentStatus, '"." , notes : "."', bills.notes, '"." , price : "."', bills.price, '"." , category : "."', merches.category, '"." , merch_id : "."', merches.id, '"." }'))";



     $q1 = "(SELECT jumps.id, jumps.startTime, customers.id as customer_id, ". $billItems ." as creditedItems, customers.fullName, jumps.code, " .implode(",", $customer_fields) .", ".implode(",", $jump_fields)." 
    FROM `customers`
    LEFT JOIN jumps ON  jumps.customer_id = customers.id AND jumps.status = 1
    left JOIN bills ON bills.customer_id = customers.id
    left join merches on merches.id = bills.merch_id 
    WHERE date(startTime) = '".date('Y-m-d')."' AND jumps.status = 1 AND (merches.category != 'pckg' AND bills.paymentStatus = 'paid') OR bills.paymentStatus = 'credit' 
    GROUP BY bills.customer_id, jumps.id
    ORDER BY DATE(jumps.startTime) ASC)
    UNION
    (SELECT jumps.id,  jumps.startTime, customers.id as customer_id, NULL as creditedItems, customers.fullName, jumps.code, " .implode(",", $customer_fields) .", ".implode(",", $jump_fields)." 
    FROM `customers`
    LEFT JOIN jumps ON  jumps.customer_id = customers.id

    WHERE date(startTime) = '".date('Y-m-d')."' AND jumps.status = 1
    GROUP BY jumps.id
     ORDER BY date(jumps.startTime) ASC)";



     //return $q1;
            $jumps = DB::select( DB::raw($q1));
            $jumps = collect($jumps)->unique('id');

            $jumps->map(function ($c) {

                $b = $c->creditedItems;
                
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
                
                 $c->creditedItems = $purchased;

            }); 




            return $jumps->values()->all();
            

    }

}

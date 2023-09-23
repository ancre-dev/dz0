<?php

namespace App\Http\Controllers;

use App\Sale;
use App\Merch;
use App\Customer;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Bouncer;

class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        $filter =  isset($request->filter) ? json_decode($request->filter) : null;

        $q = 'SELECT date(bills.created_at) as T_Date, SUM(`price`) as totalSales,  SUM( IF(paymentMethod = "prepaid", `price`,0)) as PP_Sales, SUM( IF(paymentMethod = "CC", `price`,0)) as calcCCSales, IFNULL(ccTerminal, 0 ) AS ccTerminal, 

        IFNULL(ccDiscrepancy, 0) as ccDiscrepancy, sales.ccNotes, SUM( IF(paymentMethod = "Cash", `price`,0)) as calcCashSales, SUM( IF(paymentMethod = "Cash", `price`,0)) + IFNULL(cashStart, 0) as cashTotal, IFNULL(cashOnHand,0) AS cashOnHand, IFNULL(cashDiscrepancy,0) AS cashDiscrepancy, IFNULL(deposited,0) AS deposited, IFNULL(banked,0) as banked, 


        sales.cashNotes, sales.report as Notes FROM `bills` LEFT JOIN sales ON sales.saleDate = date(bills.created_at) WHERE date(bills.created_at) >= "'.$filter->range[0].'" AND date(bills.created_at) <= "'.$filter->range[1].'" AND paymentStatus = "paid" GROUP BY date(created_at) ORDER BY date(created_at) DESC';
        
   // DB::enableQueryLog(); // Enable query log            
        $sales = DB::select( DB::raw($q));
       // dd(DB::getQueryLog());

    return $sales;
     
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        if (Sale::create($request->all())) {
                return $request->all();
            }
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

        $totalSalesQ = "SELECT 
            IFNULL( SUM( IF(paymentMethod = 'CC', `price`,0)), 0) as ccSales, 
            IFNULL( SUM( IF(paymentMethod = 'prepaid', `price`,0)), 0) as prepaidSales,
            IFNULL( SUM( IF(paymentMethod = 'Cash', `price`,0)), 0) as cashSales
            FROM `bills` 
            WHERE DATE(created_at) = '".$filter_date."' AND paymentStatus = 'paid'";

        $dailyJumpsCountQ = "SELECT 'Jumps' as name,
            SUM(IF(status = -1, 1, 0)) as 'TakenOffandCancelled',
            SUM(IF(status = 0, 1, 0)) as 'Cancelled',
            SUM(IF(status >= 1 && status < 4, 1, 0)) as 'Incomplete', count(1) as Total,
            SUM(IF(status = 4, 1, 0)) as 'Complete'
        FROM `jumps` j
        WHERE DATE(startTime) = '".$filter_date."'";


        $dailyLoadsCountQ = "SELECT 'Loads' as name,
            SUM(IF(status = -1, 1, 0)) as 'TakenOffandCancelled',
            SUM(IF(status = 0, 1, 0)) as 'Cancelled',
            SUM(IF(status >= 1 && status < 4, 1, 0)) as 'Incomplete', count(1) as Total,
            SUM(IF(status = 4, 1, 0)) as 'Complete'
        FROM `flights` j
        WHERE DATE(created_at) = '".$filter_date."'";


        $allTransactionsQ = "SELECT IF(bills.notes IS NULL, m.name, bills.notes) as itemName, IF(bills.paymentStatus = 'refunded', -bills.price, bills.price) as price, bills.paymentMethod, bills.paymentStatus, 
c.fullName , m.category, m.code, j.creationAgent as agent
        FROM `bills` 
        LEFT JOIN merches m ON m.id = bills.merch_id
        LEFT JOIN customers c ON c.id = bills.customer_id
        LEFT JOIN jumps j ON j.customer_id = c.id
        
                WHERE DATE(bills.created_at) = '" . $filter_date."'";

        
            $dailyJumpsCount = DB::select( DB::raw($dailyJumpsCountQ));
            $dailyLoadsCount = DB::select( DB::raw($dailyLoadsCountQ));

        $meta['totalJumps'] = $dailyJumpsCount[0];
        $meta['totalLoads'] = $dailyLoadsCount[0];
        
        if (Bouncer::can('sales-access')) {
            $allTransactions = DB::select( DB::raw($allTransactionsQ));
            $totalSales = DB::select( DB::raw($totalSalesQ));
            $meta['totalSales'] = $totalSales[0];
            $meta['allTransactions'] = $allTransactions;
        

            $salesReportsFlag = "CASE WHEN saleDate = '".$filter_date."' THEN TRUE ELSE NULL END currentDate,
                                CASE WHEN saleDate < '".$filter_date."' THEN TRUE ELSE NULL END prevDate";
            
            $saleReports = Sale::whereRaw("saleDate <= '".$filter_date."'")
            ->orderBy('saleDate',"DESC")
            ->take(2)
            ->get(["*", DB::raw($salesReportsFlag)]);


            $currentDate = collect($saleReports)->where('currentDate','=',1)->first();
            $prevDate = collect($saleReports)->where('prevDate','=',1)->first();
            
            $meta['salesReport']['currentDate'] = $currentDate;
            $meta['salesReport']['prevDate'] = $prevDate;
        }   

        if (Bouncer::can('users-mgmt')) {

            $lastTimeBankedObj = Sale::where('banked','!=',0)->orderBy('saleDate','DESC')->first();
            $bankedDate = $lastTimeBankedObj ? $lastTimeBankedObj['saleDate'] : NULL;
            

            if($lastTimeBankedObj)
            { 
                //DB::enableQueryLog(); // Enable query log
                $totalInSafeQ = "SELECT SUM(sales.deposited) as totalInSafe
                from sales
                WHERE saleDate > '" . $bankedDate . "'";
                //dd(DB::getQueryLog());
                $safe = DB::select( DB::raw($totalInSafeQ)); 
            }
            else 
            { $safe = Sale::where('deposited','!=',0)->orderBy('saleDate','DESC')->first(); }

            $totalInSafe = $lastTimeBankedObj ? $safe[0]->totalInSafe : $safe->deposited;
            $amountBanked = $lastTimeBankedObj ? $lastTimeBankedObj['banked'] : 0;
            
            $meta['safe']['lastTimeBanked'] = $bankedDate;
            $meta['safe']['amountBanked'] = $amountBanked;
            $meta['safe']['totalInSafe'] = $totalInSafe;
        }

        return $meta;

    }


    public function transactions(Request $request) {

        $filter =  isset($request->filter) ? json_decode($request->filter) : null;

          $allTransactionsQ = 'SELECT bills.id, bills.customer_id, bills.created_at, IF(bills.paymentStatus = "refunded", -bills.price, bills.price) as price, IF(bills.notes IS NULL, m.name, bills.notes) as itemName, bills.paymentMethod as method, bills.paymentStatus as status, 
c.fullName , m.category, m.code, j.creationAgent as agent,  bills.merch_id as amend 
        FROM `bills` 
        LEFT JOIN merches m ON m.id = bills.merch_id
        LEFT JOIN customers c ON c.id = bills.customer_id
        LEFT JOIN jumps j ON j.customer_id = c.id
        
        WHERE date(bills.created_at) >= "'.$filter->range[0].'" AND date(bills.created_at) <= "'.$filter->range[1].'" ORDER BY date(bills.created_at) DESC';

        return DB::select( DB::raw($allTransactionsQ));

    }

    public function voidTransaction(Request $request, $id) {
        
        $merch_id = $request->item["amend"]; // see query above: amend = merch_id
        
        $stock = Merch::find($merch_id);
        $stock->where('category','=','merch')->increment('qty');

        return Customer::find($id)->merch()->updateExistingPivot($merch_id,[
                'paymentStatus' => 'refunded',
            ]);

    }


    public function undoVoidTransaction(Request $request, $id) {
        
        $merch_id = $request->item["amend"]; // see query above: amend = merch_id
        
        $stock = Merch::find($merch_id);
        $stock->where('category','=','merch')->decrement('qty');

        return Customer::find($id)->merch()->updateExistingPivot($merch_id,[
                'paymentStatus' => 'paid',
            ]);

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
         $sale = Sale::find($id);
        return $sale->update($request->all());
    }


    public function bank(Request $request, $id)
    {
         $sale = Sale::find($id);
         $sale->update(['banked' => $request->banked]);
         //return $request->banked;
        return $sale;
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

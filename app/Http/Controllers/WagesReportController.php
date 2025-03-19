<?php

namespace App\Http\Controllers;

use App\Models\WagesReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Auth;
use Bouncer;

class WagesReportController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (isset($request->range)) {
            $filter = json_decode($request->range);

            //DB::enableQueryLog(); // Enable query log

            if (Bouncer::can("users-mgmt")) {
                return WagesReport::with("user")
                    ->where("startDate", ">=", $filter->range[0])
                    ->where("endDate", "<=", $filter->range[1])
                    ->orderBy("user_id", "DESC")
                    ->orderBy("startDate", "DESC")
                    ->orderBy("amount_owed", "DESC")

                    ->get();
            } else {
                return WagesReport::with("user")
                    ->where("startDate", ">=", $filter->range[0])
                    ->where("endDate", "<=", $filter->range[1])
                    ->where("user_id", "=", Auth()->user()->id)
                    ->get();
            }

            //dd(DB::getQueryLog());
        } else {
            if (Bouncer::can("users-mgmt")) {
                return WagesReport::with("user")
                    ->groupBy("startDate")
                    ->orderBy("startDate", "DESC")
                    ->limit(8)
                    ->get(["startDate", "endDate"]);
            } else {
                return WagesReport::with("user")
                    ->where("user_id", "=", Auth()->user()->id)
                    ->groupBy("startDate")
                    ->orderBy("startDate", "DESC")
                    ->limit(8)
                    ->get(["startDate", "endDate"]);
            }
        }
    }

    public function staffTipsTransactions(Request $request)
    {
        $filter = isset($request->range) ? json_decode($request->range) : null;

        $allTransactionsQ =
            'SELECT bills.created_at, IF(bills.paymentStatus = "refunded", -bills.price, bills.price) as amount, IF(bills.notes IS NULL, m.name, bills.notes) as Tip, bills.paymentStatus as status,
c.fullName as customer
        FROM `bills`
        LEFT JOIN merches m ON m.id = bills.merch_id
        LEFT JOIN customers c ON c.id = bills.customer_id
        LEFT JOIN jumps j ON j.customer_id = c.id

        WHERE date(bills.created_at) >= "' .
            $filter->range[0] .
            '" AND date(bills.created_at) <= "' .
            $filter->range[1] .
            '"
        AND bills.paymentStatus = "paid" AND bills.notes = "Staff Tip"
         ORDER BY date(bills.created_at) DESC';

        return DB::table(DB::raw("($allTransactionsQ) as wages_report"))->get();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $s = $request->startDate;
        $e = $request->endDate;

        $reportFields = [
            "amount_owed",
            "amount_paid",
            "detail",
            "jumps",
            "over_under",
            "packs",
            "user_id",
            "wc1",
            "wc2",
            "tips",
            "hrs",
            "flights",
        ];

        $wages = $request->wages;

        $reports = [];

        collect($wages)->each(function ($w) use (
            &$reportFields,
            &$reports,
            &$s,
            &$e
        ) {
            foreach ($reportFields as $f) {
                if (array_key_exists($f, $w)) {
                    $report[$f] = $w[$f];
                }
                $report["flights"] = $w["loads"];
            }

            $overwrite = WagesReport::where("startDate", "=", $s)->delete();

            $report["startDate"] = $s;
            $report["endDate"] = $e;

            $reports[] = $report;
        });

        return WagesReport::insert($reports);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($startDate)
    {
        return WagesReport::with("user")
            ->where(["startDate" => $startDate])
            ->get();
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
        $report = WagesReport::find($id);
        return gettype($request->all());
        //return $report->update($request->all());
    }

    public function batchUpdate(Request $request)
    {
        if (count($request->wages) > 0) {
            return collect($request->wages)->each(function ($wage, $k) {
                //            var_dump(gettype($wage));

                $report = WagesReport::find($wage["id"])->update($wage);
            });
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

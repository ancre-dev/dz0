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
    public function index(Request $request, $filter)
    {
        if ($filter == "checked-in") {
            $customers = DB::table("customers")
                ->select(
                    DB::raw(
                        "jumps.id as jumpId, code, startTime, fullName, customers.weight as customerW, instructors.name as instructorName, instructors.weight as instructorW, instructor_id as instructorId"
                    )
                )
                ->leftJoin("jumps", "customers.id", "=", "jumps.customer_id")
                ->leftJoin(
                    "instructors",
                    "instructors.id",
                    "=",
                    "jumps.instructor_id"
                )
                ->whereDate("startTime", "=", date("Y-m-d"))
                ->where("jumps.status", "=", 2)
                ->orderBy("startTime", "ASC")
                ->get();

            collect($customers)->map(function ($c) {
                $c->startTime = date("h:i A", strtotime($c->startTime));
            });
        } elseif ($filter == "recent") {
            $customers = DB::table("customers")
                ->select(
                    DB::raw(
                        "jumps.id, jumps.created_at as created, code, startTime, fullName, status"
                    )
                )
                ->leftJoin("jumps", "customers.id", "=", "jumps.customer_id")
                ->whereDate("jumps.startTime", "!=", date("Y-m-d"))
                ->where("jumps.status", "<", 3)
                ->orderBy("jumps.created_at", "DESC")
                ->limit(5)
                ->get();

            //  collect($customers)->map(function ($c) {
            //     $c->startTime = date("h:i A", strtotime($c->startTime));
            //     $c->created = date("h:i A", strtotime($c->created));
            // });
        } else {
            $filter = isset($request->filter)
                ? json_decode($request->filter)
                : null;

            //DB::enableQueryLog(); // Enable query log

            $customers = DB::table("jumps")
                ->leftJoin(
                    "customers",
                    "customers.id",
                    "=",
                    "jumps.customer_id"
                )
                ->leftJoin(
                    "instructors",
                    "instructors.id",
                    "=",
                    "jumps.instructor_id"
                )
                ->leftJoin("flights", "flights.id", "=", "jumps.flight_id")
                ->leftJoin("pilots", "pilots.id", "=", "flights.pilot_id")
                ->whereRaw(
                    "DATE(startTime) between '" .
                        $filter->range[0] .
                        "' and '" .
                        $filter->range[1] .
                        "'"
                )
                ->orderByDesc("startTime")
                ->get([
                    DB::raw(
                        "jumps.id, jumps.startTime, jumps.status, jumps.paymentMethod, customers.id as customer_id, customers.fullName, customers.weight, jumps.code, IF( jumps.status < 4 && date(startTime) < CURDATE(), true, false) as incomplete, transport, creationAgent, jumps.notes, IF(  date(startTime) > CURDATE(), true, false) as future, pilots.name as pilot, instructors.name as instructor, jumps.instructor_id, flights.number as loadNum, flights.notes as loadNotes"
                    ),
                ]);

            //dd(DB::getQueryLog());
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
        $affected = DB::table("jumps")
            ->whereIn("id", $request->all())
            ->update(["status" => 3, "flight_id" => $id]);

        return $this->getJson($id);
    }

    function unassign(Request $request, $id)
    {
        $affected = DB::table("jumps")
            ->where("id", "=", $request->jumpId)
            ->update(["status" => 2, "flight_id" => null]);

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
        $jump = DB::table("jumps")
            ->where("id", $id)
            ->update([
                "status" => 3,
                "flight_id" => $request->flightId,
                "instructor_id" => $request->selectedInstructor,
            ]);

        return $this->getJson($request->flightId);
    }

    function removeInstructor($id)
    {
        return DB::table("jumps")
            ->where("id", $id)
            ->update(["instructor_id" => null]);
    }

    private function getJson($id)
    {
        $jumps = DB::table("jumps")
            ->select(
                DB::raw(
                    "jumps.id as jumpId, customers.id as customer_id, flight_id as flightId, instructor_id as instructorId, code, startTime, fullName, customers.weight as customerW, instructors.name as instructorName, instructors.weight as instructorW"
                )
            )
            ->leftJoin("customers", "customers.id", "=", "jumps.customer_id")
            ->leftJoin(
                "instructors",
                "instructors.id",
                "=",
                "jumps.instructor_id"
            )

            ->where("jumps.flight_id", $id)
            ->orderBy("instructorName", "ASC")
            ->get()
            ->toJson();

        $f = DB::table("flights")
            ->where("id", "=", $id)
            ->update(["assigned_jumps" => $jumps]);

        return $jumps;
    }

    /**
     * Store a newly created resource in storag¡e.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $jump_fields = [
            "overweight",
            "paymentMethod",
            "price",
            "tips",
            "transport",
            "agent_id",
            "code",
            "discount",
            "instructor_id",
            "notes",
            "creationAgent",
            "startTime",
            "client_id",
        ];

        $customer = Customer::create($request->all());
        $jump = new Jump();

        $jump->status = 1;

        foreach ($jump_fields as $j) {
            $jump->$j = $request->$j;
            if ($j == "price" && !$request->$j) {
                $jump->$j = 0;
            }
        }

        $newcustomer = $customer->jumps()->save($jump);

        $new = DB::table("jumps")
            ->leftJoin("customers", "jumps.customer_id", "=", "customers.id")
            ->where("customers.id", $newcustomer->customer_id)
            ->get([
                "customers.id as customer_id",
                "jumps.id as jump_fields",
                "customers.*",
                "jumps.*",
            ]);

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
                if ($request->$field !== null) {
                    $jump->customer->$field = $request->$field;
                }
            }
        }

        foreach ($jump->getFillable() as $field) {
            if ($field != "client_id") {
                $jump->$field = $request->$field;
            }
        }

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
     * DEPRECATED Find jumps
     *
     * @param  array  $request
     * @return $jumps
     */
    public function search(Request $request)
    {
        if ($request->filter) {
            $filter = json_decode($request->filter);
            $type = $filter->type;

            switch ($type) {
                case "range":
                    $range = json_decode($request->filter);
                    $from = date($range->start);
                    $to = date($range->end . " 23:59:59");

                    $q =
                        '(SELECT jumps.id, jumps.startTime, jumps.status, jumps.paymentMethod, customers.id as customer_id, GROUP_CONCAT(bills.merch_id) as billItems, customers.fullName, jumps.code, GROUP_CONCAT(merches.name) as names, IF( jumps.status < 4 && date(startTime) < CURDATE(), true, false) as incomplete, transport, creationAgent, jumps.notes, IF(  date(startTime) > CURDATE(), true, false) as future
FROM `customers`
LEFT JOIN jumps ON  jumps.customer_id = customers.id
left JOIN bills ON bills.customer_id = customers.id
left join merches on merches.id = bills.merch_id AND merches.category != "pckg"
WHERE date(startTime) between "' .
                        $from .
                        '" and "' .
                        $to .
                        '" AND date(startTime) != CURDATE()
GROUP BY bills.customer_id
ORDER BY DATE(jumps.startTime) DESC)
UNION
(SELECT jumps.id,  jumps.startTime,jumps.status, jumps.paymentMethod, customers.id as customer_id, NULL as billItems, customers.fullName, jumps.code, NULL as names, IF( jumps.status < 4 && date(startTime) < CURDATE(), true, false) as incomplete, transport, creationAgent, jumps.notes, IF(  date(startTime) > CURDATE(), true, false) as future
FROM `customers`
LEFT JOIN jumps ON  jumps.customer_id = customers.id
WHERE date(startTime) between "' .
                        $from .
                        '" and "' .
                        $to .
                        '" AND date(startTime) != CURDATE()
GROUP BY jumps.id
 ORDER BY date(jumps.startTime) DESC)';

                    $jumps = DB::table(DB::raw("($q) as temp_table"))->get();

                    $jumps = collect($jumps)->unique("id");
                    //DB::enableQueryLog(); // Enable query log
                    //dd(DB::getQueryLog());
                    return $jumps->values()->all();

                    break;

                case "today":
                    return DB::table("jumps")
                        ->leftJoin(
                            "customers",
                            "customers.id",
                            "=",
                            "jumps.customer_id"
                        )
                        ->whereDate("startTime", "=", date("Y-m-d"))
                        ->where("status", "!=", 1)
                        ->orderBy("fullName", "DESC")
                        ->get([
                            "customers.id as customer_id",
                            "jumps.id",
                            "customers.*",
                            "jumps.*",
                        ]);

                default:
                    return DB::table("jumps")
                        ->select(
                            DB::raw(
                                'customers.id as customer_id,jumps.id, customers.*,jumps.*,
                IF(startTime < "' .
                                    date("Y-m-d") .
                                    '" && status < 4, true, false) as incomplete'
                            )
                        )
                        ->leftJoin(
                            "customers",
                            "customers.id",
                            "=",
                            "jumps.customer_id"
                        )
                        //->whereDate('startTime', '<', date('Y-m-d'))
                        ->whereRaw(
                            "startTime BETWEEN NOW() - INTERVAL 1 DAY AND NOW()"
                        )
                        ->orderBy("fullName", "DESC")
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
            DB::enableQueryLog(); // Enable query log
            $jumps = DB::select(DB::raw($q));

            $jumps = collect($jumps)->unique("id");
            dd(DB::getQueryLog());
            return $jumps->values()->all();
        }
    }

    public function reschedule($id)
    {
        $d = date("Y-m-d H:i:s");
        $jump = Jump::find($id);

        $status = 1;

        $customer = Customer::find($jump->customer_id);

        if ($customer->merch()) {
            $pendingIDs = DB::table("bills")
                ->where("customer_id", "=", $jump->customer_id)
                ->where("paymentStatus", "=", "pending")
                ->pluck("merch_id");

            if (!empty($pendingIDs)) {
                $customer->merch()->detach($pendingIDs);
            }
        }

        $jump->update([
            "startTime" => $d,
            "status" => $status,
            "instructor_id" => null,
            "flight_id" => null,
            "group" => 0,
        ]);

        return $jump;
    }

    public function cancel($id)
    {
        $jump = Jump::find($id);
        $jump->update([
            "status" => 0,
        ]);
        $jump->push();
        return $jump;
    }

    public function totalsbysource(Request $request)
    {
        $filter = isset($request->filter)
            ? json_decode($request->filter)
            : null;

        $pckgs = DB::table("merches")->where("category", "pckg")->get();

        $pckg_cols =
            "IF(jumps.creationAgent IS NULL, 'Direct', jumps.creationAgent ) as agentName,";

        $pckgs->each(function ($p) use (&$pckg_cols) {
            $pckg_cols =
                $pckg_cols .
                "SUM(IF(jumps.code = '" .
                $p->code .
                "', 1, 0)) as '" .
                $p->code .
                "', " .
                "SUM(IF(jumps.code = '" .
                $p->code .
                "', jumps.price, 0)) as '" .
                $p->code .
                "$', ";
        });

        $pckg_cols = $pckg_cols . " SUM(jumps.price) as total ";
        //DB::enableQueryLog(); // Enable query log

        $jumps = DB::table("jumps")
            ->groupBy("jumps.creationAgent")
            ->orderBy("jumps.creationAgent", "ASC")
            ->whereRaw(
                'date(startTime) >= "' .
                    $filter->range[0] .
                    '" AND date(startTime) <= "' .
                    $filter->range[1] .
                    '" and jumps.status = 4'
            )
            ->get([DB::raw($pckg_cols)]);

        //dd(DB::getQueryLog());
        return collect($jumps);
    }

    public function totals(Request $request)
    {
        $filter = isset($request->filter)
            ? json_decode($request->filter)
            : null;

        $query =
            'SELECT i.name, COUNT(j.instructor_id) as jumps,

            SUM( IF(c.weight >= 210, 1, 0)) as wc,
            SUM( IF(c.weight >= 230, c.weight - 230, 0) ) as wc2

            FROM jumps j
            LEFT join customers c ON j.customer_id = c.id
            INNER JOIN instructors i ON j.instructor_id = i.id

        WHERE date(startTime) >= "' .
            $filter->range[0] .
            '" AND date(startTime) <= "' .
            $filter->range[1] .
            '" and j.status = 4
        GROUP BY j.instructor_id
        ORDER BY i.name ASC';
        //DB::enableQueryLog(); // Enable query log
        //dd(DB::getQueryLog());
        $totals = DB::select(DB::raw($query));

        return $totals;
    }

    public function oldtotals(Request $request)
    {
        //date_default_timezone_set('America/Phoenix');
        $filter = json_decode($request->filter);

        $currentYear = date("Y");

        $year = $filter && isset($filter->year) ? $filter->year : $currentYear;

        return $filter->range;
        die();

        if ($filter->type == "instructors") {
            $query =
                'SELECT WEEK(startTime) AS week, COUNT(j.instructor_id) as jumps,
        SUM( IF(j.overweight = 35,1, 0) ) as wc1,
        SUM( IF(j.overweight = 50,1, 0) ) as wc2
        from jumps j
        inner join instructors i ON i.id = j.instructor_id
        WHERE YEAR(startTime) = ' .
                $year .
                " and j.status = 4 AND j.instructor_id = " .
                $filter->id .
                '
        ORDER BY WEEK(startTime, 0) DESC';
        } else {
            $products = $this->getProducts();
            $sql_colum = "SUM( IF(productId = PRODUCTID, 1, 0) ) as CODE ";

            $colums = [];

            foreach ($products as $p => $val) {
                $p = '"' . $p . '"';
                $val = '"' . $val . '"';

                $col = str_replace("PRODUCTID", $p, $sql_colum);
                $col = str_replace("CODE", $val, $col);
                $columns[] = $col;
            }

            //GROUP_CONCAT(bookingNumber),
            $query =
                "SELECT WEEK(startTime, 0) AS week, " .
                implode(", ", $columns) .
                ' FROM `jumps` j  WHERE status = 3 AND YEAR(startTime) = "' .
                $year .
                '" GROUP BY WEEK(startTime) ORDER BY WEEK(startTime)';
        }

        $totals = DB::select(DB::raw($query));

        foreach ($totals as $t) {
            $w = $t->week + 1;

            $range = $this->getStartAndEndDate($w, $filter->year);

            if ($filter->type == "instructors") {
                $t->detail = $w;
            }

            $t->week = $range["week_start"] . " - " . $range["week_end"];
        }

        return $totals;
    }

    private function getProducts()
    {
        $products = Product::all();
        $p = [];

        $products = $products->all();

        foreach ($products as $val) {
            $p[$val->productId] = $val->code;
        }

        return $p;
    }

    private function getStartAndEndDate($week, $year)
    {
        date_default_timezone_set("America/Phoenix");

        $dto = new \DateTime();
        $dto->setISODate($year, $week);
        $ret["week_start"] = $dto->format("d M");
        $dto->modify("+6 days");
        $ret["week_end"] = $dto->format("d M Y");
        return $ret;
    }
}

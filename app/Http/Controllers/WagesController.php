<?php

namespace App\Http\Controllers;
use App\Wage;
use App\Jump;
use App\Flight;
use App\Pack;
use App\Packer;
use App\User;
use App\Task;
use App\Instructor;
use App\Pilot;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Bouncer;

class WagesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // $user = Auth()->user();
        $filter = isset($request->filter)
            ? json_decode($request->filter)
            : null;

        $cols = "w.user_id as user_id";
        $miscTasksCols = "";

        $tasks = Task::where([["status", 1], ["type", "fixed"]])->each(
            function ($r) use (&$cols, &$miscTasksCols) {
                $taskName =
                    strlen($r->name) == 1
                        ? $r->name
                        : str_replace(" ", "_", $r->name);
                $cols =
                    $cols .
                    ", SUM(IF(tw.task_id = " .
                    $r->id .
                    ", 1,0)) AS " .
                    $taskName;
                $miscTasksCols = $miscTasksCols . ", " . $taskName;
            }
        );

        $q =
            "SELECT u.id as user_id, u.name, B.tips,
            IFNULL(J.jumps, 0) as jumps, J.wc as wc1, J.wc2,
            IFNULL(PK.packs, 0) as packs,
            IFNULL(completeLoads, 0) as loads,
             ROUND(A.hrs,3) as hrs" .
            $miscTasksCols .
            ",
            ROUND(
                (IFNULL(PK.packs, 0) * IFNULL(T.packPrice, 0) ) +
                IFNULL(J.jumps,0) * IFNULL(T.jumpPrice,0) +
                (IFNULL(completeLoads,0) * IFNULL(T.loadPrice,0)) +
                IFNULL(A.amount_owed,0) +
                ( IFNULL(A.hrs,0) * hourly_rate ) +
                ( IFNULL(J.wc,0) * IFNULL(T.wcPrice,0) ) +
                ( IFNULL(J.wc2,0) * IFNULL(T.lbPrice,0) )
              , 3) as amount_owed, 0 as amount_paid, 0 as over_under, NULL as detail
            FROM users u
            LEFT OUTER JOIN
            (
            SELECT w.user_id, SUM(amount_owed) AS amount_owed, IFNULL(SUM(w.hrs),0) hrs
            FROM wages w
            WHERE workDate >= '" .
            $filter->range[0] .
            "' AND workDate <= '" .
            $filter->range[1] .
            "'
            GROUP BY w.user_id
            ) AS A  ON A.user_id = u.id
            LEFT OUTER JOIN
            (
            SELECT " .
            $cols .
            "
                FROM wages w
            INNER JOIN task_wage tw ON tw.wage_id = w.id
            WHERE workDate >= '" .
            $filter->range[0] .
            "' AND workDate <= '" .
            $filter->range[1] .
            "'
            GROUP BY w.user_id
            ) as F ON F.user_id = u.id

            LEFT OUTER JOIN
            (
            SELECT COUNT(j.id) as jumps, i.user_id as user_id, SUM( IF(c.weight >= 210, 1, 0)) as wc, SUM( IF(c.weight >= 230, c.weight - 230, 0) ) as wc2

                FROM jumps j
                LEFT JOIN customers c ON c.id = j.customer_id
                LEFT JOIN instructors i ON i.id = j.instructor_id
                WHERE DATE(startTime) >= '" .
            $filter->range[0] .
            "' AND DATE(startTime) <= '" .
            $filter->range[1] .
            "' AND j.status = 4
                GROUP BY i.user_id

            ) AS J ON J.user_id = u.id

            LEFT OUTER JOIN

            (SELECT COUNT(f.id) as completeLoads, i.user_id, MAX(i.id)
                FROM flights f
                LEFT JOIN pilots i ON i.id = f.pilot_id
                WHERE DATE(f.created_at) >= '" .
            $filter->range[0] .
            "' AND DATE(f.created_at) <= '" .
            $filter->range[1] .
            "' AND f.status = 4
                GROUP BY i.id

                ) AS L ON L.user_id = u.id

            LEFT OUTER JOIN

            ( SELECT SUM(p.jobs) as packs, pk.user_id
             FROM  packs p LEFT JOIN packers pk ON pk.id = p.packer_id
             WHERE packDate >= '" .
            $filter->range[0] .
            "' AND packDate <= '" .
            $filter->range[1] .
            "'
             GROUP BY pk.user_id
             ) AS PK ON PK.user_id = u.id

            LEFT OUTER JOIN

            (SELECT  tu.user_id,
                SUM(IF(t.name = 'jump',tu.price, 0)) as jumpPrice,
                SUM(IF(t.name = 'load',tu.price, 0)) as loadPrice,
                SUM(IF(t.name = 'wc',tu.price, 0)) as wcPrice,
                SUM(IF(t.name = 'lb',tu.price, 0)) as lbPrice,
                SUM(IF(t.name = 'pack',tu.price, 0)) as packPrice
            FROM task_user tu
            LEFT JOIN tasks t ON t.id = tu.task_id
            WHERE  t.type = 'auto'
            GROUP BY tu.user_id
            ) AS T ON T.user_id = u.id

            LEFT JOIN

            (SELECT SUM(b.price) as tips, notes
                from bills b WHERE merch_id = 198 AND
                 DATE(b.created_at) >= '" .
            $filter->range[0] .
            "' AND DATE(b.created_at) <= '" .
            $filter->range[1] .
            "'
                 AND b.paymentStatus = 'paid'
                GROUP BY b.notes
            ) AS B on B.notes = u.name

            WHERE u.status = 1 AND u.id > 1"; //remove Jason :)

        //DB::enableQueryLog(); // Enable query log
        $wages = DB::table(DB::raw("($q) as temp_table"))->get();
        //dd(DB::getQueryLog());
        return $wages;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $user = User::find($request->user_id);
        $wage = Wage::create($request->all());

        $wage->tasks()->attach($request->tasks);

        return $this->getAmountOwed($wage);
    }

    private function getAmountOwed($wage)
    {
        $user = User::find($wage->user_id);

        $start = new Carbon($wage->start_time);
        $end = new Carbon($wage->end_time);
        $total_mins =
            $end->diffInMinutes($start) -
            intval($wage->break) -
            intval($wage->notworking);
        $total_hrs = $total_mins / 60;

        $totals["hrs"] = $total_hrs;
        $owed = 0;

        $completedTasksIds = $wage->tasks->pluck("id")->toArray();

        foreach ($user->tasks as $t) {
            if (in_array($t["id"], $completedTasksIds)) {
                $price = $t["pivot"]["price"];
                $owed = $t["type"] == "fixed" ? $owed + $price : $owed + 0;
            }
        }
        return $wage->update($totals);
    }

    /**
     * Display the specified resource.
     *
     * @param  string  $date
     * @return \Illuminate\Http\Response
     */
    public function show($date)
    {
        $filter_date = $date && $date != "today" ? $date : date("Y-m-d");

        $user = Auth()->user();

        if (Bouncer::is($user)->a("admin")) {
            return Wage::with("user", "tasks")
                ->where("workDate", "=", $filter_date)
                ->orderBy("user_id", "DESC")
                ->orderBy("startDate", "DESC")
                ->get();
        } else {
            return Wage::with("user", "tasks")
                ->where([
                    ["user_id", "=", Auth()->user()->id],
                    ["workDate", "=", $filter_date],
                ])
                ->get();
        }
    }

    public function detail(Request $request)
    {
        $filter = isset($request->filter)
            ? json_decode($request->filter)
            : null;

        $user = Auth()->user();

        if (Bouncer::is($user)->a("admin")) {
            //DB::enableQueryLog(); // Enable query log

            return Wage::with("user", "tasks")
                ->where([
                    ["workDate", ">=", $filter->range[0]],
                    ["workDate", "<=", $filter->range[1]],
                ])
                ->orderBy("user_id", "DESC")
                ->orderBy("workDate", "DESC")
                ->get();

            dd(DB::getQueryLog());
        } else {
            return Wage::with("user", "tasks")
                ->where([
                    ["user_id", "=", Auth()->user()->id],
                    ["workDate", ">=", $filter->range[0]],
                    ["workDate", "<=", $filter->range[1]],
                ])
                ->orderBy("workDate", "DESC")
                ->get();
        }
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
        $wage = Wage::find($id);
        $wage->update($request->all());

        //return $request->tasks->pluck('id');

        $wage->tasks()->sync($request->tasks);

        return $this->getAmountOwed($wage);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // return Wage::destroy($id);
    }

    public function report(Request $request)
    {
        $filter = isset($request->filter)
            ? json_decode($request->filter)
            : null;
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\WagesReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class WagesReportController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if( isset($request->range) ){
            $filter = json_decode($request->range);

            //dd($filter);
            //return $request->range;
             DB::enableQueryLog(); // Enable query log
            return WagesReport::with('user')
            ->where('startDate','>=', $filter->range[0])
            ->where('endDate','<=', $filter->range[1])
            ->get();        
             dd(DB::getQueryLog());

        } else {
        
            return WagesReport::with('user')
            ->groupBy('startDate')
            ->orderBy('startDate','DESC')
            ->limit(8)
            ->get([
                'startDate',
                'endDate'
            ]);

        }
    }

    public function grouped()
    {
        
        return WagesReport::with('user')->groupBy('startDate')->get([
            'startDate',
            'endDate'
        ]);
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

        $reportFields = ['amount_owed', 'amount_paid',  'detail', 'jumps',  'over_under', 'packs', 'user_id', 'wc1', 'wc2','hrs','flights'];

            $wages =  $request->wages;

            $reports = [];

        collect($wages)->each(function($w) use (&$reportFields, &$reports, &$s, &$e){

        
            foreach($reportFields  as $f) {

                if(array_key_exists($f, $w)) {

                    $report[$f] = $w[$f];
                }

            }

            $report['startDate'] = $s;
            $report['endDate'] = $e;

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

        return WagesReport::with('user')->where(['startDate' => $startDate])->get();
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
        return $report->update($request->all());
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

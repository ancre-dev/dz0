<?php

namespace App\Http\Controllers;

use App\Merch;
use Illuminate\Http\Request;

class MerchController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($by)
    {

        

        if($by == 'all') {


            $merch = Merch::all();

            $bycat = $merch->groupBy(function($item){
                return $item->category;
            });


            $all = array();
            $i = 0;
            foreach ($bycat as $c => $items) {

                if ($i !== 0 ) { array_push($all, ['divider' => true]); }
                     array_push($all, ['header' => $c]);
                     $all = array_merge($all, $items->all());
                    $i++;
            }

            $merch = $all;

            

        } else {
            $merch = Merch::where('category', $by)->get();
        }

        return $merch;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        

        return Merch::create($request->all());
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

        $merch = Merch::find($id);
        $merch->update($request->all());

        return $merch;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        return Merch::destroy($id);
    }
}

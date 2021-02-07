<?php

namespace App\Http\Controllers;

use App\Merch;
use App\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;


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
            //Merch::where('category', $by)->get()

            // $merch = Merch::where('category','=','merch')
            // ->orWhere('category','=','addons')->get();

            $bycat = $merch->groupBy(function($item){

                return $item->category;
            });


            $all = array();
            $i = 0;
            foreach ($bycat as $c => $items) {


                if ($c == 'merch' || $c == 'addons' ) {

                    if ($i !== 0 ) { 

                        array_push($all, ['divider' => true]); 
                    }
                         array_push($all, ['header' => $c]);
                }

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



    public function importPackages(Request $request, $uuid)
    {
        
        $client = Client::find($uuid);

            if (!$client) {
                return response('Invalid URL', 403);
            } else {
                

                    if ($request->data ) {


                        $bookeo_products = [];
                        //$f = ['name','description','productId','productCode','price'];
                        $f = ['name','price','category'];

                        foreach ($request->data as $p) {

                            foreach ($f as $key) {

                                if($key == 'price') {

                                    $p[$key] = $p['defaultRates'][0]['price']['amount'];

                                } elseif ($key == 'category') {

                                    $p[$key] = 'pckg';

                                } else { $p[$key] = $p[$key]; }
                                
                            }
                           
                            $bookeo_products[] = $p;
                         }

                        return $client->merch()->createMany($bookeo_products);


                    } else {
                        return response('Empty Body Not Allowed', 403);
                    }

                
            }
    }


    public function addProductIds ($uuid) {


        $client = Client::find($uuid);

            if (!$client) {
                return response('Invalid URL', 403);

            } else {

                $q = "SELECT merches.id, products.productId, products.code FROM `merches` 
                LEFT JOIN products ON products.name = merches.name
                WHERE `category` = 'pckg'";

                $pckgs = DB::select( DB::raw($q));

                collect($pckgs)->map(function ($p) {

                    //$merch = Merch::find($p->id);

                   // $merch->update();

var_dump($p->id);

                    $affected = DB::table('merches')
                    ->where('id', '=', $p->id)
              ->update(['productId' => $p->productId,
                        'code' => $p->code
                    ]);

var_dump($affected);
               // $c->startTime = date("h:i A", strtotime($c->startTime));
                });

                return $pckgs;
            }
       // $pckgs = collect($pckgs)->pluck('id');


        

        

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

<?php

namespace App\Http\Controllers;

use App\Product;
use App\Client;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Product::all();
    }

    // public function report(Request $request) {
        
    // }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
                return response('Invalid URL', 403);
            } else {
                

                    if ($request->data ) {


                        $bookeo_products = [];
                        $f = ['name','description','productId','productCode','price'];

                        foreach ($request->data as $p) {

                            foreach ($f as $key) {

                                if($key == 'price') {

                                    $p[$key] = $p['defaultRates'][0]['price']['amount'];

                                } else { $p[$key] = $p[$key]; }
                                
                            }
                           
                            $bookeo_products[] = $p;
                         }

                        return $client->products()->createMany($bookeo_products);


                    } else {
                        return response('Empty Body Not Allowed', 403);
                    }

                
            }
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
        $product = Product::find($id);
        $product->update($request->all());



        $pckgs = DB::table('merches')
            ->where('productId','=', $request->productId)
            ->update(['price' => $request->price]);

        return $pckgs;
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

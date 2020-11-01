<?php

namespace App\Http\Controllers;

use App\Client;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;



class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        

        
    if( $request->success === "true") {

         
        $client = Client::create(
            ['user_id' => Auth::id(),
            'apiKey' => $request->apiKey
        ]);

       
        $url = "https://". request()->getHost() ."/api/tours/customers/" . $client->id;


         $webhook = "https://api.bookeo.com/v2/webhooks?apiKey=".$client->apiKey."&secretKey=hlt3UwWunnmldaFQcbbX5E34DY7eygml";


            $response = Http::post($webhook, [
                "url" => $url,
                "domain" => "bookings",
                "type" => "created",
            ]);

            if ( $response->successful() ) {


                return view('bookeo', ['message' => "successful connection.Click on the home link" ]);

            } else {


                return view('bookeo', ['message' => "There was an ERROR with your connection please contact support" ]);

            }





    
            } else {

                    return view('bookeo', ['message' => "successful connection. Permissions Granted. One more step to go" ]);
            }
    
        //return Merch::create($request->all());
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
        //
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

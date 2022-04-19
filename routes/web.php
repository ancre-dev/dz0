<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/fillwaiver/{pdf}/{customer}','CustomerController@fill');

Route::get('/getCertificate/{customer}','CustomerController@getCertificate');
Route::get('/bookeointegration','ClientController@update');   

Route::get('/jumpCompleted', function () {

    //$customer = App\Customer::find(287);

    

    $jumpers = DB::table('customers')
            ->leftJoin('jumps', 'customers.id', '=', 'jumps.customer_id')
            //->whereDate('startTime', '=', date('Y-m-d'))
            ->where('customer_id',[297])
            //->where('jumps.status', '=', 4)
            ->get([
              'customer_id', 
              DB::raw('fullName AS name'),
              DB::raw('emailAddress AS email'),
              db::raw('DATE(startTime) AS date')
            ])->keyBy('email');

            $c = null;

        foreach ($jumpers as $jumper) {

          $c = App\Customer::find($jumper->customer_id);
         // Mail::to([$jumper->email])->send(new jumpCompleted($c));
           
        }

    return new App\Mail\jumpCompleted($c);
});

Auth::routes();


// Route::get('/{vue_capture?}', function () {
//    return view('app');
//  })->where('vue_capture', '[\/\w\.-]*');

Route::get('/{any}','HomeController@index')->where('any', '.*');


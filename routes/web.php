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

Route::get('/bookeointegration','ClientController@update');

Auth::routes();

Route::get('/{any}','HomeController@index')->where('any', '.*');

Route::get('send-mail', function () {
   
   echo "string";
    $details = [
        'title' => 'Mail from ItSolutionStuff.com',
        'body' => 'This is for testing email using smtp'
    ];
   
    \Mail::to('miryamfv@gmail.com')->send(new \App\Mail\jumpCompleted($details));
   

    dd("Email is Sent.");
});
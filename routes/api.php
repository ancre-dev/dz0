<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:api')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::get('/getroutes', function(){

  Artisan::call('route:list --json', array());
  $output = Artisan::output();


  dd(json_decode($output));
});


Route::group(['middleware' => ['auth:sanctum']], function() {


    Route::get('jumps/totals', 'JumpController@totals')->name('total-jumps');
    Route::get('jumps/totalsbysource', 'JumpController@totalsbysource')->name('package-sales');

    Route::get('flights/totals', 'FlightController@totals')->name('total-loads');

    Route::get('jumps/search', 'JumpController@search')->name('search-jumps');
    
    Route::put('jumps/cancel/{id}', 'JumpController@cancel')->name('cancel-jump');
    Route::get('jumps/{status}', 'JumpController@index')->name('active-jumps');//booked or checked in
    Route::put('jumps/reschedule/{id}', 'JumpController@reschedule')->name('reschedule-jump');
    Route::put('flights/depart/{id}', 'FlightController@depart')->name('depart-jump');
    Route::put('flights/land/{id}', 'FlightController@land')->name('land-jump');
    Route::put('flights/unland/{id}', 'FlightController@unland')->name('unland-jump');
    Route::put('flights/cancel/{id}', 'FlightController@cancel')->name('cancel-flight');
    Route::get('flights/{date}', 'FlightController@index')->name('loads-by-date');


    Route::post('jumps/assign/{id}', 'JumpController@assign')->name('assign-jump');
    Route::post('jumps/unassign/{id}', 'JumpController@unassign')->name('unassign-jump');
    Route::post('jumps/assignInstructor/{id}', 'JumpController@assignInstructor')->name('assign-instructor');
    Route::post('jumps/removeInstructor/{id}', 'JumpController@removeInstructor')->name('remove-instructor');


    Route::post('customers/{uuid}', 'CustomerController@store')->name('create-customer');

    Route::put('customers/sendCertificates', 'CustomerController@sendCertificates')->name('send-certificates');

    Route::get('/merch/{by}', 'MerchController@index')->name('get-merch-by');
    Route::get('customers/search', 'CustomerController@search')->name('search-customers');
    Route::get('customers/getmerch/{id}', 'CustomerController@getmerch')->name('get-customer-merch');
    Route::put('customers/shop/{id}', 'CustomerController@shop')->name('charge-customer');
    Route::put('customers/void/{id}', 'CustomerController@void');
    Route::put('customers/refundJump/{id}', 'CustomerController@refundJump');
    Route::put('customers/payTogether', 'CustomerController@payTogether');
    Route::post('customers/import/{uuid}', 'CustomerController@import');
    Route::post('customers/storeWalkin/{uuid}', 'CustomerController@storeWalkin');


    Route::post('/merch/import/{uuid}', 'MerchController@importPackages');
    Route::post('merch/addProductIds/{uuid}', 'MerchController@addProductIds');

    // Route::get('instructors/select', 'InstructorController@select');
    Route::get('instructors/detail', 'InstructorController@detail');
    Route::get('pilots/detail', 'PilotController@detail');

    Route::post('products/import/{uuid}', 'ProductController@import');

    Route::post('customers/import/{uuid}', 'CustomerController@import');
    Route::get('aircraft_logs/byDate/{date}', 'AircraftLogController@byDate');

    Route::put('components/updateStatus/{id}','ComponentController@updateStatus');
    Route::put('components/reset/{id}','ComponentController@reset');
    Route::put('components/updateJumpsCount/{action}','ComponentController@updateJumpsCount');


    Route::put('rigs/updateStatus/{id}','RigController@updateStatus');
    Route::put('rigs/reset/{id}','RigController@reset');
    Route::put('rigs/updateComponents','RigController@updateComponents');



    Route::put('pilots/updateStatus/{id}','PilotController@updateStatus');
    Route::put('instructors/updateStatus/{id}','InstructorController@updateStatus');
    Route::put('packers/updateStatus/{id}','PackerController@updateStatus');

    Route::get('/packing_jobs/totalsbypacker', 'PackingJobController@totalsbypacker');
    Route::get('/packing_jobs/detailbypacker', 'PackingJobController@detailbypacker');

    Route::get('sales/transactions', 'SaleController@transactions');

    Route::apiResource('/agents', 'AgentController');
    Route::apiResource('/addons', 'AddonController');
    Route::apiResource('/merch', 'MerchController');

    Route::apiResource('/instructors', 'InstructorController');
    Route::apiResource('/jumpTypes', 'JumpTypeController');
    Route::apiResource('/customers', 'CustomerController');
    Route::apiResource('/jumps', 'JumpController');
    Route::apiResource('/pilots', 'PilotController');
    Route::apiResource('/plains', 'PlainController');
    Route::apiResource('/flights', 'FlightController');
    Route::apiResource('/clients', 'ClientController');
    Route::apiResource('/products', 'ProductController');

    Route::apiResource('/sales', 'SaleController');
    Route::apiResource('/resources', 'ResourceController');
    Route::apiResource('/resource_logs', 'ResourceLogController');
    Route::apiResource('/aircraft_logs', 'AircraftLogController');

    Route::apiResource('/componentTypes', 'ComponentTypeController');
    Route::apiResource('/components', 'ComponentController');
    Route::apiResource('/rigs','RigController');
    Route::apiResource('/component_logs', 'ComponentLogController');
    Route::apiResource('/packing_jobs', 'PackingJobController');
    Route::apiResource('/packers', 'PackerController');
    Route::apiResource('/packs', 'PackController');


});
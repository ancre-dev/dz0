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

Route::post('customers/{uuid}', 'CustomerController@store');
Route::post('customers/import/{uuid}', 'CustomerController@import');
// Route::put('users/checkUniqueEmail/{email}','UsersController@checkUniqueEmail');
Route::apiResource('/components', 'ComponentController');
Route::apiResource('/rigs', 'RigController');

Route::group(['middleware' => ['auth:sanctum']], function (): void {

    Route::apiResource('/users', 'UsersController');
    Route::apiResource('/roles', 'RolesController');
    Route::apiResource('/abilities', 'AbilitiesController');
    Route::apiResource('/tasks', 'TasksController');

    Route::get('wages_reports/staffTipsTransactions', 'WagesReportController@staffTipsTransactions');
    Route::put('wages_reports/batchUpdate', 'WagesReportController@batchUpdate');
    Route::get('wages/detail', 'WagesController@detail');

    Route::put('tasks/updateStatus/{id}', 'TasksController@updateStatus');
    Route::put('users/updateStatus/{id}', 'UsersController@updateStatus');
    Route::put('users/updateTasks/{id}', 'UsersController@updateTasks');
    Route::put('users/resetPassword/{id}', 'UsersController@resetPassword');

    Route::get('jumps/totals', 'JumpController@totals');
    Route::get('jumps/totalsbysource', 'JumpController@totalsbysource');

    Route::get('flights/totals', 'FlightController@totals');

    Route::get('jumps/search', 'JumpController@search');
    Route::get('jumps/canceled', 'JumpController@canceled');
    Route::put('jumps/cancel/{id}', 'JumpController@cancel');
    Route::get('jumps/{status}', 'JumpController@index'); // booked or checked in
    Route::put('jumps/reschedule/{id}', 'JumpController@reschedule');
    Route::put('flights/depart/{id}', 'FlightController@depart');
    Route::put('flights/land/{id}', 'FlightController@land');
    Route::put('flights/unland/{id}', 'FlightController@unland');
    Route::put('flights/cancel/{id}', 'FlightController@cancel');
    Route::get('flights/{date}', 'FlightController@index');

    Route::post('jumps/assign/{id}', 'JumpController@assign');
    Route::post('jumps/unassign/{id}', 'JumpController@unassign');
    Route::post('jumps/assignInstructor/{id}', 'JumpController@assignInstructor');
    Route::post('jumps/removeInstructor/{id}', 'JumpController@removeInstructor');

    Route::get('customers/setBillTimes', 'CustomerController@setBillTimes');
    Route::put('customers/sendCertificates', 'CustomerController@sendCertificates');

    // Route::get('/customers/withaddons', 'CustomerController@withaddons');
    Route::get('/merch/{by}', 'MerchController@index');
    Route::get('customers/search', 'CustomerController@search');
    Route::get('customers/getmerch/{id}', 'CustomerController@getmerch');
    Route::put('customers/shop/{id}', 'CustomerController@shop');
    Route::put('customers/void/{id}', 'CustomerController@void');
    Route::put('customers/undoVoid/{id}', 'CustomerController@undoVoid');
    Route::put('customers/refundJump/{id}', 'CustomerController@refundJump');
    Route::put('customers/undoRefundJump/{id}', 'CustomerController@undoRefundJump');
    Route::put('customers/payTogether', 'CustomerController@payTogether');
    Route::put('customers/changePaymentMethod/{id}', 'CustomerController@changePaymentMethod');

    Route::post('customers/storeWalkin/{uuid}', 'CustomerController@storeWalkin');

    Route::post('/merch/import/{uuid}', 'MerchController@importPackages');
    Route::post('merch/addProductIds/{uuid}', 'MerchController@addProductIds');

    // Route::get('instructors/select', 'InstructorController@select');
    Route::get('instructors/detail', 'InstructorController@detail');
    Route::get('pilots/detail', 'PilotController@detail');

    Route::post('products/import/{uuid}', 'ProductController@import');

    Route::post('customers/import/{uuid}', 'CustomerController@import');
    Route::get('aircraft_logs/byDate/{date}', 'AircraftLogController@byDate');

    Route::put('components/updateStatus/{id}', 'ComponentController@updateStatus');
    Route::put('components/reset/{id}', 'ComponentController@reset');
    Route::put('components/updateJumpsCount/{action}', 'ComponentController@updateJumpsCount');

    Route::put('rigs/updateStatus/{id}', 'RigController@updateStatus');
    Route::put('rigs/reset/{id}', 'RigController@reset');
    Route::put('rigs/updateComponents', 'RigController@updateComponents');

    Route::put('pilots/updateStatus/{id}', 'PilotController@updateStatus');
    Route::put('instructors/updateStatus/{id}', 'InstructorController@updateStatus');
    Route::put('packers/updateStatus/{id}', 'PackerController@updateStatus');

    Route::get('/packing_jobs/totalsbypacker', 'PackingJobController@totalsbypacker');
    Route::get('/packing_jobs/detailbypacker', 'PackingJobController@detailbypacker');

    Route::get('sales/transactions', 'SaleController@transactions');
    Route::put('sales/voidTransaction/{id}', 'SaleController@voidTransaction');
    Route::put('sales/undoVoidTransaction/{id}', 'SaleController@undoVoidTransaction');
    Route::put('sales/bank/{id}', 'SaleController@bank');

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
    // Route::apiResource('/components', 'ComponentController');
    // Route::apiResource('/rigs','RigController');
    Route::apiResource('/component_logs', 'ComponentLogController');
    Route::apiResource('/packing_jobs', 'PackingJobController');
    Route::apiResource('/packers', 'PackerController');
    Route::apiResource('/packs', 'PackController');

    Route::apiResource('/wages', 'WagesController');
    Route::apiResource('/wages_reports', 'WagesReportController');

});

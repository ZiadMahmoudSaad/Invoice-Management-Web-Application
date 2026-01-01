<?php

use App\Http\Controllers\InvoiceAttachmentsController;
use App\Http\Controllers\InvoicesController;
use App\Http\Controllers\InvoicesDetailsController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\SectionsController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();
// Auth::routes(['register' => false]);

Route::get('/test', function (\App\Charts\InvoicesChart $chart) {
    return view('test', [
        'invoicesChart' => $chart->build(),
    ]);
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::group(['middleware' => ['auth']], function () {
    Route::resource('roles', 'App\Http\Controllers\RoleController');
    Route::resource('users', 'App\Http\Controllers\UserController');
    Route::resource('products', 'App\Http\Controllers\ProductController');
});

Route::resource('invoices', InvoicesController::class);

Route::resource('sections', SectionsController::class);

Route::resource('products', ProductsController::class);

Route::resource('InvoiceAttachments', InvoiceAttachmentsController::class);

Route::get('/show_notify/{id}', 'App\Http\Controllers\InvoicesDetailsController@show_notify')->name('show_notify');

Route::get('/InvoicesDetails/{id}', [InvoicesDetailsController::class, 'edit']);

Route::get('invoices_report', 'App\Http\Controllers\Invoices_Report@index');

Route::post('Search_invoices', 'App\Http\Controllers\Invoices_Report@Search_invoices');

Route::get('customers_report', 'App\Http\Controllers\Customers_Report@index')->name('customers_report');

Route::get('export_invoices', 'App\Http\Controllers\InvoicesController@export');
Route::get('Invoice_Paid', [InvoicesController::class, 'Invoice_Paid']);
Route::get('Invoice_UnPaid', [InvoicesController::class, 'Invoice_UnPaid']);
Route::get('Invoice_Partial', [InvoicesController::class, 'Invoice_Partial']);
Route::get('Archive', [InvoicesController::class, 'Archive_index']);
Route::get('/{page}', 'App\Http\Controllers\AdminController@index');

Route::get('/section/{id}', [InvoicesController::class, 'getproducts']);

Route::get('View_file/{invoice_number}/{file_name}', 'App\Http\Controllers\InvoicesDetailsController@open_file');
Route::get('download/{invoice_number}/{file_name}', 'App\Http\Controllers\InvoicesDetailsController@get_file');
Route::get('/edit_invoice/{id}', [InvoicesController::class, 'edit']);
Route::get('/Status_show/{id}', [InvoicesController::class, 'show'])->name('Status_show');
Route::get('Print_invoice/{id}', [InvoicesController::class, 'Print_invoice']);
Route::get('MarkAsRead_all', [InvoicesController::class, 'Print_invoice']);


Route::post('Search_customers', 'App\Http\Controllers\Customers_Report@Search_customers');
Route::post('delete_file', 'App\Http\Controllers\InvoicesDetailsController@destroy')->name('delete_file');
Route::post('Status_Update/{id}', 'App\Http\Controllers\InvoicesController@Status_Update')->name('Status_Update');
Route::delete('Archive_destroy', 'App\Http\Controllers\InvoicesController@Archive_destroy')->name('Archive_destroy');
Route::patch('Archive_update', 'App\Http\Controllers\InvoicesController@Archive_update')->name('Archive_update');

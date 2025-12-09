<?php

use App\Http\Controllers\ChartController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\FeedbackController;
use App\Mail\PaymentConfirm;
use Illuminate\Support\Facades\Mail;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::get('AdminHome',[AdminController::class,'adminhome']);
Route::get('loginadmin',[LoginController::class,'adminlogin'])->name('loginadmin');
Route::post('adminlogin_process',[LoginController::class,'adminlogin_process'])->name('adminlogin_process');
Route::get('AdminHome',[AdminController::class,'adminhome'])->name('AdminHome');
Route::get('LocationInsert',[LocationController::class,'location'])->name('LocationInsert');
Route::post('locationinsert',[LocationController::class,'locationinsert'])->name('locationinsert');
Route::get('CategoryInsert',[CategoryController::class,'category'])->name('CategoryInsert');
Route::post('categoryinsert',[CategoryController::class,'categoryinsert'])->name('categoryinsert');
Route::get('PackageInsert',[PackageController::class,'package'])->name('PackageInsert');
Route::get('/getLocations/{districtid}',[PackageController::class,'getLocations'])->name('getLocations');
Route::post('packageinsert',[PackageController::class,'packageinsert'])->name('packageinsert');
Route::get('ViewLocation',[LocationController::class,'viewlocation'])->name('ViewLocation');
Route::get('deletelocation/{locationid}',[LocationController::class,'deletelocation'])->name('deletelocation');
Route::get('editlocation/{locationid}',[LocationController::class,'editlocation'])->name('editlocation');
Route::post('updatelocation/{location}',[LocationController::class,'updatelocation'])->name('updatelocation');
Route::get('ViewCategory',[CategoryController::class,'viewcategory'])->name('ViewCategory');
Route::get('deletecategory/{categoryid}',[CategoryController::class,'deletecategory'])->name('deletecategory');
Route::get('editcategory/{categoryid}',[CategoryController::class,'editcategory'])->name('editcategory');
Route::post('updatecategory/{category}',[CategoryController::class,'updatecategory'])->name('updatecategory');
Route::get('ViewPackage',[PackageController::class,'viewpackage'])->name('ViewPackage');
Route::get('',[GuestController::class,'guesthome'])->name('GuestHome');
Route::get('deletepackage/{packageid}',[PackageController::class,'deletepackage'])->name('deletepackage');
Route::get('editpackage/{packageid}',[PackageController::class,'editpackage'])->name('editpackage');
Route::post('updatepackage/{package}',[PackageController::class,'updatepackage'])->name('updatepackage');
Route::get('ViewDistrict',[AdminController::class,'viewdistrict']);
Route::get('CustomerHome',[CustomerController::class,'customerhome'])->name('CustomerHome');
Route::get('Registration',[GuestController::class,'register'])->name('Registration');
Route::get('/getLocations/{districtid}',[GuestController::class,'getLocations'])->name('getLocations');
Route::post('customerinsert',[GuestController::class,'customerinsert'])->name('customerinsert');
Route::get('ViewCustomer',[AdminController::class,'viewcustomer']);
Route::get('/getlocations/{district}', [LocationController::class, 'getlocations']);
Route::get('CategoryView',[CustomerController::class,'categoryview'])->name('CategoryView');
Route::get('packageview/{categoryid}',[CustomerController::class,'packageview'])->name('packageview');
Route::get('packagesingleview/{packageid}',[CustomerController::class,'packagesingleview'])->name('packagesingleview');
Route::post('booking',[CustomerController::class,'booking'])->name('booking');
Route::get('Adminaccept',[CustomerController::class,'viewbooking'])->name('Adminaccept');
Route::get('addremark/{bookingid}',[AdminController::class,'addremark'])->name('addremark');
Route::post('acceptremark',[AdminController::class,'acceptremark'])->name('acceptremark');
Route::get('mybooking',[CustomerController::class,'mybooking'])->name('mybooking');
Route::get('payment/{bookingid}',[CustomerController::class,'payment'])->name('payment');
Route::post('paymentbooking',[CustomerController::class,'paymentbooking'])->name('paymentbooking');
Route::get('logout', [AdminController::class, 'logout'])->name('logout');
Route::get('logout', [CustomerController::class, 'logout'])->name('logout');
Route::get('piechart', [ChartController::class, 'packageChartData'])->name('piechart');
Route::get('daterangereport', [ChartController::class, 'dateRangeReport'])->name('dateRangeReport');
Route::get('rejectrequest',[AdminController::class,'rejectrequest'])->name('rejectrequest');
Route::get('Viewprofile',[CustomerController::class,'Viewprofile'])->name('Viewprofile');
Route::get('paymentdetailsview',[AdminController::class,'paymentdetailsview'])->name('paymentdetailsview');
Route::get('Feedback/{bookingid}',[FeedbackController::class,'feedbackview'])->name('feedbackview');
Route::post('feedback',[FeedbackController::class,'feedback'])->name('feedback');
Route::get('Viewfeedback',[FeedbackController::class,'viewfeedbacks'])->name('Viewfeedback');
Route::get('editprofile/{customerid}', [CustomerController::class, 'editprofile'])->name('editprofile');
Route::post('updateprofile/{customerid}', [CustomerController::class, 'updateprofile'])->name('updateprofile');

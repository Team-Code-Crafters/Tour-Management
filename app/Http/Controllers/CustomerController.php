<?php

namespace App\Http\Controllers;

use App\Mail\PaymentConfirm;
use Illuminate\Support\Facades\Mail;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Package;
use App\Models\Customer;
use App\Models\Location;
use Illuminate\Support\Facades\Auth;


class CustomerController extends Controller
{
    public function customerhome()
    {
        return view('Customer.CustomerHome');
    }

    public function categoryview()
    {
        $category=Category::all();
        return view('Customer.CategoryView',compact('category'));
    }


    public function packageview($categoryid)
    {
        $package = Package::where('categoryid', $categoryid)->get();

        return view('Customer.packageview',compact('package'));
    }


    public function packagesingleview($packageid)
    {
        $packagesingle = Package::where('packageid', $packageid)->get();

        return view('Customer.packagesingleview',compact('packagesingle'));
    }

    public function booking(Request $request)
    {
        $packageid=$request->packageid;
        $package=Package::find($packageid);
        $nopersons=$package->noofpersons;
        $additionalpersons=$request->additionalpersons;
        $total=$additionalpersons + $nopersons;
   
        $customerid=$request->session()->get('customerid');
        Booking::create([
            'bookingdate' => now(),
            'packageid' => $request->packageid,
            'customerid'=>$customerid,
            'numberofpersons'=>$total,
            'totalamount'=>$request->totalamount,
            'remark'=>"null",
            'status'=>'Requested',
            'tourdate'=>$request->tourdate
        ]);
        return redirect()->route('CategoryView')->with('success','Request Sent Successfully');
    }

    public function viewbooking()
    {
        $bookings = Booking::where('status','=','Requested')->get();
        return view('Admin.Adminaccept', compact('bookings'));
    }

    
    public function mybooking()
    {
        $customerid=session()->get('customerid');
        $bookings = Booking::where('customerid','=',$customerid)->get();
        return view('Customer.mybooking', compact('bookings'));
    }
    public function payment($bookingid)
    {
        $booking = Booking::find($bookingid);
        return view('Customer.payment',compact('booking'));
    }

    public function paymentbooking(Request $request)
    {
        // Create the payment record
        $payment = Payment::create([
            'bookingid' => $request->bookingid,
            'paymentdate' => now(),
            'totalamount' => $request->totalamount,
            'status' => 'paid'
        ]);
    
        // Get the booking by booking ID
        $bookingid = $request->bookingid;
        $booking = Booking::find($bookingid);
    
        // Update the booking status to 'Paid'
        $booking->update([
            'status' => 'Paid'
        ]);
    
        // Retrieve the customer related to the booking
        $customer = $booking->customer; // Assuming there is a relationship like this: Booking -> belongsTo Customer
    
        // Send the payment confirmation email to the customer
        if ($customer && $customer->email) {
            Mail::to($customer->email)->send(new PaymentConfirm($payment));
        }
        return redirect()->route('feedbackview',['bookingid'=>$bookingid])->with('success', 'Payment done successfully');
    }
    
    public function logout(Request $request)
{
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect(to: 'loginadmin'); // Adjust to your login route
}
public function Viewprofile()
 {

    $customerid = session('customerid');
    $customer = Customer::where('customerid', $customerid)
    ->where('customerid', $customerid)
    ->get();
    return view("Customer.Viewprofile",compact('customer'));
 }
 public function editprofile($customerid)
{
    $customers = Customer::findOrFail($customerid); // Retrieve customer by ID
    $location = Location::all(); // Retrieve all locations

    return view('Customer.editprofile', compact('customers', 'location'));
}

public function updateprofile(Request $request, $customerid)
{
    // Validate input
    $request->validate([
        'customername' => 'required|string|max:255',
        'housename' => 'required|string',
        'email' => 'required|email',
        'locationid' => 'required|integer',
        'username' => 'required|string|max:255',
        'password' => 'required|string',
        'contact' => 'required|string',
    ]);

    // Update customer record
    $customer = Customer::findOrFail($customerid);
    $customer->update([
        'customername' => $request->customername,
        'housename' => $request->housename,
        'email' => $request->email,
        'locationid' => $request->locationid,
        'username' => $request->username,
        'password' => $request->password,
        'contact' => $request->contact
    ]);

    return redirect()->route('Viewprofile')->with('success', 'Profile updated successfully.');
}



}

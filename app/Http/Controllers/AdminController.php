<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\District;
use App\Models\Customer;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function adminhome()
    {
        // Fetch categories with the count of related packages
        $data = Category::withCount('packages')->get();

        // Ensure that 'name' and 'packages_count' are available for the pie chart
        $categoryNames = $data->pluck('categoryname');  // Get all category names
        $packageCounts = $data->pluck('packages_count');  // Get the count of packages in each category

        // Pass this data to the view for rendering
        return view('Admin.AdminHome', compact('categoryNames', 'packageCounts'));
    }

    public function viewdistrict()
    {
        $districts = District::all();
        return view('Admin.ViewDistrict', compact('districts'));
    }
    public function viewcustomer()
    {
        $customers = Customer::all();
        return view('Admin.ViewCustomer', compact('customers', ));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect(to: 'loginadmin'); // Adjust to your login route
    }
    public function addremark($bookingid)
    {
        $booking = Booking::find($bookingid);
        return view('Admin.addremark', compact('booking'));
    }
    public function acceptremark(Request $request)
    {
        $bookingid = $request->bookingid;
        $booking = Booking::find($bookingid);
        $bookings = Booking::where('status', '=', 'Requested')->get();
        $booking->update([
            'remark' => $request->remark,
            'status' => 'Accepted'
        ]);
        return view('Admin.Adminaccept', compact('bookings'));
    }
    public function rejectrequest(Request $request)
{
    // Retrieve booking ID from request
    $bookingid = $request->bookingid;

    // Fetch the booking record by ID
    $booking = Booking::find($bookingid);

    // Update booking status to 'Rejected' and optionally update the remark
    $booking->update([
        'status' => 'Rejected',
        'remark' => 'This request has been rejected by the admin.' // Optional rejection message
    ]);

    // Fetch all bookings with 'Requested' status
    $bookings = Booking::where('status', '=', 'Requested')->get();

    // Return the admin view with updated bookings data
    return view('Admin.Adminaccept', compact('bookings'));
}


    public function paymentdetailsview(){
        $payments = Payment::all();
        return view('Admin.ViewPayment',compact('payments'));
    }

}

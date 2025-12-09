<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feedback;

class FeedbackController extends Controller
{

    public function feedbackview($bookingid)
    {
        return view('Customer.Feedback',compact('bookingid'));
    }
    public function feedback(Request $request)
    {
        Feedback::create([
         'bookingid' => $request->bookingid,
         'feedback'=>$request->message,
         'feedbackdate'=>now(), 
        ]);
        return redirect()->route('CustomerHome')->with('success', 'Feedback Added Successfully');

        }

        public function viewfeedbacks(){
            $feedback = Feedback::all();
            return view('Admin.Viewfeedback',compact('feedback'));
        }
    
}

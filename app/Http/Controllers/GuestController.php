<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\District;
use App\Models\Location;
use App\Models\Customer;

class GuestController extends Controller
{
    public function guesthome()
    {
        return view('Guest.GuestHome');
    }

    public function register()
    {
        $districts=District::all();
        $locations=Location::all();
        return view('Guest.Registration',compact('districts','locations'));
    }

    public function getLocations($districtid)
    {
        $locations=Location::where('districtid',$districtid)->get();
        return response()->json($locations);
    }

    public function customerinsert(Request $request)
    {
        $request->validate([
        'name'=>['required','regex:/^[A-Z][a-zA-Z\s]*$/'],
        'email'=>'required|email|max:255', 
        'housename'=>'required|string|max:255',
        'pincode'=>'required|numeric|digits:6',
        'username'=>'required|alpha_num|min:5|max:20|unique:customers,username',
        'password'=>'required|string|min:8',
        'contact'=>'required|numeric|digits:10',

        ]);
        Customer::create([
            'customername' => $request->name,
            'email' => $request->email,
            'locationid'=>$request->locationid,
            'housename'=>$request->housename,
            'pincode'=>$request->pincode,
            'contact'=>$request->contact,
            'username'=>$request->username,
            'password'=>$request->password,
            'regdate'=>now(),
        ]);
        return back()->with('success', 'Registeration done successfully');
    }
    

}

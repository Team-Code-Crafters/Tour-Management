<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Location;
use App\Models\District;

class LocationController extends Controller
{
    public function location()
    {
        $districts = District::all();
        return view('Admin.LocationInsert', compact('districts'));
    }
    public function locationinsert(Request $request)
    {
        $request->validate([
            'location'=>'required|string|max:255',
            'districtid' => 'required|exists:districts,districtid'
        ]);
        Location::create([
            'locationname' => $request->location,
            'districtid' => $request->districtid
        ]);
        return back()->with('success', 'Location added Succesfully');
    }
    public function viewlocation()
    {
        $districts=District::all();
        $locations = Location::all();
        return view('Admin.ViewLocation', compact('locations','districts'));
    }
    public function deletelocation($locationid)
    {
        $location = Location::find($locationid);
        if ($location) {
            $location->delete();
            return redirect()->route('ViewLocation')->with('success', 'Location deleted succesfully');
        }
    }
    public function editlocation($locationid)
    {
        $locations=Location::findOrFail($locationid);
        $district = District::all();
        return view('Admin.EditLocation',compact('locations', 'district'));
    }

    public function updatelocation(Request $request,Location $location)
    {
        $location->update([
            'locationname'=>$request->locationname,
            'districtid'=>$request->districtid,

        ]);
        return redirect()->route('ViewLocation')->with('success',' Details Updated Successfully...');
    }

    public function getlocations($districtid)
    {
        $districts=Location::where('districtid',$districtid)->get();
        return response()->json($districts);
    }




}

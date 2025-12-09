<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\District;
use App\Models\Location;
use App\Models\Category;
use App\Models\Package;

class PackageController extends Controller
{
    public function package()
    {
        $districts=District::all();
        $locations=Location::all();
        $categorys=Category::all();
        return view('Admin.PackageInsert',compact('districts','locations','categorys'));
    }

    public function getLocations($districtid)
    {
        $locations=Location::where('districtid',$districtid)->get();
        return response()->json($locations);
    }

    public function packageinsert(Request $request)
    {
       // var_dump($request->categoryid);
        if($request->hasFile(key:'packageimage'))
        {
            $image=$request->file(key:'packageimage');
           echo $filename=$image->getClientOriginalName();
           $destinationPath=public_path(path:'/uploads');
            $image->move(directory:$destinationPath,name:$filename);
        
        Package::create([
            'packagename'=>$request->packagename,
            'locationid'=>$request->locationid,
            'categoryid'=>$request->categoryid,
            'noofpersons'=>$request->noofpersons,
            'amount'=>$request->amount,
            'description'=>$request->description,
            'destination'=>$request->destination,
            'food'=>$request->food,
            'stay'=>$request->stay,
            'packageimage'=>$filename,

        ]);
        return back()->with('success','Package added Succesfully');
        }
    }

    public function viewpackage()
    {
       // $locations = Location::all();
        $packages= Package::all();
       // $categorys=Category::all();

       $packages = Package::with(['location.district', 'category'])->get();
       return view('Admin.ViewPackage', compact('packages'));
    }

    public function deletepackage($packageid)
    {
        $package = Package::find($packageid);
        if ($package) {
            $package->delete();
            return redirect()->route('ViewPackage')->with('success', 'Package deleted succesfully');
        }
    }

    public function editpackage($packageid)
    {
        $packages=Package::findOrFail($packageid);
        $locations=Location::all();
        $districts = District::all();
        $categorys=Category::all();
        return view('Admin.EditPackage',compact('packages', 'districts','categorys','locations'));
    }

    public function updatepackage(Request $request,Package $package)
    {
        if ($request->hasFile('packageimage'))
         {
 
            $image = $request->file('packageimage');
            $fileName = $image->getClientOriginalName();
            $destinationPath = public_path(path: '/uploads');
            $image->move($destinationPath, $fileName);
         } else {
            $fileName = $request->oldimage;
         }
        $package->update([
            'packagename'=>$request->packagename,
            'locationid'=>$request->locationid,
            'categoryid'=>$request->categoryid,
            'noofpersons'=>$request->noofpersons,
            'amount'=>$request->amount,
            'description'=>$request->description,
            'destination'=>$request->destination,
            'food'=>$request->food,
            'stay'=>$request->stay,
            'packageimage'=>$fileName,

        ]);
        return redirect()->route('ViewPackage')->with('success',' Package Updated Successfully...');
    }

    

}

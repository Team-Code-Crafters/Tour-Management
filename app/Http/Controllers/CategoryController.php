<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function category()
    {
        return view('Admin.CategoryInsert');
    }
    public function categoryinsert(Request $request)
    {
        
        if($request->hasFile(key:'categoryimage'))
        {
            

            $image=$request->file(key:'categoryimage');
           echo $filename=$image->getClientOriginalName();
           $destinationPath=public_path(path:'/uploads');
            $image->move(directory:$destinationPath,name:$filename);
        
        Category::create([
            'categoryname'=>$request->categoryname, 
            'categoryimage'=>$filename,
        ]);
        return back()->with('success','Category added Succesfully');
        }
    }
    public function viewcategory()
    {
        $categorys = Category::all();
        return view('Admin.ViewCategory', compact('categorys'));
    }

    public function deletecategory($categoryid)
    {
        $category = Category::find($categoryid);
        if ($category) {
            $category->delete();
            return redirect()->route('ViewCategory')->with('success', 'Category deleted succesfully');
        }
    }

    public function editcategory($categoryid)
    {
       $category = Category::findorFail($categoryid);
       return view('Admin.EditCategory', compact('category'));
    }

    public function updatecategory(Request $request, category $category)
    {
       if ($request->hasFile('categoryimage')) {
 
          $image = $request->file('categoryimage');
          $fileName = $image->getClientOriginalName();
          $destinationPath = public_path(path: '/uploads');
          $image->move($destinationPath, $fileName);
       } else {
          $fileName = $request->oldimage;
       }
       $category->update([
          'categoryname' => $request->categoryname,
          'categoryimage' => $fileName,
       ]);
       return redirect()->route('ViewCategory')->with('success','Category Updated successfully');
 
    }
 
 
}


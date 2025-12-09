<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Login;
use App\Models\Customer;

class LoginController extends Controller
{
    public function adminlogin()
    {
        return view('Guest.AdminLogin');
    }
    public function adminlogin_process(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $username=$request->post("username");
        $password=$request->post("password");
        $checklogin=Login::where(["username"=>$username,"password"=>$password])->get();
        if(count($checklogin)==1)
        {
            $request->session()->put("username",$username);
            $request->session()->put("loginid",$checklogin[0]["loginid"]);
            return redirect()->route('AdminHome');
        }
        else if(count($checklogin)== 0)
        {
            $check=Customer::where(["username"=>$username,"password"=>$password])->get();
            if(count($check)== 1)
            {
                $request->session()->put("username",$username);
                $request->session()->put("customerid",$check[0]["customerid"]);
                return  redirect()->route('CustomerHome');
            }
            else
            {
                return back()->with('Error','Authentication Failed......');

            }
        }
    }
}

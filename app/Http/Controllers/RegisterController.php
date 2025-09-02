<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class RegisterController extends Controller
{
    function register( Request $request ){
     
        $request->validate([
            "_token" => "required",
            "first_name" => "required|string|max:255",
            "middle_name" => "nullable|string|max:255",
            "last_name" => "required|string|max:255",
            "email" => "required|email|max:255",
            "password" => "required|string|min:8",
            "city" => "required|string|max:255",
            "country" => "required|string|max:255",
        ]);
        $token          = $request->_token;
        $first_name     = $request->first_name;
        $middle_name    = $request->middle_name;
        $last_name      = $request->last_name;
        $email          = $request->email;
        $password       = $request->password;
        $city           = $request->city;
        $country        = $request->country;

        //insert into database
        $user = new User();
        $user->first_name = $first_name;
        $user->middle_name = $middle_name;
        $user->last_name = $last_name;
        $user->email = $email;
        $user->password = bcrypt($password);
        $user->city = $city;
        $user->country = $country;

        //check email is already exist
        if(User::where("email",$email)->exists()){
            return back()->withErrors([
                "email" => "Email is already taken"
            ]);
        }

        $user->save();
        //if inserted  redirect login page
        return redirect("login")->with("success", "Registration successful. Please login.");
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\user;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    function login(Request $request){
        // return $request;

        $request->validate([
            "email" => "required|email|max:255",
            "password" => "required",
        ]);

        $email = $request->email;
        $password = $request->password;

        $user= new user();

        $user = $user::where("email", $request->email)->first();
        // echo $user;
        if($user && Hash::check($request->password, $user->password)){

            $request->session()->put("user",$user);
            return redirect('/dashboard')->with('success', 'Login successful!');
        }
        return back()->with('error', 'Invalid email or password.');
        
    }

    function logout(Request $request)
    {
       
        $request->session()->invalidate(); // purani session destroy
        $request->session()->regenerateToken(); // new CSRF token generate

        return redirect('login')->with('success', 'You have been logged out successfully!');
    }
}

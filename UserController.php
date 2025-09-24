<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
class UserController extends Controller
{
    //
    function loginView(){
      return  view('loginPage');
    }
        function regisrationView(){
      return  view('RegistrationPage');
    }

public function UserAdd(Request $request)
{
    // Email already exists check
    if (User::where('email', $request->email)->exists()) {
        // Redirect back with error message
        return redirect()->back()->with('error', 'This email is already registered. Please try another one.');
    }

    // User create
    $user = new User();
    $user->name = $request->name;
    $user->lastname = $request->lastname;
    $user->email = $request->email;
    $user->phone = $request->phone;
    $user->password = Hash::make($request->password);

    if ($user->save()) {
        // Redirect to login page with success message
        return redirect()->route('login')->with('success', 'Registration successful! Please login.');
    } else {
        // Redirect back to registration with error
        return redirect()->back()->with('error', 'Something went wrong, please try again.');
    }
}


    public function UserLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return view('DashboardWeb');
        } else {
            return redirect()->back()->with('error', 'Invalid email or password!');
        }
    }
    function DashboardF(){
        return view('DashboardWeb');
    }

}
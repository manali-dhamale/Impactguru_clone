<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegisterForm()
    {
        return view ('auth.register');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    //during signup
    //validate the data
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:3',
        ]);


    //create user and hash pass
    $user = User::create([
        'name'=> $request->name,
        'email'=> $request->email,
        'password'=> Hash::make($request->password),
    ]);


    //log the user in automatically
    Auth::login($user);


    //redirect them to home or dashboard
    return redirect('/dashboard');
    }


    // Handle login attempt
    public function login(Request $request)
    {
        //validate that they gave us email & pass
        $credentials = $request->validate([
            'email'=> 'required|email',
            'password'=> 'required'
        ]);

        //log them in with those credentials
        if (Auth::attempt($credentials)){
            //succss regenerate session to prevent security fixation attack
            $request->session()->regenerate();

            if(Auth::user()->is_admin ==1){
                return redirect()->route('admin.dashboard');
            }
            return redirect()->intended('/dashboard');

        }
        //fails- send back with err msg
        return back()->withErrors([
            'email'=>'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    //logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }


    }


<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function loginPost(Request $request)
    {
        $email = $request->email;
        $password = $request->password;

        if ($email == "admin@gmail.com" && $password == "123456") {
            session(['user' => $email]);
            return redirect('/dashboard');
        }

        return back()->with('error', 'Invalid login');
    }

    public function dashboard()
    {
        if (!session()->has('user')) {
            return redirect('/login');
        }

        return view('dashboard');
    }

    public function logout()
    {
        session()->forget('user');
        return redirect('/login');
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class authController extends Controller
{

    public function index()
    {
        return view("auth.login");
    }
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',

        ]);
        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            return redirect()->route('welcome')->with('success', 'Login berhasil!');;
        }
        return back()->with('error', 'Email atau password salah');
    }

}

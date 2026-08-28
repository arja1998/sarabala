<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function loginForm()
    {
        if (Auth::guard('admin')->check()) {

            return redirect('/admin/dashboard');
        }

        return view('admin.auth.login');

        

        
    }

    public function login(Request $request)
    {
        $request->validate([

            'email' => 'required|email',

            'password' => 'required',

        ]);

        if (Auth::guard('admin')->attempt(

            $request->only('email', 'password'),

            $request->remember

        )) {

            $request->session()->regenerate();

            return redirect()->route('admin.admin.dashboard');

        }

        return back()->withErrors([

            'email' => 'Invalid email or password.'

        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('admin.admin.login');
    }
}
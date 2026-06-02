<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $attempts = Session::get('login_attempts', 0);

        if ($attempts >= 3) {
            return redirect()->route('blocked');
        }

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Session::forget('login_attempts');
            Session::put('user_id', $user->id);
            Session::put('user_name', $user->name);
            Session::put('user_role', $user->role);

            return redirect()->route('dashboard')
                ->with('success', 'Login berhasil! Selamat datang, ' . $user->name);
        }

        $attempts++;
        Session::put('login_attempts', $attempts);
        $sisa = 3 - $attempts;

        if ($attempts >= 3) {
            return redirect()->route('blocked');
        }

        return back()->with('error', "Email atau password salah! Sisa percobaan: $sisa");
    }

    public function logout()
    {
        Session::flush();
        return redirect()->route('login')->with('success', 'Berhasil logout!');
    }
}
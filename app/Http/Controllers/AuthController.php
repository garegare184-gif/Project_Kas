<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $request->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);

        $user = User::where('email',$request->email)->first();

        if($user && Hash::check($request->password,$user->password)){
            Auth::login($user);
            return redirect($user->role=='admin'?'/admin/dashboard':'/warga/dashboard');
        }

        return back()->with('error','Email atau password salah');
    }

    public function logout() {
        Auth::logout();
        return redirect('/login');
    }
}

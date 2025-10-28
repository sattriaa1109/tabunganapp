<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin(){ return view('auth.login'); }
    public function showRegister(){ return view('auth.register'); }

    public function register(Request $r){
        $d = $r->validate(['name'=>'required','email'=>'required|email|unique:users','password'=>'required|confirmed']);
        $user = User::create(['name'=>$d['name'],'email'=>$d['email'],'password'=>Hash::make($d['password'])]);
        \App\Models\Saving::create(['user_id'=>$user->id,'balance'=>0]);
        Auth::login($user);
        return redirect()->route('dashboard');
    }

    public function login(Request $r){
        $c = $r->validate(['email'=>'required|email','password'=>'required']);
        if(Auth::attempt($c)){
            $r->session()->regenerate();
            return redirect()->route('dashboard');
        }
        return back()->withErrors(['email'=>'Invalid credentials']);
    }

    public function logout(Request $r){
        Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken();
        return redirect()->route('login');
    }
}

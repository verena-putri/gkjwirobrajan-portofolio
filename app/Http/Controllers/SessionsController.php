<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class SessionsController extends Controller
{
    public function create()
    {
        return view('session.login-session');
    }

    public function store()
    {
        $attributes = request()->validate([
            'email'=>'required|email',
            'password'=>'required' 
        ]);

        if(Auth::attempt($attributes))
        {
            session()->regenerate();
            return redirect('home')->with(['success'=>'Anda Berhasil Login']);
        }
        else{

            return back()->withErrors(['email'=>'username atau password salah!']);
        }
    }
    
    public function destroy()
    {

        Auth::logout();

        return redirect('/login')->with(['deleted'=>'Anda berhasil Logout']);
    }
}

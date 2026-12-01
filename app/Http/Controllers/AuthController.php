<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
class AuthController extends Controller
{
    public function form(){
        return view('auth.login');
    }

    public function login(RegisterRequest $request){
        
        Auth::attempt($request->validated());
        $request->user()->createToken('login')->plainTextToken;

        if($request->user()->role == 'admin'){
            return redirect()->route('dashboard');
        }
            return redirect()->route('pembeli.index');
    }

    public function  logout(Request $request){
        $request->user()->currentAccessToken()->delete();
        return view('auth.login');
    }
}

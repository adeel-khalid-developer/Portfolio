<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
 public function register(Request $request)
{
    $user = User::create([
        'name'=>$request->name,
        'email'=>$request->email,
        'password'=>Hash::make($request->password)
    ]);

    auth()->login($user);

    return redirect('/main');
}

public function login(Request $request)
{
    $credentials = $request->only('email','password');

    if(auth()->attempt($credentials)){
        return redirect('/main');
    }

    return back()->with('error','Invalid login details');
}

public function logout()
{
    auth()->logout();
    return redirect('/login');
}
}
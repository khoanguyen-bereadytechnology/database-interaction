<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    //

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required',
            'password' => 'required|max:20',
        ]);

        if (!auth()->attempt($validated)) {
            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ])->onlyInput('email');
        }
        return redirect('home');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|unique:users',
            'name' => 'required|max:20',
            'password' => 'required|max:20|confirmed',
        ]);
        
        
        $user = User::create($validated);
        
        auth()->login($user);

        return redirect('home');
    }
}

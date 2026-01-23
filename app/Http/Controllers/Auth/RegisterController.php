<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth ;
use Inertia\Inertia;

class RegisterController extends Controller
{
    //
    public function create()
    {
        return Inertia::render('Auth/Register');
    }
    public function store(Request $request)
    {
        // Handle registration logic here
        $credentials = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:4|confirmed',
        ]);
        $user = User::create($credentials);
        //dd($request);

        Auth::login($user);
        return redirect()->route('home');

    }
}


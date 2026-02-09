<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth ;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class ProfileController extends Controller
{
    //
    public function edit(Request $request)
    {
        return Inertia::render('Profile/Edit', [
            'user' => $request->user(),
            'status' => session('status'),
        ]);
    }

    public function updateInfo(Request $request)
    {
        // Handle update logic here
        $fields = $request->validate([
            'name' => ['required', 'max:255'],
            'email' => ['required', 'string', 'email', Rule::unique(User::class)->ignore($request->user()->id)],

        ]);

        $request->user()->fill($fields);
        if($request->user()->isDirty('email'))
            {
                $request->user()->email_verified_at = null;

            }

        $request->user()->save();

        return redirect()->route('profile.edit');
    }

    public function updatePassword(Request $request)
    {
        // Handle update logic here
        $fields = $request->validate([
            'current_password' => ['required', 'current_password'],
            'new_password' => ['required', 'min:4', 'confirmed'],
        ]);

        //dd('ok');
        $request->user()->update(['password' => Hash::make($fields['new_password'])]);

           return redirect()->route('profile.edit');
    }

    public function deleteAccount(Request $request)
    {
        //dd($request);
        // Handle delete logic here
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);
        $user = $request->user();
        Auth::logout($user);
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');

    }
}

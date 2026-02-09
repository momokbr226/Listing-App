<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;


class AdminController extends Controller
{
    //
    public function index(Request $request) {
        //
        $users = User::with('listings')
            ->filter($request->only('search', 'name', 'email', 'role'))
            ->paginate(6)
            ->withQueryString();

        return Inertia::render('Admin/AdminDashboard', [
            'users' => $users,
            'status' => session('status'),
            'searchTerm' => $request->search,
        ]);

    }

    public function role(Request $request, User $user)
    {
        Gate::authorize('modifyRole', $user);
        //dd([$request, $user]);
        $request->validate(['role' => 'string|required']);
        $user->update([
            'role' => $request->role
        ]);
        return redirect()->route('admin.index')->with('status', "User role changed to {$request->role} succesfully");
    }

    public function show (Request $request,User $user)
    {
        $user_listings = $user->listings()
        ->filter($request->only(['search', 'disapproved']))
        ->latest()->paginate(10)
        ->withQueryString();
        return Inertia::render('Admin/UserPage', [
            'user' => $user,
            'listings' => $user_listings,
            'status' => session('status') ,
        ]);


    }

    public function approve(Listing $listing) {
        Gate::authorize('approve', $listing);
        $listing->update(['approved' => !$listing->approved]);

        $msg = $listing->approved ? 'approved' : 'disapproved';

        return back()->with('status', "Listing {$msg} successfuly!" );
    }

}

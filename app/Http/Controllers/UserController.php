<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class UserController extends Controller
{

    public function show(User $user){
        Gate::Authorize('view', $user);

        $user -> load('ownCampaigns','followingCampaigns');
       
        return view('pages.profile',[
            'user'=> $user, 
            'myCampaigns'=> $user->ownCampaigns, 
            'followingCampaigns'=>$user->followingCampaigns
        ]);
    }

    

    public function updateProfile(Request $request, User $user)
    {
        Gate::authorize('update', $user);

        $validated = $request->validate([
            'username' => 'required|string|min:1|unique:users,username,' . $user->id,
            'email' => 'required|email|unique:users,email,' . $user->id,
            'bio' => 'nullable|string|max:255',
            'nationality' => 'required|string|max:100',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        } else {
            unset($validated['password']);
        }
        
        try{
           $user->update($validated); 
           return back()->withSuccess('Profile updated sucessfully');
        } catch (\Throwable $e){
            return back()->withError(['update' => 'Could not update profile: '.$e->getMessage()
            ])->withInput();
        }

    }

    public function updatePhoto(Request $request, User $user)
    {

        Gate::authorize('updatePhoto', $user);

        $validated = $request->validate([
            'profile_picture' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($user->profile_picture) {
            Storage::disk('public')->delete($user->profile_picture);
        }

        $path = $request->file('profile_picture')->store('profile_photos', 'public');
        $user->update(['profile_picture' => $path]);
        
        return back()->withSuccess('Photo updated successfully!');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        Gate::authorize('delete', $user);

        try {

            $user->followingCampaigns()->detach();

            if ($user->profile_picture) {
                Storage::disk('public')->delete($user->profile_picture);
            }
            
            $user->update([
                'username' => 'deleted_user' . Hash::make($user->id),
                'email' => 'deleted_'.Hash::make($user->id).'@example.com',
                'password' => Hash::make(Str::random(32)),
                'bio' => null,
                'profile_picture' => null,
                'status' => 'Deleted'
            ]);

            Auth::logout();

            return redirect('/')
                ->withSuccess('Your account has been deleted successfully.');

        } catch (\Throwable $e) {
            return back()->withErrors([
                'delete' => 'Could not delete user: ' . $e->getMessage(),
            ]);
        }
    }

}

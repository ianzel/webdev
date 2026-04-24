<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VolunteerUserController extends Controller
{
    public function home()
    {
        return view('user.volunteer_home');
    }

    public function tasks()
    {
        return view('user.volunteer_task');
    }

    public function availability()
    {
        return view('user.volunteer_availability');
    }

    public function storeAvailability(Request $request)
    {
        // connect DB later once you paste availability form fields
        return back()->with('success', 'Availability saved!');
    }

    public function communication()
    {
        return view('user.volunteer_communication');
    }

    public function profile()
    {
        $user = auth()->user();
        return view('user.user_profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','max:255'],
        ]);

        $request->user()->update($data);

        return back()->with('success', 'Profile updated!');
    }
}

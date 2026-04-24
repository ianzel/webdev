<?php

namespace App\Http\Controllers;

use App\Models\Volunteer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Str;

class VolunteerProfileController extends Controller
{
    private function sessionVolunteerOrRedirect()
    {
        $v = session('volunteer');
        if (!$v || !isset($v['id'])) {
            return null;
        }
        return $v;
    }

    public function index()
    {
        $v = $this->sessionVolunteerOrRedirect();
        if (!$v) {
            return redirect()->route('volunteer.login')
                ->withErrors(['email' => 'Session expired. Please login again.']);
        }

        // pull latest DB version (so edits reflect even if session is old)
        $volunteer = Volunteer::find($v['id']);

        $tasksCompleted = 0;
        $eventsJoined = 0;

        return view('user.user_profile', compact('volunteer', 'tasksCompleted', 'eventsJoined'));
    }

    public function updateProfile(Request $request)
    {
        $v = $this->sessionVolunteerOrRedirect();
        if (!$v) {
            return redirect()->route('volunteer.login')
                ->withErrors(['email' => 'Session expired. Please login again.']);
        }

        $volunteer = Volunteer::findOrFail($v['id']);

        $data = $request->validate([
            'name'    => ['required', 'string', 'max:120'],
            'email'   => ['required', 'email', 'max:190', 'unique:volunteers,email,' . $volunteer->id],
            'contact' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:255'],
        ]);

        $volunteer->fill($data);
        $volunteer->save();

        // refresh session copy
        session(['volunteer' => $volunteer->toArray()]);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function updateBio(Request $request)
    {
        $v = $this->sessionVolunteerOrRedirect();
        if (!$v) {
            return redirect()->route('volunteer.login')
                ->withErrors(['email' => 'Session expired. Please login again.']);
        }

        $volunteer = Volunteer::findOrFail($v['id']);

        $data = $request->validate([
            'bio' => ['nullable', 'string', 'max:1000'],
        ]);

        $volunteer->bio = $data['bio'] ?? null;
        $volunteer->save();

        session(['volunteer' => $volunteer->toArray()]);

        return back()->with('success', 'Bio updated successfully.');
    }

    public function changePassword(Request $request)
    {
        $v = $this->sessionVolunteerOrRedirect();
        if (!$v) {
            return redirect()->route('volunteer.login')
                ->withErrors(['email' => 'Session expired. Please login again.']);
        }

        $volunteer = Volunteer::findOrFail($v['id']);

        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        if (!Hash::check($data['current_password'], $volunteer->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $volunteer->password = $data['password']; // mutator hashes
        $volunteer->save();

        return back()->with('success', 'Password changed successfully.');
    }

    public function updateEmergency(Request $request)
    {
        $v = $this->sessionVolunteerOrRedirect();
        if (!$v) {
            return redirect()->route('volunteer.login')
                ->withErrors(['email' => 'Session expired. Please login again.']);
        }

        $volunteer = Volunteer::findOrFail($v['id']);

        $data = $request->validate([
            'emergency_name'  => ['nullable', 'string', 'max:120'],
            'emergency_phone' => ['nullable', 'string', 'max:50'],
        ]);

        $volunteer->emergency_name  = $data['emergency_name'] ?? null;
        $volunteer->emergency_phone = $data['emergency_phone'] ?? null;
        $volunteer->save();

        session(['volunteer' => $volunteer->toArray()]);

        return back()->with('success', 'Emergency contact updated successfully.');
    }

    public function updatePhoto(Request $request)
    {
        $v = $this->sessionVolunteerOrRedirect();
        if (!$v) {
            return redirect()->route('volunteer.login')
                ->withErrors(['email' => 'Session expired. Please login again.']);
        }

        $volunteer = Volunteer::findOrFail($v['id']);

        $request->validate([
            'photo' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $file = $request->file('photo');

        $filename = 'vol_' . $volunteer->id . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $dest = public_path('uploads/volunteers');

        if (!is_dir($dest)) mkdir($dest, 0777, true);

        $file->move($dest, $filename);

        $volunteer->photo = 'uploads/volunteers/' . $filename;
        $volunteer->save();

        session(['volunteer' => $volunteer->toArray()]);

        return back()->with('success', 'Profile photo updated successfully.');
    }
}

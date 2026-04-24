<?php

namespace App\Http\Controllers;

use App\Models\Volunteer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class VolunteerController extends Controller
{
    // ===============================
    // SHOW TABLE
    // ===============================
    public function index()
    {
        $volunteers = Volunteer::all();
        return view('admin.manage_volunteers', compact('volunteers'));
    }

    // ===============================
    // CREATE NEW VOLUNTEER
    // ===============================
    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required',
            'email'   => 'required|email|unique:volunteers,email',
            'password'=> 'required|min:6',
            'contact' => 'nullable',
            'role'    => 'required',
            'status'  => 'required',
        ]);

        Volunteer::create([
            'name'    => $request->name,
            'email'   => $request->email,
            'password'=> Hash::make($request->password),
            'contact' => $request->contact,
            'role'    => $request->role,
            'status'  => $request->status,
        ]);

        return redirect()->back()->with('success', 'Volunteer added!');
    }

    // ===============================
    // UPDATE VOLUNTEER
    // ===============================
    public function update(Request $request, $id)
    {
        $volunteer = Volunteer::findOrFail($id);

        $request->validate([
            'name'    => 'required',
            'email'   => 'required|email|unique:volunteers,email,' . $id,
            'password'=> 'nullable|min:6',
            'contact' => 'nullable',
            'role'    => 'required',
            'status'  => 'required',
        ]);

        // Build update data
        $data = [
            'name'    => $request->name,
            'email'   => $request->email,
            'contact' => $request->contact,
            'role'    => $request->role,
            'status'  => $request->status,
        ];

        // Only update if password is NOT empty
        if (!empty($request->password)) {
            $data['password'] = Hash::make($request->password);
        }

        $volunteer->update($data);

        return redirect()->back()->with('success', 'Volunteer updated!');
    }

    // ===============================
    // DELETE VOLUNTEER
    // ===============================
    public function destroy($id)
    {
        Volunteer::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Volunteer deleted!');
    }
}

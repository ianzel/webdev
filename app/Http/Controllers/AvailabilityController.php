<?php

namespace App\Http\Controllers;

use App\Models\Availability;
use App\Models\Volunteer;
use Illuminate\Http\Request;

class AvailabilityController extends Controller
{
    // ADMIN VIEW
    public function index()
    {
        return view('admin.availability_tracking', [
            'availabilities' => Availability::with('volunteer')->orderBy('date')->get(),
            'volunteers' => Volunteer::orderBy('name')->get()
        ]);
    }

    // VOLUNTEER SUBMISSION
    public function store(Request $request)
    {
        $request->validate([
            'volunteer_id' => 'required|exists:volunteers,id',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'status' => 'required'
        ]);

        Availability::create($request->all());

        return back()->with('success', 'Availability submitted!');
    }

    // ADMIN DELETE
    public function destroy($id)
    {
        Availability::findOrFail($id)->delete();
        return back()->with('success', 'Availability removed.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Availability;
use Illuminate\Http\Request;

class VolunteerAvailabilityController extends Controller
{
    public function index()
    {
        // ✅ Volunteer comes from session (set after API /login + /me)
        $volunteer = session('volunteer');

        // Safety: if session expired, force re-login
        if (!$volunteer || !isset($volunteer['id'])) {
            return redirect()->route('volunteer.login')
                ->withErrors(['email' => 'Session expired. Please login again.']);
        }

        // latest record (or ->first() if you only keep 1 record)
        $availability = Availability::query()
            ->where('volunteer_id', $volunteer['id'])
            ->orderByDesc('date')
            ->first();

        return view('user.volunteer_availability', compact('availability'));
    }

    public function storeOrUpdate(Request $request)
    {
        $volunteer = session('volunteer');

        if (!$volunteer || !isset($volunteer['id'])) {
            return redirect()->route('volunteer.login')
                ->withErrors(['email' => 'Session expired. Please login again.']);
        }

        // CLEAR availability (delete all for this volunteer)
        if ($request->input('clear') == '1') {
            Availability::query()
                ->where('volunteer_id', $volunteer['id'])
                ->delete();

            return back()->with('success', 'Availability cleared.');
        }

        $data = $request->validate([
            'date'       => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time'   => ['required', 'date_format:H:i', 'after:start_time'],
            'notes'      => ['nullable', 'string', 'max:1000'],
        ]);

        // Compute these for compatibility (only if your DB has these columns)
        $timeRange = $data['start_time'] . ' - ' . $data['end_time'];
        $dayName   = date('l', strtotime($data['date'])); // Thursday, etc.

        Availability::updateOrCreate(
            [
                'volunteer_id' => $volunteer['id'],
                'date'         => $data['date'],
            ],
            [
                'start_time' => $data['start_time'],
                'end_time'   => $data['end_time'],
                'time_range' => $timeRange,
                'days'       => $dayName,
                'notes'      => $data['notes'] ?? null,
            ]
        );

        return back()->with('success', 'Availability saved successfully!');
    }
}

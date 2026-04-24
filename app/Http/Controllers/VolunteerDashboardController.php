<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class VolunteerDashboardController extends Controller
{
    public function index()
    {
        // Logged-in volunteer from guard
        $volunteer = (object) session('volunteer'); // convert array to object

        // Only tasks assigned to this volunteer
        $tasksQuery = Task::query()->where('volunteer_id', $volunteer->id);

        // Counts
        $completed = (clone $tasksQuery)
            ->where('accepted', true)
            ->where('progress', 'Completed')
            ->count();

        $pending = (clone $tasksQuery)
            ->whereNull('accepted')
            ->count();

        $declined = (clone $tasksQuery)
            ->where('accepted', false)
            ->count();

        // Next event/task (only accepted & not completed, nearest due date)
        $nextEvent = (clone $tasksQuery)
            ->where('accepted', true)
            ->where(function ($q) {
                $q->whereNull('progress')
                  ->orWhere('progress', '!=', 'Completed');
            })
            ->orderBy('due', 'asc')
            ->first();

        return view('user.volunteer_home', compact(
            'volunteer',
            'completed',
            'pending',
            'declined',
            'nextEvent'
        ));
    }
}

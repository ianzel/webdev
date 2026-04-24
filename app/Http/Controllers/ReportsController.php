<?php

namespace App\Http\Controllers;

use App\Models\Volunteer;
use App\Models\Task;

class ReportsController extends Controller
{
    public function index()
    {
        $volunteers = Volunteer::count();
        $tasks = Task::count();
        $completed = Task::where('progress', 'Completed')->count();
        $declined = Task::where('accepted', false)->count();
        $pending = Task::where('progress', 'Not Started')
                       ->orWhereNull('accepted')
                       ->count();

        // Tasks grouped per volunteer
        $tasksPerVolunteer = Volunteer::with('tasks')->get();

        return view('admin.reports_monitoring', compact(
            'volunteers',
            'tasks',
            'completed',
            'pending',
            'declined',
            'tasksPerVolunteer'
        ));
    }
}

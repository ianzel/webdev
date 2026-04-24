<?php

namespace App\Http\Controllers;

use App\Models\Volunteer;
use App\Models\Task;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $volunteers = Volunteer::count();
        $tasks = Task::all();

        return view('admin.dashboard', [

            'totalVolunteers' => $volunteers,

            'ongoing' => $tasks->where('progress', 'In Progress')->count(),

            'completed' => $tasks->where('progress', 'Completed')->count(),

            'pending' => $tasks->filter(function($task) {
                return $task->progress === 'Not Started'
                    || $task->accepted === false
                    || $task->accepted === null;
            })->count(),

            'statusData' => [
                'Completed'  => $tasks->where('progress', 'Completed')->count(),
                'In Progress'=> $tasks->where('progress', 'In Progress')->count(),
                'Pending'    => $tasks->where('progress', 'Not Started')->count(),
                'Declined'   => $tasks->where('accepted', false)->count(),
            ]
        ]);
    }
}

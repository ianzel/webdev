<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class VolunteerTaskController extends Controller
{
    public function index()
    {
        // ✅ API-based auth: get volunteer from session
        $volunteer = session('volunteer');

        if (!$volunteer) {
            return redirect()
                ->route('volunteer.login')
                ->withErrors(['auth' => 'Session expired. Please login again.']);
        }

        $tasks = Task::query()
            ->where('volunteer_id', $volunteer['id'])
            ->orderByDesc('id')
            ->get();

        return view('user.volunteer_task', compact('tasks'));
    }

    private function findMyTaskOrFail(int $taskId): Task
    {
        $volunteer = session('volunteer');

        if (!$volunteer) {
            abort(401, 'Unauthorized');
        }

        return Task::query()
            ->where('id', $taskId)
            ->where('volunteer_id', $volunteer['id'])
            ->firstOrFail();
    }

    public function accept(int $id)
    {
        $task = $this->findMyTaskOrFail($id);

        $task->update([
            'accepted' => true,
            'progress' => 'Not Started',
        ]);

        return back()->with('success', 'Task accepted.');
    }

    public function decline(int $id)
    {
        $task = $this->findMyTaskOrFail($id);

        $task->update([
            'accepted' => false,
        ]);

        return back()->with('success', 'Task declined.');
    }

    public function updateProgress(Request $request, int $id)
    {
        $task = $this->findMyTaskOrFail($id);

        $request->validate([
            'progress' => 'required|string',
        ]);

        $task->update([
            'progress' => $request->progress,
        ]);

        return back()->with('success', 'Progress updated.');
    }

    public function submitProof(Request $request, int $id)
    {
        $task = $this->findMyTaskOrFail($id);

        $request->validate([
            'proof_file'   => 'required|file|mimes:jpg,jpeg,png,pdf',
            'hours_worked' => 'required|numeric|min:0.25|max:24',
        ]);

        $path = $request->file('proof_file')->store('proofs', 'public');

        $task->update([
            'proof_file'   => $path,
            'hours_worked' => $request->hours_worked,
        ]);

        return back()->with('success', 'Proof submitted successfully.');
    }
}

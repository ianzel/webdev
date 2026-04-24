<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Volunteer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Notifications\TaskAssignedNotification;
use App\Http\Controllers\VolunteerCertificateController;
use Illuminate\Support\Facades\Auth;


class TaskController extends Controller
{
    /* ============================
       DISPLAY TASK LIST (ADMIN)
    ============================ */
    public function index()
    {
        return view('admin.task_assignment', [
            'tasks' => Task::with('volunteer')->orderBy('created_at', 'desc')->get(),
            'volunteers' => Volunteer::orderBy('name')->get()
        ]);
    }

    /* ============================
       CREATE NEW TASK
    ============================ */
    public function store(Request $request)
    {
        $request->validate([
            'title'         => 'required|string|max:255',
            'desc'          => 'required|string',
            'volunteer_id'  => 'required|exists:volunteers,id',
            'location'      => 'required|string|max:255',
            'priority'      => 'required|string|max:50',
            'due'           => 'required|date',
        ]);

        $task = Task::create([
            'title'        => $request->title,
            'desc'         => $request->desc,
            'volunteer_id' => $request->volunteer_id,
            'location'     => $request->location,
            'priority'     => $request->priority,
            'due'          => $request->due,
            'accepted'     => null,
            'progress'     => 'Pending',
            'proof_file'   => null,
            'proof_notes'  => null,
        ]);

        // ✅ NOTIFY VOLUNTEER: task assigned
        $volunteer = Volunteer::find($task->volunteer_id);
        if ($volunteer) {
            $volunteer->notify(new TaskAssignedNotification(
                $task->id,
                $task->title,
                (string) $task->due
            ));
        }

        return back()->with('success', 'Task created successfully!');
    }

    /* ============================
       UPDATE EXISTING TASK
       (Resets status if volunteer changes)
    ============================ */
    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        $request->validate([
            'title'         => 'required|string|max:255',
            'desc'          => 'required|string',
            'volunteer_id'  => 'required|exists:volunteers,id',
            'location'      => 'required|string|max:255',
            'priority'      => 'required|string|max:50',
            'due'           => 'required|date',
        ]);

        $switchingVolunteer = ((int)$task->volunteer_id !== (int)$request->volunteer_id);

        $updateData = [
            'title'        => $request->title,
            'desc'         => $request->desc,
            'volunteer_id' => $request->volunteer_id,
            'location'     => $request->location,
            'priority'     => $request->priority,
            'due'          => $request->due,
        ];

        /* ---------------------------
           IF ADMIN CHANGED ASSIGNED VOLUNTEER
           → RESET EVERYTHING
        --------------------------- */
        if ($switchingVolunteer) {

            // Reset acceptance & progress
            $updateData['accepted'] = null;
            $updateData['progress'] = 'Pending';

            // Delete old proof file
            if ($task->proof_file && Storage::disk('public')->exists($task->proof_file)) {
                Storage::disk('public')->delete($task->proof_file);
            }

            // Reset proof fields
            $updateData['proof_file'] = null;
            $updateData['proof_notes'] = null;
            $updateData['proof_submitted_at'] = null;
        }

        $task->update($updateData);

        // ✅ NOTIFY NEW VOLUNTEER ONLY IF SWITCHED
        if ($switchingVolunteer) {
            $newVolunteer = Volunteer::find($task->volunteer_id);
            if ($newVolunteer) {
                $newVolunteer->notify(new TaskAssignedNotification(
                    $task->id,
                    $task->title,
                    (string) $task->due
                ));
            }
        }

        return back()->with('success', 'Task updated successfully!');
    }

    /* ============================
       DELETE TASK
    ============================ */
    public function destroy($id)
    {
        $task = Task::findOrFail($id);

        // Delete proof file if it exists
        if ($task->proof_file && Storage::disk('public')->exists($task->proof_file)) {
            Storage::disk('public')->delete($task->proof_file);
        }

        $task->delete();

        return back()->with('success', 'Task deleted!');
    }

    /* ============================
       VOLUNTEER — ACCEPT TASK
    ============================ */
    public function accept($id)
    {
        Task::findOrFail($id)->update([
            'accepted' => true,
            'progress' => 'Not Started'
        ]);

        return back();
    }

    /* ============================
       VOLUNTEER — DECLINE TASK
    ============================ */
    public function decline($id)
    {
        Task::findOrFail($id)->update([
            'accepted' => false,
            'progress' => 'Declined'
        ]);

        return back();
    }

    /* ============================
       VOLUNTEER — UPDATE PROGRESS
    ============================ */
    public function updateProgress(Request $request, $id)
{
    $request->validate([
        'progress' => ['required', 'in:Not Started,In Progress,Completed'],
    ]);

    $task = Task::findOrFail($id);

    // must be accepted
    if ($task->accepted !== true && $task->accepted !== 1) {
        return back()->withErrors(['progress' => 'You must accept the task before updating progress.']);
    }

    $task->update(['progress' => $request->progress]);

    if ($request->progress === 'Completed') {
        app(\App\Http\Controllers\VolunteerCertificateController::class)
            ->checkAndIssueIfEligible($task->volunteer_id);
    }

    return back()->with('success', 'Progress updated.');
}

    /* ============================
       VOLUNTEER — SUBMIT PROOF
    ============================ */
    public function submitProof(Request $request, $id)
{
    $request->validate([
        'proof_file'   => 'required|file|max:5000',
        'proof_notes'  => 'nullable|string|max:2000',
        'hours_worked' => 'required|numeric|min:0.25|max:24',
    ]);

    $task = Task::findOrFail($id);

    // Optional safety: only the assigned volunteer can submit proof
    $volunteer = Auth::guard('volunteer')->user();
    if ($volunteer && (int)$task->volunteer_id !== (int)$volunteer->id) {
        abort(403, 'Not allowed.');
    }

    // Delete old proof before replacing
    if ($task->proof_file && Storage::disk('public')->exists($task->proof_file)) {
        Storage::disk('public')->delete($task->proof_file);
    }

    $path = $request->file('proof_file')->store('proofs', 'public');

    $task->update([
        'proof_file'         => $path,
        'proof_notes'        => $request->proof_notes,
        'proof_submitted_at' => now(),

        // hours workflow
        'hours_worked'       => (float) $request->hours_worked,
        'hours_approved'     => false,
        'hours_approved_at'  => null,
    ]);

    return back()->with('success', 'Proof submitted! Waiting for admin approval of hours.');
}

    /* ============================
       ADMIN — VIEW PROOF
    ============================ */
    public function proof($id)
    {
        $task = Task::with('volunteer')->findOrFail($id);

        if (!$task->proof_file) {
            return "<p>No proof submitted.</p>";
        }

        return "
            <p><strong>Submitted by:</strong> {$task->volunteer->name}</p>
            <p><strong>Notes:</strong> " . ($task->proof_notes ?? 'None') . "</p>
            <p><strong>Date:</strong> {$task->proof_submitted_at}</p>
            <img src='" . asset('storage/' . $task->proof_file) . "'
                 style='max-width:100%;border-radius:10px;margin-top:10px;'>
        ";
    }

    public function approveHours($id)
{
    $task = Task::with('volunteer')->findOrFail($id);

    // Approve hours
    $task->update([
        'hours_approved' => true,
        'hours_approved_at' => now(),
    ]);

    // After approval → check certificate eligibility
    if ($task->volunteer) {
        app(VolunteerCertificateController::class)->checkAndIssueIfEligible($task->volunteer);
    }

    return back()->with('success', 'Hours approved! Certificate check completed.');
}
}

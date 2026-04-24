<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Volunteer;
use App\Models\VolunteerCertificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class VolunteerCertificateController extends Controller
{
    public function index()
    {
        $volunteer = $this->requireVolunteerFromSession();

        // Issue if eligible (only once)
        $this->checkAndIssueIfEligible((int) $volunteer->id);

        $certs = VolunteerCertificate::where('volunteer_id', $volunteer->id)
            ->orderByDesc('issued_at')
            ->get();

        return view('user.volunteer_certificates', compact('certs', 'volunteer'));
    }

    /**
     * GET /volunteer/certificates/{certificate}/pdf
     */
    public function pdf(VolunteerCertificate $certificate)
    {
        $volunteer = $this->requireVolunteerFromSession();

        // Security: ensure the logged-in volunteer owns this certificate
        abort_unless((int) $certificate->volunteer_id === (int) $volunteer->id, 403);

        $html = view('user.certificate_pdf', [
            'volunteer' => $volunteer,
            'cert'      => $certificate,
        ])->render();

        $pdf = app('dompdf.wrapper');

        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled'      => true,
            'defaultFont'          => 'DejaVu Sans',
        ]);

        $pdf->loadHTML($html)->setPaper('A4', 'landscape');

        $filename = ($certificate->certificate_no ?: 'CERT') . '.pdf';
        return $pdf->download($filename);
    }

    /**
     * ✅ Ensures session volunteer exists, otherwise redirect to login.
     * Returns Volunteer model.
     */
    private function requireVolunteerFromSession(): Volunteer
    {
        $v = session('volunteer');

        if (!$v || !isset($v['id'])) {
            abort(
                redirect()
                    ->route('volunteer.login')
                    ->withErrors(['email' => 'Session expired. Please login again.'])
                    ->getStatusCode(),
                'Session expired.'
            );
        }

        return Volunteer::findOrFail((int) $v['id']);
    }

    private function checkAndIssueIfEligible(int $volunteerId): void
    {
        $minCompletedTasks = 1;
        $minHours = 0.0;

        $completedTasks = Task::where('volunteer_id', $volunteerId)
            ->where('accepted', true)
            ->where('progress', 'Completed')
            ->count();

        // ✅ If hours_worked column doesn't exist, don't crash
        $totalHours = 0.0;
        if (Schema::hasColumn('tasks', 'hours_worked')) {
            $totalHours = (float) Task::where('volunteer_id', $volunteerId)
                ->where('accepted', true)
                ->where('progress', 'Completed')
                ->sum('hours_worked');
        }

        // Already issued at least one certificate? Don't duplicate.
        $alreadyIssued = VolunteerCertificate::where('volunteer_id', $volunteerId)->exists();
        if ($alreadyIssued) return;

        if ($completedTasks >= $minCompletedTasks && $totalHours >= $minHours) {
            VolunteerCertificate::create([
                'volunteer_id'    => $volunteerId,
                'certificate_no'  => $this->nextCertificateNo(),
                'title'           => 'Certificate of Volunteer Service',
                'completed_tasks' => $completedTasks,
                'hours_total'     => $totalHours,
                'issued_at'       => now(),
            ]);
        }
    }

    private function nextCertificateNo(): string
    {
        $year = now()->format('Y');

        $last = VolunteerCertificate::where('certificate_no', 'like', "CERT-$year-%")
            ->orderByDesc('id')
            ->value('certificate_no');

        $next = 1;
        if ($last && preg_match('/CERT-\d{4}-(\d+)/', $last, $m)) {
            $next = ((int) $m[1]) + 1;
        }

        return sprintf("CERT-%s-%06d", $year, $next);
    }
}

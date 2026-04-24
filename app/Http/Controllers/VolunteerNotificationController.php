<?php

namespace App\Http\Controllers;

use App\Models\Volunteer;
use Illuminate\Http\Request;

class VolunteerNotificationController extends Controller
{
    private string $tz = 'Asia/Manila';

    /**
     * Get logged-in volunteer based on your session API integration.
     * Returns Volunteer model or null.
     */
    private function sessionVolunteer(): ?Volunteer
    {
        $v = session('volunteer');

        if (!$v || !isset($v['id'])) {
            return null;
        }

        return Volunteer::find($v['id']);
    }

    // GET /volunteer/notifications  (AJAX fetch expects JSON)
    public function index()
    {
        $volunteer = $this->sessionVolunteer();

        if (!$volunteer) {
            return response()->json([
                'unread_count' => 0,
                'notifications' => [],
                'message' => 'Session expired. Please login again.'
            ], 401);
        }

        $items = $volunteer->notifications()
            ->latest()
            ->take(30)
            ->get()
            ->map(function ($n) {
                $data = $n->data ?? [];

                return [
                    'id' => $n->id,
                    'title' => $data['title'] ?? 'Notification',
                    'message' => $data['message'] ?? '',
                    'url' => $data['url'] ?? '#',

                    // ✅ Convert to PH time
                    'read_at' => $n->read_at
                        ? $n->read_at->timezone($this->tz)->format('M d, Y h:i A')
                        : null,

                    'created_at' => $n->created_at
                        ? $n->created_at->timezone($this->tz)->format('M d, Y h:i A')
                        : null,
                ];
            });

        return response()->json([
            'unread_count' => $volunteer->unreadNotifications()->count(),
            'notifications' => $items,
        ]);
    }

    // POST /volunteer/notifications/read
    public function markRead(Request $request)
    {
        $volunteer = $this->sessionVolunteer();

        if (!$volunteer) {
            return response()->json(['ok' => false, 'message' => 'Session expired'], 401);
        }

        $data = $request->validate([
            'id' => ['required', 'string'],
        ]);

        $notif = $volunteer->notifications()->where('id', $data['id'])->first();
        if ($notif) {
            $notif->markAsRead();
        }

        return response()->json(['ok' => true]);
    }

    // POST /volunteer/notifications/read-all
    public function markAllRead()
    {
        $volunteer = $this->sessionVolunteer();

        if (!$volunteer) {
            return response()->json(['ok' => false, 'message' => 'Session expired'], 401);
        }

        $volunteer->unreadNotifications->markAsRead();

        return response()->json(['ok' => true]);
    }
}

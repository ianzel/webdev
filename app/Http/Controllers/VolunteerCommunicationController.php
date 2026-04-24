<?php

namespace App\Http\Controllers;

use App\Models\CommunicationMessage;
use App\Models\Volunteer;
use Illuminate\Http\Request;

class VolunteerCommunicationController extends Controller
{
    private function sessionVolunteer(): ?Volunteer
    {
        $v = session('volunteer');
        if (!$v || !isset($v['id'])) return null;

        return Volunteer::find($v['id']);
    }

    public function index()
    {
        $volunteer = $this->sessionVolunteer();
        if (!$volunteer) {
            return redirect()->route('volunteer.login')
                ->withErrors(['email' => 'Session expired. Please login again.']);
        }

        return view('user.volunteer_communication', [
            'volunteer' => $volunteer,
        ]);
    }

    // GET /volunteer/communication/open
    public function open()
    {
        $volunteer = $this->sessionVolunteer();
        if (!$volunteer) {
            return response()->json(['messages' => []], 401);
        }

        $messages = CommunicationMessage::query()
            ->where('volunteer_id', $volunteer->id)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($m) {
                $edited = $m->updated_at && $m->created_at && $m->updated_at->gt($m->created_at);

                return [
                    'id'         => $m->id,
                    'message'    => $m->message,
                    'from_admin' => (bool) $m->from_admin,
                    'time'       => optional($m->created_at)->format('M d, Y h:i A'),
                    'edited'     => (bool) $edited,
                ];
            });

        return response()->json([
            'volunteer' => [
                'id'    => $volunteer->id,
                'name'  => $volunteer->name,
                'email' => $volunteer->email,
            ],
            'messages' => $messages,
        ]);
    }

    // POST /volunteer/communication/send
    public function send(Request $request)
    {
        $volunteer = $this->sessionVolunteer();
        if (!$volunteer) {
            return response()->json(['messages' => []], 401);
        }

        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $text = trim($data['message']);
        if ($text === '') {
            return response()->json(['message' => 'Message is required.'], 422);
        }

        CommunicationMessage::create([
            'volunteer_id' => $volunteer->id,
            'from_admin'   => false,
            'message'      => $text,
        ]);

        return $this->open();
    }

    /**
     * PUT /volunteer/communication/message/{message}
     * Edit ONLY volunteer's own message.
     */
    public function updateMessage(Request $request, CommunicationMessage $message)
    {
        $volunteer = $this->sessionVolunteer();
        if (!$volunteer) {
            return response()->json(['ok' => false, 'message' => 'Session expired'], 401);
        }

        abort_unless((int) $message->volunteer_id === (int) $volunteer->id, 403);
        abort_unless((bool) $message->from_admin === false, 403);

        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $newText = trim($data['message']);
        if ($newText === '') {
            return response()->json(['message' => 'Message is required.'], 422);
        }

        $message->message = $newText;
        $message->save(); // updated_at changes => edited=true

        return response()->json(['ok' => true]);
    }

    /**
     * DELETE /volunteer/communication/message/{message}
     * Delete ONLY volunteer's own message.
     */
    public function deleteMessage(CommunicationMessage $message)
    {
        $volunteer = $this->sessionVolunteer();
        if (!$volunteer) {
            return response()->json(['ok' => false, 'message' => 'Session expired'], 401);
        }

        abort_unless((int) $message->volunteer_id === (int) $volunteer->id, 403);
        abort_unless((bool) $message->from_admin === false, 403);

        $message->delete();

        return response()->json(['ok' => true]);
    }
}

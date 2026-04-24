<?php

namespace App\Http\Controllers;

use App\Models\Volunteer;
use App\Models\CommunicationMessage;
use Illuminate\Http\Request;
use App\Notifications\AdminMessageNotification;

class AdminCommunicationController extends Controller
{
    public function index()
    {
        $volunteers = Volunteer::orderBy('name')->get();

        return view('admin.communication', [
            'volunteers' => $volunteers,
        ]);
    }

    // GET /admin/communication/open/{volunteer}
    public function open(Volunteer $volunteer)
    {
        $messages = CommunicationMessage::query()
            ->where('volunteer_id', $volunteer->id)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($m) {
                $edited = $m->updated_at && $m->created_at && $m->updated_at->gt($m->created_at);

                return [
                    'id'         => $m->id,                 // ✅ needed for edit/delete
                    'message'    => $m->message,
                    'from_admin' => (bool) $m->from_admin,
                    'time'       => optional($m->created_at)->format('M d, Y h:i A'),
                    'edited'     => (bool) $edited,         // ✅ show "(edited)"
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

    // POST /admin/communication/send
    public function send(Request $request)
    {
        $data = $request->validate([
            'volunteer_id' => ['required', 'exists:volunteers,id'],
            'message'      => ['required', 'string', 'max:2000'],
        ]);

        $msgText = trim($data['message']);
        if ($msgText === '') {
            return response()->json(['message' => 'Message is required.'], 422);
        }

        CommunicationMessage::create([
            'volunteer_id' => $data['volunteer_id'],
            'from_admin'   => true,
            'message'      => $msgText,
        ]);

        // ✅ Notify volunteer
        $volunteer = Volunteer::findOrFail($data['volunteer_id']);
        $preview = mb_strimwidth($msgText, 0, 80, '...');
        $volunteer->notify(new AdminMessageNotification($preview));

        return $this->open($volunteer);
    }

    /**
     * PUT /admin/communication/message/{message}
     * Edit an ADMIN message only.
     */
    public function updateMessage(Request $request, CommunicationMessage $message)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        // ✅ only admin messages can be edited here
        abort_unless((bool) $message->from_admin === true, 403);

        $newText = trim($data['message']);
        if ($newText === '') {
            return response()->json(['message' => 'Message is required.'], 422);
        }

        $message->message = $newText;
        $message->save(); // updated_at changes => edited=true

        return response()->json(['ok' => true]);
    }

    /**
     * DELETE /admin/communication/message/{message}
     * Delete an ADMIN message only.
     */
    public function deleteMessage(CommunicationMessage $message)
    {
        // ✅ only admin messages can be deleted here
        abort_unless((bool) $message->from_admin === true, 403);

        $message->delete();

        return response()->json(['ok' => true]);
    }
}

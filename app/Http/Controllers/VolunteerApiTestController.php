<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class VolunteerApiTestController extends Controller
{
    public function testMe(Request $request)
    {
        $token = session('volunteer_api_token');

        if (!$token) {
            return response()->json([
                'error' => 'No API token found in session'
            ], 401);
        }

        $response = Http::acceptJson()
            ->withToken($token)
            ->get('http://127.0.0.1:8000/api/volunteer/me');

        return response()->json([
            'status' => $response->status(),
            'response' => $response->json(),
        ]);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class VolunteerApiAuth
{
    public function handle(Request $request, Closure $next)
    {
        $token = session('volunteer_api_token');

        if (!$token) {
            return redirect()->route('volunteer.login')
                ->withErrors(['email' => 'Please login again.']);
        }

        // If volunteer info is missing, fetch it from API using the token
        if (!session()->has('volunteer')) {
            $res = Http::acceptJson()
                ->withToken($token)
                ->get('http://127.0.0.1:8000/api/volunteer/me');

            if ($res->failed()) {
                session()->forget(['volunteer_api_token', 'volunteer']);
                return redirect()->route('volunteer.login')
                    ->withErrors(['email' => 'Session expired. Please login again.']);
            }

            session(['volunteer' => $res->json('volunteer')]);
        }

        return $next($request);
    }
}

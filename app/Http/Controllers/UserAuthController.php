<?php

namespace App\Http\Controllers;

use App\Models\Volunteer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class UserAuthController extends Controller
{
    /**
     * Volunteer Login (Blade -> API)
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $baseUrl = rtrim(config('services.volunteer_api.base_url'), '/');

        // IMPORTANT: send JSON + avoid calling url('/api/...') because it points to the current web request host
        $response = Http::timeout(10)
            ->acceptJson()
            ->asJson()
            ->post($baseUrl . '/api/volunteer/login', $data);

        if ($response->failed()) {
            $msg = $response->json('message') ?? 'Invalid email or password.';
            return back()->withErrors(['email' => $msg])->withInput();
        }

        // Save token + volunteer data for later API calls (/me, etc.)
        session([
            'volunteer_api_token' => $response->json('token'),
            'volunteer'           => $response->json('volunteer'),
        ]);

        return redirect()->route('volunteer.home');
    }

    /**
     * Volunteer Registration (DB register)
     * (You can also convert this to API later if required)
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:volunteers,email'],
            'password' => ['required', 'min:6', 'confirmed'],
        ]);

        Volunteer::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => $data['password'], // hashed by model mutator if you have it
            'role'     => 'Volunteer',
            'status'   => 'Active',
        ]);

        return redirect()
            ->route('volunteer.login')
            ->with('success', 'Registration successful! Please login.');
    }

    /**
     * Volunteer Logout (Blade session)
     */
    public function logout(Request $request)
    {
        // Clear API session token
        $request->session()->forget(['volunteer_api_token', 'volunteer']);

        // If you are ALSO using auth:volunteer session guard, keep this:
        Auth::guard('volunteer')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('volunteer.login')
            ->with('success', 'Logged out successfully.');
    }
}

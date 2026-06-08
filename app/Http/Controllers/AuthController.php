<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\GuideProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectUser(Auth::user());
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return $this->redirectUser(Auth::user());
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectUser(Auth::user());
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|string|in:traveler,guide,agent',
            // Guide specific fields optionally submitted during registration
            'license_number' => 'nullable|string',
            'base_daily_rate' => 'nullable|numeric|min:0',
            'location' => 'nullable|string',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        if ($user->role === 'guide') {
            GuideProfile::create([
                'user_id' => $user->id,
                'bio' => 'Newly registered guide. Ready for bookings!',
                'license_number' => $request->license_number ?? '',
                'motac_verified' => false,
                'verified_badge' => false,
                'languages' => ['English', 'Malay'],
                'niches' => ['City Tours'],
                'base_daily_rate' => $request->base_daily_rate ?? 250.00,
                'hourly_overtime_rate' => ($request->base_daily_rate ?? 250.00) * 0.15, // 15% overtime standard estimate
                'location' => $request->location ?? 'Kuala Lumpur',
            ]);
        }

        Auth::login($user);

        return $this->redirectUser($user);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('directory');
    }

    protected function redirectUser($user)
    {
        if ($user->role === 'guide') {
            return redirect()->route('guide.dashboard');
        } elseif ($user->role === 'agent') {
            return redirect()->route('agent.dashboard');
        }
        return redirect()->route('traveler.dashboard');
    }
}

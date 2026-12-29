<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Services\Membership\InvitationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password'], 'status' => 'active'], $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();
            $user->update(['last_login_at' => now()]);

            AuditLog::record('auth.login', $user);

            if ($user->isStaffOrAdmin()) {
                return redirect()->intended(route('admin.dashboard'));
            }

            return redirect()->intended(route('member.dashboard'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records or your account is inactive.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            AuditLog::record('auth.logout', $user);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function showActivate(string $token, InvitationService $invitations)
    {
        $invitation = $invitations->findValidByToken($token);
        if (!$invitation) {
            return view('auth.activate-invalid');
        }

        return view('auth.activate', [
            'invitation' => $invitation,
            'token' => $token,
        ]);
    }

    public function activate(Request $request, string $token, InvitationService $invitations)
    {
        $invitation = $invitations->findValidByToken($token);
        if (!$invitation) {
            return view('auth.activate-invalid');
        }

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'accept_privacy' => ['accepted'],
        ]);

        $user = $invitations->activate($invitation, $validated['password']);
        Auth::login($user);

        return redirect()->route('member.dashboard')->with('success', 'Welcome to LIVINGWORD MINISTRY! Your member account is now active.');
    }
}

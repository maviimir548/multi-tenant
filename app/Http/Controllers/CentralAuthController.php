<?php

namespace App\Http\Controllers;

use App\Models\CentralAuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class CentralAuthController extends Controller
{
    public function showLogin()
    {
        return Inertia::render('Central/Auth/Login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            CentralAuditLog::record($request, 'central_auth.login_failed', [
                'email' => $request->input('email'),
            ]);

            return back()->withErrors([
                'email' => 'Invalid credentials.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        CentralAuditLog::record($request, 'central_auth.login', [
            'user_id' => $request->user()?->id,
        ]);

        return redirect()->intended(route('central.admin.dashboard'));
    }

    public function logout(Request $request)
    {
        CentralAuditLog::record($request, 'central_auth.logout', [
            'user_id' => $request->user()?->id,
        ]);

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('central.admin.login');
    }
}

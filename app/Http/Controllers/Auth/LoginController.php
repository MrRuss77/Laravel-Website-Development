<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Show the login page.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Log the user in and open the dashboard for their role.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        // A new session id after login protects against session fixation.
        $request->session()->regenerate();

        return redirect()->route($request->user()->role->dashboardRoute());
    }

    /**
     * Log the user out and clear their session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'You have been logged out.');
    }
}

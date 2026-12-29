<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    /**
     * Show the registration page.
     */
    public function create(): View
    {
        return view('auth.register', ['roles' => UserRole::publicRoles()]);
    }

    /**
     * Save the new user, log them in and open their dashboard.
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        // The User model hashes the password when it is saved.
        $user = new User($request->safe()->only(['name', 'email', 'password']));
        $user->role = $request->enum('role', UserRole::class);
        $user->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route($user->role->dashboardRoute())
            ->with('status', 'Welcome to Rakta Setu! Your account has been created.');
    }
}

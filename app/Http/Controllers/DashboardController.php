<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * /dashboard sends each user to the dashboard for their role.
     */
    public function index(Request $request): RedirectResponse
    {
        return redirect()->route($request->user()->role->dashboardRoute());
    }

    public function admin(): View
    {
        return view('dashboards.admin', [
            'totalUsers' => User::count(),
            'totalDonors' => User::where('role', UserRole::Donor)->count(),
            'totalSeekers' => User::where('role', UserRole::Seeker)->count(),
        ]);
    }

    public function donor(): View
    {
        return view('dashboards.donor');
    }

    public function seeker(): View
    {
        return view('dashboards.seeker');
    }
}

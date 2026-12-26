<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $apps = $request->user()->apps()
            ->orderByDesc('created_at')
            ->paginate(10);

        $summary = [
            'total'      => $request->user()->apps()->count(),
            'approved'   => $request->user()->apps()->where('status', 'approved')->count(),
            'pending'    => $request->user()->apps()->where('status', 'pending')->count(),
            'rejected'   => $request->user()->apps()->whereIn('status', ['rejected', 'taken_down'])->count(),
            'downloads'  => (int) $request->user()->apps()->sum('download_count'),
        ];

        return view('user.dashboard', compact('apps', 'summary'));
    }
}


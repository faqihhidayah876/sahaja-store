<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\App;
use App\Models\Download;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total'      => App::withTrashed()->count(),
            'pending'    => App::where('status', 'pending')->count(),
            'approved'   => App::where('status', 'approved')->count(),
            'rejected'   => App::where('status', 'rejected')->count(),
            'taken_down' => App::where('status', 'taken_down')->count(),
            'downloads'  => (int) App::sum('download_count'),
            'users'      => User::count(),
        ];

        // Disk usage (i386-safe: pakai float, bukan int)
        $totalBytes = floatval(@disk_total_space(base_path()));
        $freeBytes  = floatval(@disk_free_space(base_path()));
        $usedBytes  = $totalBytes - $freeBytes;
        $disk = [
            'total_gb' => round($totalBytes / 1073741824, 2),
            'free_gb'  => round($freeBytes / 1073741824, 2),
            'used_gb'  => round($usedBytes / 1073741824, 2),
            'percent'  => $totalBytes > 0 ? round(($usedBytes / $totalBytes) * 100, 1) : 0,
        ];

        // 7 hari terakhir
        $daily = Download::selectRaw('date(created_at) as d, count(*) as c')
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('d')
            ->orderBy('d')
            ->get();

        $pendingApps = App::pending()
            ->with('user:id,name,username')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'disk', 'daily', 'pendingApps'));
    }
}


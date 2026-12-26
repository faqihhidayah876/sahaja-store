<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\App;
use Illuminate\Http\Request;

class AppController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $q      = trim((string) $request->query('q', ''));
        $cat    = $request->query('category');

        $apps = App::query()
            ->when(
                $status && in_array($status, ['pending', 'approved', 'rejected', 'taken_down'], true),
                fn ($query) => $query->where('status', $status)
            )
            ->search($q)
            ->category($cat)
            ->with('user:id,name,username,sahaja_email,email,avatar')
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.apps.index', compact('apps', 'status', 'q', 'cat'));
    }

    public function show(int $id)
    {
        $app = App::withTrashed()
            ->with(['user', 'moderator', 'moderationLogs.admin'])
            ->findOrFail($id);

        return view('admin.apps.show', compact('app'));
    }
}


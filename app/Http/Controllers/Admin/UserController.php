<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::withCount('apps')
            ->orderByDesc('created_at')
            ->paginate(30);

        return view('admin.users.index', compact('users'));
    }
}


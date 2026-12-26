<?php

namespace App\Http\Controllers;

use App\Models\App;
use Illuminate\Http\Request;

class StorefrontController extends Controller
{
    public function index(Request $request)
    {
        $q    = trim((string) $request->query('q', ''));
        $cat  = $request->query('category');
        $sort = $request->query('sort', 'recent');

        $apps = App::approved()
            ->search($q)
            ->category($cat)
            ->when($sort === 'popular', fn ($query) => $query->orderByDesc('download_count'))
            ->when($sort !== 'popular', fn ($query) => $query->orderByDesc('created_at'))
            ->with('user:id,name,username,avatar')
            ->paginate(12)
            ->withQueryString();

        $counts = [
            'all'   => App::approved()->count(),
            'apk'   => App::approved()->where('category', 'apk')->count(),
            'exe'   => App::approved()->where('category', 'exe')->count(),
            'zip'   => App::approved()->where('category', 'zip')->count(),
            'other' => App::approved()->where('category', 'other')->count(),
        ];

        return view('store.index', compact('apps', 'q', 'cat', 'sort', 'counts'));
    }

    public function show(string $slug)
    {
        $app = App::approved()
            ->where('slug', $slug)
            ->with('user:id,name,username,avatar')
            ->firstOrFail();

        $related = App::approved()
            ->where('category', $app->category)
            ->where('id', '!=', $app->id)
            ->orderByDesc('download_count')
            ->limit(6)
            ->get();

        return view('store.show', compact('app', 'related'));
    }

    public function search(Request $request)
    {
        return $this->index($request);
    }
}


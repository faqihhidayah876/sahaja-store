<?php

namespace App\Http\Controllers;

use App\Models\App;
use App\Models\Download;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DownloadController extends Controller
{
    public function redirect(string $slug, Request $request)
    {
        $app = App::approved()->where('slug', $slug)->firstOrFail();

        if (! $app->download_url) {
            abort(404, 'Link download belum tersedia.');
        }

        App::whereKey($app->id)->update([
            'download_count' => DB::raw('download_count + 1'),
        ]);

        Download::create([
            'app_id'     => $app->id,
            'user_id'    => $request->user()?->id,
            'ip_hash'    => Download::hashIp((string) $request->ip()),
            'created_at' => now(),
        ]);

        return redirect()->away($app->download_url);
    }
}


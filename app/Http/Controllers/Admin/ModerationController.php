<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\App;
use App\Models\ModerationLog;
use App\Services\TempMailNotifyService;
use Illuminate\Http\Request;

class ModerationController extends Controller
{
    public function approve(Request $request, int $app)
    {
        $app = App::findOrFail($app);
        $app->update([
            'status'           => 'approved',
            'rejection_reason' => null,
            'moderated_by'     => $request->user()->id,
            'moderated_at'     => now(),
        ]);

        ModerationLog::create([
            'app_id'            => $app->id,
            'app_name_snapshot' => $app->name,
            'admin_user_id'     => $request->user()->id,
            'action'            => 'approved',
            'reason'            => null,
        ]);

        return back()->with('success', "Aplikasi \"{$app->name}\" disetujui.");
    }

    public function reject(Request $request, int $app)
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:2000']]);
        $app  = App::with('user')->findOrFail($app);

        $app->update([
            'status'           => 'rejected',
            'rejection_reason' => $data['reason'],
            'moderated_by'     => $request->user()->id,
            'moderated_at'     => now(),
        ]);

        $log = ModerationLog::create([
            'app_id'            => $app->id,
            'app_name_snapshot' => $app->name,
            'admin_user_id'     => $request->user()->id,
            'action'            => 'rejected',
            'reason'            => $data['reason'],
        ]);

        // Non-blocking email via TempMail v3.4.1
        $result = app(TempMailNotifyService::class)
            ->notifyAppRejected($app, $data['reason']);

        $log->update([
            'notified_email' => (bool) ($result['ok'] ?? false),
            'email_error'    => ($result['ok'] ?? false) ? null : ($result['error'] ?? 'unknown'),
        ]);

        return back()->with(
            'success',
            "Aplikasi \"{$app->name}\" ditolak" .
            (($result['ok'] ?? false) ? ' & email notifikasi terkirim.' : ' (email notifikasi gagal — cek log).')
        );
    }

    public function takedown(Request $request, int $app)
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:2000']]);
        $app  = App::with('user')->findOrFail($app);

        $app->update([
            'status'           => 'taken_down',
            'rejection_reason' => $data['reason'],
            'moderated_by'     => $request->user()->id,
            'moderated_at'     => now(),
        ]);

        $log = ModerationLog::create([
            'app_id'            => $app->id,
            'app_name_snapshot' => $app->name,
            'admin_user_id'     => $request->user()->id,
            'action'            => 'taken_down',
            'reason'            => $data['reason'],
        ]);

        $result = app(TempMailNotifyService::class)
            ->notifyAppTakenDown($app, $data['reason']);

        $log->update([
            'notified_email' => (bool) ($result['ok'] ?? false),
            'email_error'    => ($result['ok'] ?? false) ? null : ($result['error'] ?? 'unknown'),
        ]);

        return back()->with(
            'success',
            "Aplikasi \"{$app->name}\" diturunkan" .
            (($result['ok'] ?? false) ? ' & email notifikasi terkirim.' : ' (email notifikasi gagal — cek log).')
        );
    }

    public function restore(Request $request, int $app)
    {
        $app = App::withTrashed()->findOrFail($app);
        if ($app->trashed()) {
            $app->restore();
        }

        $app->update([
            'status'           => 'approved',
            'rejection_reason' => null,
            'moderated_by'     => $request->user()->id,
            'moderated_at'     => now(),
        ]);

        ModerationLog::create([
            'app_id'            => $app->id,
            'app_name_snapshot' => $app->name,
            'admin_user_id'     => $request->user()->id,
            'action'            => 'restored',
        ]);

        return back()->with('success', "Aplikasi \"{$app->name}\" dipulihkan.");
    }

    public function delete(Request $request, int $app)
    {
        $app = App::withTrashed()->findOrFail($app);
        ModerationLog::create([
            'app_id'            => $app->id,
            'app_name_snapshot' => $app->name,
            'admin_user_id'     => $request->user()->id,
            'action'            => 'deleted',
            'reason'            => $request->input('reason'),
        ]);
        $app->forceDelete();

        return redirect()->route('admin.apps.index')->with('success', 'Aplikasi dihapus permanen.');
    }

    public function logs(Request $request)
    {
        $logs = ModerationLog::with(['app:id,name,slug', 'admin:id,name,username'])
            ->orderByDesc('created_at')
            ->paginate(30);

        return view('admin.logs.index', compact('logs'));
    }
}


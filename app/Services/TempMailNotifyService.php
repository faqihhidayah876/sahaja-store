<?php

namespace App\Services;

use App\Models\App;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TempMailNotifyService
{
    private function baseUrl(): string
    {
        return rtrim((string) config('services.tempmail.url'), '/');
    }

    private function secret(): string
    {
        return (string) config('services.tempmail.internal_secret');
    }

    private function http()
    {
        return Http::withHeaders([
            'X-Internal-Secret' => $this->secret(),
            'Accept'            => 'application/json',
        ])->timeout(10);
    }

    /**
     * Pastikan mailbox permanen user ada di TempMail (idempotent).
     * Return: ['ok' => bool, 'error' => ?string]
     */
    public function ensurePermanentMailbox(?string $username, ?string $sahajaUserId, ?string $sahajaEmail): array
    {
        if (! $username || ! $sahajaEmail) {
            return ['ok' => false, 'error' => 'Data user tidak lengkap (username/sahaja_email kosong)'];
        }
        if ($this->baseUrl() === '' || $this->secret() === '') {
            return ['ok' => false, 'error' => 'TempMail URL/secret belum dikonfigurasi'];
        }

        try {
            $res = $this->http()->post($this->baseUrl() . '/api/internal/ensure-permanent-mailbox', [
                'username'       => $username,
                'sahaja_user_id' => $sahajaUserId,
                'sahaja_email'   => $sahajaEmail,
            ]);

            if ($res->successful()) {
                return ['ok' => true, 'data' => $res->json()];
            }

            return ['ok' => false, 'error' => "HTTP {$res->status()}: " . substr($res->body(), 0, 300)];
        } catch (\Throwable $e) {
            Log::warning('TempMail ensure-permanent-mailbox failed', [
                'username' => $username,
                'error'    => $e->getMessage(),
            ]);

            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Kirim notifikasi email ke inbox TempMail user.
     * Return: ['ok' => bool, 'error' => ?string, 'email_id' => ?int]
     */
    public function notify(string $to, string $subject, string $bodyText, string $bodyHtml, array $opts = []): array
    {
        if ($this->baseUrl() === '' || $this->secret() === '') {
            return ['ok' => false, 'error' => 'TempMail URL/secret belum dikonfigurasi'];
        }

        try {
            $res = $this->http()->post($this->baseUrl() . '/api/internal/notify', [
                'to'               => $to,
                'sender_name'      => $opts['sender_name']  ?? config('services.tempmail.sender_name'),
                'sender_email'     => $opts['sender_email'] ?? config('services.tempmail.sender_email'),
                'subject'          => $subject,
                'body_text'        => $bodyText,
                'body_html'        => $bodyHtml,
                'is_admin_message' => true,
                'label'            => $opts['label'] ?? 'important',
            ]);

            if ($res->successful()) {
                return ['ok' => true, 'email_id' => $res->json('email_id')];
            }

            if ($res->status() === 404) {
                return ['ok' => false, 'error' => 'mailbox_not_found (TempMail 404)'];
            }

            return ['ok' => false, 'error' => "HTTP {$res->status()}: " . substr($res->body(), 0, 300)];
        } catch (\Throwable $e) {
            Log::warning('TempMail notify failed', [
                'to'    => $to,
                'error' => $e->getMessage(),
            ]);

            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Alur lengkap: ensure mailbox permanen dulu, lalu notify.
     * Non-blocking: return ['ok' => bool, 'error' => ?string].
     */
    public function notifyUser(App $app, string $subject, string $bodyText, string $bodyHtml): array
    {
        $user = $app->user;
        if (! $user || ! $user->sahaja_email) {
            return ['ok' => false, 'error' => 'User tidak punya sahaja_email'];
        }

        // Step 1: ensure mailbox permanen (idempotent)
        $ensure = $this->ensurePermanentMailbox(
            $user->username,
            (string) $user->provider_user_id,
            $user->sahaja_email
        );

        // Jika ensure gagal, tetap coba notify (mungkin mailbox sudah ada dari login sebelumnya)
        if (! $ensure['ok']) {
            Log::info('TempMail ensure failed, trying notify anyway', [
                'app_id'       => $app->id,
                'ensure_error' => $ensure['error'] ?? null,
            ]);
        }

        // Step 2: kirim notifikasi
        return $this->notify($user->sahaja_email, $subject, $bodyText, $bodyHtml);
    }

    public function notifyAppRejected(App $app, string $reason): array
    {
        $user = $app->user;
        if (! $user) {
            return ['ok' => false, 'error' => 'User tidak ditemukan'];
        }

        $subject = "[SAHAJA Store] Aplikasi \"{$app->name}\" Ditolak";
        $text = "Halo {$user->name} ({$user->username}),\n\n"
            . "Aplikasi \"{$app->name}\" yang Anda unggah telah ditolak oleh admin.\n\n"
            . "Alasan: {$reason}\n\n"
            . "Anda dapat memperbaiki dan mengunggah ulang.\n\n"
            . "— SAHAJA Store Admin";

        $html = view('emails.app_rejected', [
            'app'    => $app,
            'user'   => $user,
            'reason' => $reason,
        ])->render();

        return $this->notifyUser($app, $subject, $text, $html);
    }

    public function notifyAppTakenDown(App $app, string $reason): array
    {
        $user = $app->user;
        if (! $user) {
            return ['ok' => false, 'error' => 'User tidak ditemukan'];
        }

        $subject = "[SAHAJA Store] Aplikasi \"{$app->name}\" Diturunkan";
        $text = "Halo {$user->name} ({$user->username}),\n\n"
            . "Aplikasi \"{$app->name}\" telah diturunkan dari SAHAJA Store.\n\n"
            . "Alasan: {$reason}\n\n"
            . "Jika Anda merasa ini keliru, hubungi admin.\n\n"
            . "— SAHAJA Store Admin";

        $html = view('emails.app_takedown', [
            'app'    => $app,
            'user'   => $user,
            'reason' => $reason,
        ])->render();

        return $this->notifyUser($app, $subject, $text, $html);
    }
}


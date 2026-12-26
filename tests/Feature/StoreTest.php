<?php

namespace Tests\Feature;

use App\Models\App;
use App\Models\Download;
use App\Models\ModerationLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    private function makeApp(User $user, array $overrides = []): App
    {
        return App::create(array_merge([
            'user_id'         => $user->id,
            'name'            => 'Sample App',
            'slug'            => 'sample-app-' . uniqid(),
            'description'     => 'Deskripsi sample app untuk testing.',
            'category'        => 'apk',
            'version'         => '1.0.0',
            'download_url'    => 'https://cloud.sahaja-ai.my.id/share/abc123',
            'download_source' => 'cloud_sahaja',
            'size_mb'         => 45,
            'status'          => 'approved',
        ], $overrides));
    }

    public function test_storefront_shows_only_approved_apps_and_filters(): void
    {
        $user = User::factory()->create();
        $approved = $this->makeApp($user, ['name' => 'ReVanced Manager', 'slug' => 'revanced-manager', 'category' => 'apk', 'status' => 'approved']);
        $pending  = $this->makeApp($user, ['name' => 'Secret Draft', 'slug' => 'secret-draft', 'category' => 'exe', 'status' => 'pending']);

        $this->get('/')
            ->assertOk()
            ->assertSee($approved->name)
            ->assertDontSee($pending->name);

        $this->get('/?q=ReVanced&category=apk')
            ->assertOk()
            ->assertSee($approved->name);

        $this->get('/apps/' . $approved->slug)->assertOk()->assertSee($approved->name);
        $this->get('/apps/' . $pending->slug)->assertNotFound();
    }

    public function test_download_increments_counter_logs_and_redirects(): void
    {
        $user = User::factory()->create();
        $app  = $this->makeApp($user, [
            'slug'         => 'dl-test',
            'download_url' => 'https://example.com/app.apk',
            'status'       => 'approved',
        ]);

        $response = $this->get('/apps/dl-test/download');
        $response->assertRedirect('https://example.com/app.apk');

        $this->assertEquals(1, $app->fresh()->download_count);
        $this->assertEquals(1, Download::where('app_id', $app->id)->count());
    }

    public function test_download_rate_limit_blocks_31st_request(): void
    {
        $user = User::factory()->create();
        $this->makeApp($user, ['slug' => 'rate-app', 'status' => 'approved']);

        for ($i = 0; $i < 30; $i++) {
            $this->get('/apps/rate-app/download')->assertRedirect();
        }

        $this->get('/apps/rate-app/download')->assertStatus(429);
    }

    public function test_user_can_submit_edit_and_soft_delete_own_app_and_idor_blocked(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        // Submit
        $this->actingAs($owner)
            ->post('/upload', [
                'name'         => 'My Cool Tool',
                'description'  => 'Aplikasi keren untuk Windows.',
                'category'     => 'exe',
                'version'      => '2.0',
                'download_url' => 'https://github.com/example/cool/releases/download/v2/app.exe',
                'size_mb'      => 120,
            ])
            ->assertRedirect(route('user.dashboard'));

        $app = App::where('name', 'My Cool Tool')->firstOrFail();
        $this->assertEquals('pending', $app->status);
        $this->assertEquals('my-cool-tool', $app->slug);

        // Approve app then edit download_url -> should revert to pending
        $app->update(['status' => 'approved']);

        $this->actingAs($owner)
            ->put("/apps/{$app->id}", [
                'name'         => 'My Cool Tool',
                'description'  => 'Aplikasi keren untuk Windows.',
                'category'     => 'exe',
                'version'      => '2.1',
                'download_url' => 'https://github.com/example/cool/releases/download/v2.1/app.exe',
                'size_mb'      => 125,
            ])
            ->assertRedirect(route('user.dashboard'));

        $this->assertEquals('pending', $app->fresh()->status);

        // IDOR check: other user cannot edit or delete
        $this->actingAs($other)->get("/apps/{$app->id}/edit")->assertNotFound();
        $this->actingAs($other)->delete("/apps/{$app->id}")->assertNotFound();

        // Owner soft delete
        $this->actingAs($owner)
            ->delete("/apps/{$app->id}")
            ->assertRedirect(route('user.dashboard'));

        $this->assertSoftDeleted('apps', ['id' => $app->id]);
    }

    public function test_non_admin_cannot_access_admin_panel(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->actingAs($user)->get('/admin/apps')->assertForbidden();
    }

    public function test_admin_moderation_flows_and_tempmail_notifications(): void
    {
        config()->set('services.tempmail.url', 'https://tempmail.sahaja-ai.my.id');
        config()->set('services.tempmail.internal_secret', 'test-secret-32hex');

        $admin  = User::factory()->admin()->create();
        $author = User::factory()->create([
            'username'     => 'budi',
            'sahaja_email' => 'budi@sahaja-ai.my.id',
        ]);
        $app = $this->makeApp($author, ['name' => 'Budi App', 'status' => 'pending']);

        // Dashboard loads
        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Penggunaan Disk Server');

        // Approve
        $this->actingAs($admin)->post("/admin/apps/{$app->id}/approve")->assertRedirect();
        $this->assertEquals('approved', $app->fresh()->status);

        // Takedown with successful TempMail API
        Http::fake([
            'https://tempmail.sahaja-ai.my.id/api/internal/ensure-permanent-mailbox' => Http::response(['ok' => true], 200),
            'https://tempmail.sahaja-ai.my.id/api/internal/notify'                   => Http::response(['ok' => true, 'email_id' => 99], 200),
        ]);

        $this->actingAs($admin)
            ->post("/admin/apps/{$app->id}/takedown", ['reason' => 'Link rusak 404'])
            ->assertRedirect();

        $this->assertEquals('taken_down', $app->fresh()->status);
        $this->assertEquals('Link rusak 404', $app->fresh()->rejection_reason);

        $log = ModerationLog::where('app_id', $app->id)->where('action', 'taken_down')->firstOrFail();
        $this->assertTrue($log->notified_email);
        $this->assertNull($log->email_error);

        Http::assertSent(function ($request) {
            return $request->url() === 'https://tempmail.sahaja-ai.my.id/api/internal/notify'
                && $request->hasHeader('X-Internal-Secret', 'test-secret-32hex')
                && $request['is_admin_message'] === true
                && $request['label'] === 'important'
                && $request['to'] === 'budi@sahaja-ai.my.id';
        });

        // Hard delete: log must persist with app_name_snapshot and null app_id
        $this->actingAs($admin)
            ->delete("/admin/apps/{$app->id}")
            ->assertRedirect(route('admin.apps.index'));

        $this->assertDatabaseMissing('apps', ['id' => $app->id]);
        $this->assertDatabaseHas('moderation_logs', [
            'app_name_snapshot' => 'Budi App',
            'action'            => 'deleted',
            'app_id'            => null,
        ]);
    }

    public function test_tempmail_failure_is_non_blocking_on_reject(): void
    {
        config()->set('services.tempmail.url', 'https://tempmail.sahaja-ai.my.id');
        config()->set('services.tempmail.internal_secret', 'test-secret-32hex');

        $admin  = User::factory()->admin()->create();
        $author = User::factory()->create(['username' => 'ani', 'sahaja_email' => 'ani@sahaja-ai.my.id']);
        $app    = $this->makeApp($author, ['name' => 'Ani App', 'status' => 'pending']);

        Http::fake([
            'https://tempmail.sahaja-ai.my.id/*' => Http::response(['error' => 'server down'], 500),
        ]);

        $this->actingAs($admin)
            ->post("/admin/apps/{$app->id}/reject", ['reason' => 'Deskripsi tidak jelas'])
            ->assertRedirect();

        $this->assertEquals('rejected', $app->fresh()->status);

        $log = ModerationLog::where('app_id', $app->id)->where('action', 'rejected')->firstOrFail();
        $this->assertFalse($log->notified_email);
        $this->assertNotNull($log->email_error);
    }
}


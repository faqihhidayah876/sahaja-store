<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\App;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AppController extends Controller
{
    public function create()
    {
        return view('user.upload');
    }

    public function store(Request $request)
    {
        $data = $this->validateApp($request);

        $data['user_id']         = $request->user()->id;
        $data['slug']            = $this->uniqueSlug($data['name'], $data['slug'] ?? null);
        $data['status']          = 'pending';
        $data['download_source'] = $data['download_source'] ?? $this->detectSource($data['download_url']);

        $app = App::create($data);

        return redirect()->route('user.dashboard')
            ->with('success', "Aplikasi \"{$app->name}\" berhasil diunggah dan menunggu moderasi admin.");
    }

    public function edit(Request $request, int $id)
    {
        $app = $request->user()->apps()->findOrFail($id);

        return view('user.edit', compact('app'));
    }

    public function update(Request $request, int $id)
    {
        $app  = $request->user()->apps()->findOrFail($id);
        $data = $this->validateApp($request, $app->id);

        if (! empty($data['slug']) && $data['slug'] !== $app->slug) {
            $data['slug'] = $this->uniqueSlug($data['name'], $data['slug'], $app->id);
        } else {
            unset($data['slug']);
        }

        $data['download_source'] = $data['download_source'] ?? $this->detectSource($data['download_url']);

        // Jika download_url berubah dan app sudah approved → kembalikan ke pending
        if ($app->status === 'approved' && ($data['download_url'] ?? '') !== $app->download_url) {
            $data['status']       = 'pending';
            $data['moderated_at'] = null;
            $data['moderated_by'] = null;
        }

        $app->update($data);

        return redirect()->route('user.dashboard')
            ->with('success', 'Aplikasi berhasil diperbarui.');
    }

    public function destroy(Request $request, int $id)
    {
        $app = $request->user()->apps()->findOrFail($id);
        $app->delete(); // soft delete

        return redirect()->route('user.dashboard')
            ->with('success', 'Aplikasi berhasil dihapus.');
    }

    private function validateApp(Request $request, ?int $ignoreId = null): array
    {
        // Filter empty screenshot URLs before validation
        if ($request->has('screenshots') && is_array($request->input('screenshots'))) {
            $filtered = array_values(array_filter(
                array_map(fn ($v) => is_string($v) ? trim($v) : '', $request->input('screenshots')),
                fn ($v) => $v !== ''
            ));
            $request->merge(['screenshots' => $filtered ?: null]);
        }

        $validated = $request->validate([
            'name'            => ['required', 'string', 'max:120'],
            'slug'            => ['nullable', 'string', 'max:140', 'regex:/^[a-z0-9-]+$/'],
            'description'     => ['required', 'string', 'max:4000'],
            'category'        => ['required', 'in:apk,exe,zip,other'],
            'version'         => ['nullable', 'string', 'max:50'],
            'download_url'    => ['required', 'url:http,https', 'max:2048'],
            'download_source' => ['nullable', 'in:cloud_sahaja,external'],
            'icon_url'        => ['nullable', 'url:http,https', 'max:2048'],
            'screenshots'     => ['nullable', 'array', 'max:5'],
            'screenshots.*'   => ['url:http,https', 'max:2048'],
            'license_info'    => ['nullable', 'string', 'max:100'],
            'size_mb'         => ['nullable', 'integer', 'min:0', 'max:10000'],
        ]);

        return $validated;
    }

    private function detectSource(string $url): string
    {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));

        return str_contains($host, 'cloud.sahaja-ai.my.id') ? 'cloud_sahaja' : 'external';
    }

    private function uniqueSlug(string $name, ?string $manual, ?int $ignoreId = null): string
    {
        $base = $manual ? Str::slug($manual) : Str::slug($name);
        if ($base === '') {
            $base = 'app';
        }

        $slug = $base;
        $i    = 1;

        while (
            App::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}


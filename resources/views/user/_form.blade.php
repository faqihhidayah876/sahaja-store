@php
    $existingShots = old('screenshots', $app?->screenshots ?? []);
    if (! is_array($existingShots) || empty($existingShots)) {
        $existingShots = [''];
    }
@endphp

<div class="space-y-5" x-data="{ shots: @js(array_values($existingShots)) }">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <x-input
            name="name"
            label="Nama Aplikasi"
            required
            maxlength="120"
            value="{{ old('name', $app?->name) }}"
            placeholder="Contoh: ReVanced Manager"
        />

        <x-input
            name="slug"
            label="Slug URL (Opsional)"
            maxlength="140"
            value="{{ old('slug', $app?->slug) }}"
            placeholder="otomatis-dari-nama"
            hint="Hanya huruf kecil, angka, dan tanda hubung (-)."
        />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="space-y-1.5">
            <label for="category" class="block text-sm font-medium text-[var(--text)]">Kategori <span class="text-red-500">*</span></label>
            <select id="category" name="category" required class="input-base">
                @php $selectedCat = old('category', $app?->category ?? 'apk'); @endphp
                <option value="apk" @selected($selectedCat === 'apk')>Android (APK)</option>
                <option value="exe" @selected($selectedCat === 'exe')>Windows (EXE)</option>
                <option value="zip" @selected($selectedCat === 'zip')>Arsip (ZIP)</option>
                <option value="other" @selected($selectedCat === 'other')>Lainnya</option>
            </select>
            @error('category')<p class="text-xs text-red-500">{{ $message }}</p>@enderror
        </div>

        <x-input
            name="version"
            label="Versi"
            maxlength="50"
            value="{{ old('version', $app?->version) }}"
            placeholder="1.20.0"
        />

        <x-input
            name="size_mb"
            type="number"
            min="0"
            max="10000"
            label="Ukuran (MB)"
            value="{{ old('size_mb', $app?->size_mb) }}"
            placeholder="Contoh: 45"
            hint="Dalam Megabyte (MB)."
        />
    </div>

    <div class="space-y-1.5">
        <label for="description" class="block text-sm font-medium text-[var(--text)]">Deskripsi <span class="text-red-500">*</span></label>
        <textarea
            id="description"
            name="description"
            rows="5"
            required
            maxlength="4000"
            placeholder="Jelaskan fitur utama, cara instalasi, atau catatan versi..."
            class="input-base resize-y"
        >{{ old('description', $app?->description) }}</textarea>
        @error('description')<p class="text-xs text-red-500">{{ $message }}</p>@enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="sm:col-span-2">
            <x-input
                name="download_url"
                type="url"
                label="Link Download (HTTP/HTTPS)"
                required
                maxlength="2048"
                value="{{ old('download_url', $app?->download_url) }}"
                placeholder="https://cloud.sahaja-ai.my.id/share/... atau GitHub Releases"
                hint="Model link-only: file tidak diupload ke SAHAJA Store."
            />
        </div>

        <div class="space-y-1.5">
            <label for="download_source" class="block text-sm font-medium text-[var(--text)]">Sumber Link</label>
            <select id="download_source" name="download_source" class="input-base">
                @php $selectedSource = old('download_source', $app?->download_source ?? 'external'); @endphp
                <option value="cloud_sahaja" @selected($selectedSource === 'cloud_sahaja')>Cloud SAHAJA</option>
                <option value="external" @selected($selectedSource === 'external')>Eksternal</option>
            </select>
            @error('download_source')<p class="text-xs text-red-500">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <x-input
            name="icon_url"
            type="url"
            label="URL Ikon Aplikasi (Opsional)"
            maxlength="2048"
            value="{{ old('icon_url', $app?->icon_url) }}"
            placeholder="https://.../icon.png"
        />

        <x-input
            name="license_info"
            label="Lisensi / Sumber Rilis (Opsional)"
            maxlength="100"
            value="{{ old('license_info', $app?->license_info) }}"
            placeholder="Contoh: MIT, GPLv3, GitHub Releases"
        />
    </div>

    {{-- Screenshots URL array (max 5) --}}
    <div class="space-y-2">
        <div class="flex items-center justify-between">
            <label class="block text-sm font-medium text-[var(--text)]">URL Screenshot (Opsional, maks 5)</label>
            <button
                type="button"
                x-show="shots.length < 5"
                @click="shots.push('')"
                class="text-xs font-semibold text-[var(--accent)] hover:underline cursor-pointer"
            >
                + Tambah URL
            </button>
        </div>

        <template x-for="(shot, index) in shots" :key="index">
            <div class="flex items-center gap-2">
                <input
                    type="url"
                    name="screenshots[]"
                    x-model="shots[index]"
                    maxlength="2048"
                    placeholder="https://.../screenshot.png"
                    class="input-base"
                >
                <button
                    type="button"
                    x-show="shots.length > 1"
                    @click="shots.splice(index, 1)"
                    class="p-2.5 rounded-[var(--radius-sm)] border border-[var(--border)] hover:bg-red-500/10 hover:text-red-500 text-[var(--muted)] cursor-pointer"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </template>
        @error('screenshots')<p class="text-xs text-red-500">{{ $message }}</p>@enderror
        @error('screenshots.*')<p class="text-xs text-red-500">{{ $message }}</p>@enderror
    </div>
</div>


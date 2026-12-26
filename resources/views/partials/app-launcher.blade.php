@php
    $storeLogo = file_exists(public_path('images/logo-sahaja.png'))
        ? asset('images/logo-sahaja.png')
        : 'https://i.ibb.co.com/bjsSTrVm/logo-SAHAJA-orange.png';

    $apps = [
        [
            'name'          => 'SAHAJA AI',
            'url'           => 'https://sahaja-ai.my.id',
            'logo'          => 'https://i.ibb.co.com/jZZ0648R/Logo-SAHAJA-AI.png',
            'fallback_logo' => null,
            'initials'      => 'AI',
            'active'        => false,
        ],
        [
            'name'          => 'TempMail',
            'url'           => 'https://tempmail.sahaja-ai.my.id',
            'logo'          => 'https://cdn.dbimg.app/5wIkMAB5.png',
            'fallback_logo' => 'https://cdn.dbimg.app/M4mw49WL.png',
            'initials'      => 'TM',
            'active'        => false,
        ],
        [
            'name'          => 'SAHAJA Store',
            'url'           => 'https://store.sahaja-ai.my.id',
            'logo'          => $storeLogo,
            'fallback_logo' => null,
            'initials'      => 'ST',
            'active'        => true,
        ],
        [
            'name'          => 'Cloud Sahaja',
            'url'           => 'https://cloud.sahaja-ai.my.id',
            'logo'          => 'https://cdn.dbimg.app/TVHxIiqe.png',
            'fallback_logo' => null,
            'initials'      => 'CL',
            'active'        => false,
        ],
        [
            'name'          => 'SAHAJA ID',
            'url'           => 'https://auth.sahaja-ai.my.id',
            'logo'          => 'https://auth.sahaja-ai.my.id/images/sahaja-id-logo.png',
            'fallback_logo' => null,
            'initials'      => 'ID',
            'active'        => false,
        ],
    ];
@endphp

<div
    x-data="appLauncher()"
    @click.outside="close()"
    @keydown.escape.window="close(true)"
    class="relative"
>
    {{-- Trigger Button (9-dot Google Workspace style) --}}
    <button
        type="button"
        x-ref="trigger"
        @click="toggle()"
        aria-haspopup="menu"
        :aria-expanded="open.toString()"
        aria-label="Buka daftar aplikasi SAHAJA"
        class="app-launcher-btn"
        :class="open ? 'is-open' : ''"
    >
        <svg class="w-[19px] h-[19px]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <circle cx="5" cy="5" r="2"/>
            <circle cx="12" cy="5" r="2"/>
            <circle cx="19" cy="5" r="2"/>
            <circle cx="5" cy="12" r="2"/>
            <circle cx="12" cy="12" r="2"/>
            <circle cx="19" cy="12" r="2"/>
            <circle cx="5" cy="19" r="2"/>
            <circle cx="12" cy="19" r="2"/>
            <circle cx="19" cy="19" r="2"/>
        </svg>
    </button>

    {{-- Mobile Backdrop --}}
    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="close()"
        class="fixed inset-0 z-40 bg-black/30 sm:hidden"
        aria-hidden="true"
    ></div>

    {{-- Google Workspace Style 3-Column Launcher Panel --}}
    <div
        x-ref="panel"
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 translate-y-3"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2"
        role="menu"
        aria-label="Daftar aplikasi SAHAJA Suite"
        class="app-launcher-panel fixed left-3 right-3 bottom-3 z-50 max-h-[70vh] overflow-y-auto rounded-[24px] p-3.5 sm:absolute sm:left-auto sm:right-0 sm:bottom-auto sm:top-[calc(100%+10px)] sm:w-[304px] sm:max-h-none sm:rounded-[20px] sm:p-3"
    >
        <div class="grid grid-cols-3 gap-1.5">
            @foreach ($apps as $item)
                <a
                    href="{{ $item['url'] }}"
                    role="menuitem"
                    @click="close()"
                    @if ($item['active']) aria-current="page" @endif
                    class="app-launcher-item group relative flex flex-col items-center justify-center gap-2 px-2 py-3 rounded-[14px] min-w-0 outline-none focus-visible:ring-2 focus-visible:ring-[var(--accent)] {{ $item['active'] ? 'is-active' : '' }}"
                >
                    @if ($item['active'])
                        <span
                            title="Aplikasi aktif saat ini"
                            class="absolute top-2 right-2 w-1.5 h-1.5 rounded-full bg-[var(--accent)]"
                        ></span>
                    @endif

                    <div
                        x-data="{
                            src: @js($item['logo']),
                            fallback: @js($item['fallback_logo']),
                            imgError: false,
                            handleErr() {
                                if (this.fallback && this.src !== this.fallback) {
                                    this.src = this.fallback;
                                } else {
                                    this.imgError = true;
                                }
                            }
                        }"
                        class="w-11 h-11 rounded-[12px] shrink-0 overflow-hidden flex items-center justify-center transition-transform duration-150 group-hover:scale-105"
                    >
                        <img
                            x-show="!imgError"
                            :src="src"
                            alt="{{ $item['name'] }}"
                            loading="lazy"
                            x-on:error="handleErr()"
                            class="w-full h-full object-contain"
                        >
                        <span
                            x-show="imgError"
                            x-cloak
                            class="w-full h-full flex items-center justify-center text-sm font-bold text-[var(--accent)] bg-[var(--accent-soft)] rounded-[12px]"
                        >
                            {{ $item['initials'] }}
                        </span>
                    </div>

                    <span class="text-[12px] font-medium text-[var(--text)] group-hover:text-[var(--accent)] transition-colors text-center leading-tight truncate w-full">
                        {{ $item['name'] }}
                    </span>
                </a>
            @endforeach
        </div>

        <div class="mt-2.5 pt-2.5 border-t border-[var(--border)] text-center">
            <p class="text-[11.5px] text-[var(--muted)]">Explore more about SAHAJA Suite!</p>
        </div>
    </div>
</div>

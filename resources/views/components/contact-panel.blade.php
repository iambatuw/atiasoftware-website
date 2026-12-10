@props([
    'title' => 'İletişim Kanalları',
    'badge' => 'Çorlu Merkez',
    'showLegalName' => false,
])

@php
    $company = \App\Data\Catalog::COMPANY;
@endphp

<div class="atia-panel overflow-hidden">
    <div class="flex items-center justify-between gap-3 border-b border-surface-border px-6 py-5">
        <h2 class="text-lg font-bold text-ink">{{ $title }}</h2>
        @if($badge)
            <span class="inline-flex items-center gap-2 rounded-full bg-atia-100 px-3 py-1 text-xs font-semibold text-atia-700">
                <span class="h-1.5 w-1.5 rounded-full bg-atia-600"></span>
                {{ $badge }}
            </span>
        @endif
    </div>

    <div class="divide-y divide-surface-border/80">
        @if($showLegalName)
            <div class="px-6 py-4.5">
                <div class="text-xs font-semibold text-ink-secondary">Resmi Ticari Unvan</div>
                <div class="mt-1 text-sm font-semibold text-ink leading-snug">{{ $company['legal_name'] }}</div>
            </div>
        @endif

        <a href="{{ $company['phone_href'] }}" class="atia-panel-row group flex items-center justify-between gap-4 px-6 py-4.5">
            <div class="flex items-center gap-4 min-w-0">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-atia-100 text-atia-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <div class="text-xs font-semibold text-ink-secondary">Doğrudan Telefon</div>
                    <div class="mt-0.5 text-lg font-bold text-atia-600 group-hover:text-atia-700 transition-colors tabular-nums">
                        {{ $company['phone_display'] }}
                    </div>
                </div>
            </div>
            <svg class="h-4 w-4 shrink-0 text-ink-secondary group-hover:text-atia-600 group-hover:translate-x-1 transition-all" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
            </svg>
        </a>

        <a href="mailto:{{ $company['email'] }}" class="atia-panel-row group flex items-center justify-between gap-4 px-6 py-4.5">
            <div class="flex items-center gap-4 min-w-0">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-atia-100 text-atia-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <div class="text-xs font-semibold text-ink-secondary">E-Posta</div>
                    <div class="mt-0.5 text-sm font-bold text-ink group-hover:text-atia-600 transition-colors truncate">
                        {{ $company['email'] }}
                    </div>
                </div>
            </div>
            <svg class="h-4 w-4 shrink-0 text-ink-secondary group-hover:text-atia-600 group-hover:translate-x-1 transition-all" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
            </svg>
        </a>

        <a href="{{ $company['maps_url'] }}"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="Aksiyon Bilişim adresini Google Haritalar üzerinde aç"
            class="atia-panel-row group flex items-center justify-between gap-4 px-6 py-4.5">
            <div class="flex items-start gap-4 min-w-0">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-atia-100 text-atia-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <div class="text-xs font-semibold text-ink-secondary">Merkez Ofis ({{ $company['maps_place_name'] }})</div>
                    <p class="mt-0.5 text-sm font-medium text-ink group-hover:text-atia-600 transition-colors leading-relaxed">{{ $company['address'] }}</p>
                    <span class="mt-1 inline-block text-xs font-semibold text-atia-600">Google Haritalar'da Aç</span>
                </div>
            </div>
            <svg class="h-4 w-4 shrink-0 text-ink-secondary group-hover:text-atia-600 group-hover:translate-x-1 transition-all" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
            </svg>
        </a>
    </div>
</div>

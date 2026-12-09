@extends('layouts.app')

@section('title', $item['name'] . ' | ATİA E-Dönüşüm')
@section('meta_description', $item['summary'])

@section('content')
    @php $company = \App\Data\Catalog::COMPANY; @endphp

    <section class="bg-gradient-to-b from-atia-100/70 to-surface-canvas pt-10 pb-14 sm:pt-16 sm:pb-20 border-b border-surface-border">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <nav class="mb-6 flex items-center gap-2 text-xs font-medium text-ink-secondary" aria-label="Sayfa Yolu">
                <a href="{{ route('home') }}" class="hover:text-atia-600 transition-colors">Ana Sayfa</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('edonusum.index') }}" class="hover:text-atia-600 transition-colors">E-Dönüşüm</a>
                <span aria-hidden="true">/</span>
                <span class="text-ink font-semibold">{{ $item['name'] }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                <div class="lg:col-span-7">
                    <h1 class="display-hero text-ink">{{ $item['name'] }}</h1>
                    <p class="mt-3 text-xl sm:text-2xl font-semibold text-atia-700 leading-snug">
                        {{ $item['headline'] }}
                    </p>
                    <p class="mt-4 text-base text-ink-secondary leading-relaxed">
                        {{ $item['summary'] }}
                    </p>
                    <div class="mt-8 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                        <a href="{{ route('demo') }}?urun={{ $item['slug'] }}" class="touch-target inline-flex items-center justify-center rounded-full bg-atia-600 px-6 py-3.5 text-base font-semibold text-white hover:bg-atia-700 transition-colors">
                            {{ $item['name'] }} Başvurusu Yap
                        </a>
                        <a href="{{ $company['phone_href'] }}" class="touch-target inline-flex items-center justify-center rounded-full border border-surface-border bg-surface-card px-6 py-3.5 text-base font-semibold text-ink hover:border-atia-400 transition-colors tabular-nums">
                            {{ $company['phone_display'] }}
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="rounded-3xl border border-surface-border bg-surface-card p-6 sm:p-7 shadow-lg shadow-atia-900/5">
                        <h2 class="text-lg font-bold text-ink">Sağladığı Avantajlar</h2>
                        <ul class="mt-4 space-y-3">
                            @foreach($item['benefits'] as $benefit)
                                <li class="flex items-start gap-3 text-sm sm:text-base text-ink">
                                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-atia-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" />
                                    </svg>
                                    <span>{{ $benefit }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-14 sm:py-16 bg-surface-soft/50">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <h2 class="text-xl font-bold text-ink">Diğer E-Dönüşüm Hizmetleri</h2>
            <div class="mt-5 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
                @foreach($allItems as $other)
                    @if($other['slug'] !== $item['slug'])
                        <a href="{{ route('edonusum.show', $other['slug']) }}" class="atia-card p-3.5 text-sm font-semibold text-ink hover:text-atia-700">
                            {{ $other['name'] }}
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    </section>
@endsection

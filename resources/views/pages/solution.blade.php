@extends('layouts.app')

@php
    $seo = \App\Data\Catalog::solutionSeo($solution);
    $solSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Service',
                'name' => $solution['name'],
                'serviceType' => $solution['name'],
                'description' => $seo['description'],
                'url' => route('solution.show', $solution['slug']),
                'provider' => ['@id' => url('/') . '#business'],
                'areaServed' => ['Çorlu', 'Tekirdağ', 'İstanbul', 'Türkiye'],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Ana Sayfa', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $solution['name'], 'item' => route('solution.show', $solution['slug'])],
                ],
            ],
        ],
    ];
@endphp

@section('title', $seo['title'])
@section('meta_description', $seo['description'])
@section('meta_keywords', $seo['keywords'])

@push('structured_data')
    <script type="application/ld+json">{!! json_encode($solSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')
    @php $company = \App\Data\Catalog::COMPANY; @endphp

    <section class="bg-gradient-to-b from-[#cbd5e0] to-surface-canvas pt-10 pb-14 sm:pt-16 sm:pb-20 border-b border-surface-border">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <nav class="mb-6 flex items-center gap-2 text-xs font-medium text-ink-secondary" aria-label="Sayfa Yolu">
                <a href="{{ route('home') }}" class="hover:text-atia-600 transition-colors">Ana Sayfa</a>
                <span aria-hidden="true">/</span>
                <span class="text-ink font-semibold">{{ $solution['name'] }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                <div class="lg:col-span-7">
                    <h1 class="display-hero text-ink">{{ $solution['name'] }}</h1>
                    <p class="mt-3 text-xl sm:text-2xl font-semibold text-atia-600 leading-snug">
                        {{ $solution['headline'] }}
                    </p>
                    <p class="mt-4 text-base text-ink-secondary leading-relaxed">
                        {{ $solution['summary'] }}
                    </p>

                    <div class="mt-8 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                        <a href="{{ route('demo') }}?urun={{ $solution['slug'] }}" class="touch-target inline-flex items-center justify-center rounded-full bg-atia-600 px-6 py-3.5 text-base font-semibold text-white hover:bg-atia-700 transition-colors">
                            Teklif ve Bilgi Al
                        </a>
                        <a href="{{ $company['phone_href'] }}" class="touch-target inline-flex items-center justify-center rounded-full border border-surface-border bg-surface-card px-6 py-3.5 text-base font-semibold text-ink hover:border-atia-500 transition-colors tabular-nums">
                            {{ $company['phone_display'] }}
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="atia-panel overflow-hidden">
                        <div class="flex items-center justify-between border-b border-surface-border px-6 py-4">
                            <h2 class="text-lg font-bold text-ink">Kapsam ve Özellikler</h2>
                            <span class="rounded-full bg-atia-100 px-3 py-1 text-xs font-semibold text-atia-700">Çözüm Özeti</span>
                        </div>
                        <ul class="divide-y divide-surface-border/80">
                            @foreach($solution['features'] as $feature)
                                <li class="flex items-start gap-3 px-6 py-4 text-sm sm:text-base text-ink">
                                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-atia-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" />
                                    </svg>
                                    <span>{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if(!empty($solution['systems']))
        <section class="py-12 sm:py-16 bg-surface-canvas border-b border-surface-border">
            <div class="mx-auto max-w-7xl px-4 sm:px-6">
                <div class="max-w-2xl mb-8">
                    <p class="text-xs font-bold tracking-wide text-atia-600">Desteklenen ÖKC Markaları</p>
                    <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold tracking-tight text-ink">Paygo ve Hugin Entegrasyonları</h2>
                    <p class="mt-2 text-sm sm:text-base text-ink-secondary">
                        İşletmenizin mevcut veya yeni alacağı yazarkasa POS donanımını ATIA kasalarınızla tam uyumlu çalıştırın.
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    @foreach($solution['systems'] as $sys)
                        <div class="atia-panel p-6 sm:p-8 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-3">
                                    <h3 class="text-xl font-extrabold text-ink">{{ $sys['brand'] }}</h3>
                                    <span class="rounded-full bg-atia-100 px-3 py-1 text-xs font-semibold text-atia-700 shrink-0">{{ $sys['badge'] }}</span>
                                </div>
                                <p class="mt-3 text-sm sm:text-base text-ink-secondary leading-relaxed">
                                    {{ $sys['summary'] }}
                                </p>
                                <ul class="mt-5 space-y-2.5 border-t border-surface-border/80 pt-4">
                                    @foreach($sys['points'] as $pt)
                                        <li class="flex items-start gap-2.5 text-sm text-ink">
                                            <span class="mt-2 h-1.5 w-1.5 rounded-full bg-atia-600 shrink-0"></span>
                                            <span>{{ $pt }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mt-6 pt-4 border-t border-surface-border/80 flex items-center justify-between gap-4">
                                <span class="text-xs text-ink-secondary">Kurulum ve GMP3 bağlantısı dahil</span>
                                <a href="{{ route('demo') }}?urun={{ $solution['slug'] }}" class="text-sm font-bold text-atia-600 hover:text-atia-700 transition-colors">
                                    Bilgi ve Teklif Al
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-faq-section :faqs="$seo['faqs']" :title="$solution['name'] . ' Hakkında Sıkça Sorulanlar'" />

    <section class="py-14 sm:py-16 bg-surface-soft border-t border-surface-border">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <h2 class="text-xl font-bold text-ink">Diğer Çözümlerimiz</h2>
            <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($allSolutions as $other)
                    @if($other['slug'] !== $solution['slug'])
                        <a href="{{ route('solution.show', $other['slug']) }}" class="atia-card p-4">
                            <div class="text-base font-bold text-ink">{{ $other['name'] }}</div>
                            <div class="mt-1 text-xs text-ink-secondary">{{ $other['headline'] }}</div>
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    </section>
@endsection

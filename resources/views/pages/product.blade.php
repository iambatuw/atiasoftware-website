@extends('layouts.app')

@section('title', $product['name'] . ' Programı | ATİA Yazılım')
@section('meta_description', $product['summary'])

@section('content')
    @php $company = \App\Data\Catalog::COMPANY; @endphp

    {{-- Ürün Üst Alanı --}}
    <section class="bg-gradient-to-b from-atia-100/75 to-surface-canvas pt-10 pb-14 sm:pt-16 sm:pb-20 border-b border-surface-border">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <nav class="mb-6 flex items-center gap-2 text-xs font-medium text-ink-secondary" aria-label="Sayfa Yolu">
                <a href="{{ route('home') }}" class="hover:text-atia-600 transition-colors">Ana Sayfa</a>
                <span aria-hidden="true">/</span>
                <span class="text-ink font-semibold">{{ $product['name'] }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-6">
                    <h1 class="display-hero text-ink">{{ $product['name'] }}</h1>
                    <p class="mt-3 text-xl sm:text-2xl font-semibold text-atia-700 leading-snug">
                        {{ $product['headline'] }}
                    </p>
                    <p class="mt-4 text-base text-ink-secondary leading-relaxed">
                        {{ $product['summary'] }}
                    </p>
                    <p class="mt-3 text-sm text-ink-secondary">
                        <strong class="font-semibold text-ink">Kimler için uygun:</strong> {{ $product['audience'] }}
                    </p>

                    <div class="mt-8 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                        <a href="{{ route('demo') }}?urun={{ $product['slug'] }}" class="touch-target inline-flex items-center justify-center rounded-xl bg-atia-500 px-6 py-3.5 text-base font-semibold text-white shadow-sm hover:bg-atia-600 transition-colors">
                            {{ $product['name'] }} Demosu İste
                        </a>
                        <a href="{{ $company['phone_href'] }}" class="touch-target inline-flex items-center justify-center rounded-xl border border-surface-border bg-white px-6 py-3.5 text-base font-semibold text-ink hover:bg-atia-50 transition-colors tabular-nums">
                            {{ $company['phone_display'] }}
                        </a>
                    </div>
                </div>

                {{-- Önizleme Ekranı --}}
                <div class="lg:col-span-6">
                    <div class="rounded-2xl border border-surface-border bg-white shadow-xl shadow-atia-900/5 overflow-hidden">
                        <div class="flex items-center justify-between border-b border-surface-border bg-surface-soft px-4 py-3">
                            <div class="flex items-center gap-2">
                                <span class="h-2.5 w-2.5 rounded-full bg-atia-200"></span>
                                <span class="h-2.5 w-2.5 rounded-full bg-atia-300"></span>
                                <span class="h-2.5 w-2.5 rounded-full bg-atia-500"></span>
                                <span class="ml-2 text-xs font-semibold text-ink-secondary">{{ $product['preview']['window_title'] }}</span>
                            </div>
                        </div>
                        <div class="p-4 sm:p-6 space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                @foreach($product['preview']['kpis'] as $kpi)
                                    <div class="rounded-xl border border-surface-border bg-surface-soft/50 p-3.5">
                                        <div class="text-xs font-medium text-ink-secondary">{{ $kpi['label'] }}</div>
                                        <div class="mt-1 text-lg font-bold text-ink tabular-nums">{{ $kpi['value'] }}</div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="rounded-xl border border-surface-border bg-white divide-y divide-surface-border">
                                @foreach($product['preview']['rows'] as $row)
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 px-4 py-3">
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-2">
                                                <span class="rounded bg-atia-50 px-1.5 py-0.5 text-[11px] font-semibold text-atia-700 tabular-nums">{{ $row['code'] }}</span>
                                                <span class="truncate text-sm font-semibold text-ink">{{ $row['title'] }}</span>
                                            </div>
                                            <div class="mt-0.5 text-xs text-ink-secondary">{{ $row['meta'] }}</div>
                                        </div>
                                        <div class="text-sm font-bold text-atia-700 tabular-nums shrink-0">{{ $row['amount'] }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Öne Çıkan Yetenekler --}}
    <section class="py-14 sm:py-20 bg-surface-canvas">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="max-w-2xl reveal">
                <h2 class="display-section text-ink">Modül detayları</h2>
                <p class="mt-3 text-base text-ink-secondary">
                    {{ $product['name'] }} paketinde günlük işinizi hızlandıran temel başlıklar.
                </p>
            </div>

            <div class="mt-10 grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($product['modules'] as $mod)
                    <div class="atia-card p-6 sm:p-7 reveal">
                        <h3 class="text-xl font-bold text-ink">{{ $mod['title'] }}</h3>
                        <p class="mt-2.5 text-sm sm:text-base text-ink-secondary leading-relaxed">{{ $mod['description'] }}</p>
                        <ul class="mt-5 space-y-2 border-t border-surface-border pt-4">
                            @foreach($mod['items'] as $item)
                                <li class="flex items-start gap-2.5 text-sm text-ink">
                                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-atia-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" />
                                    </svg>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Diğer ATİA Yazılımları --}}
    <section class="bg-atia-50/60 border-t border-surface-border py-14 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <h2 class="text-xl sm:text-2xl font-bold text-ink">Diğer ATİA Yazılımları</h2>
            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($allProducts as $other)
                    @if($other['slug'] !== $product['slug'])
                        <a href="{{ route('product.show', $other['slug']) }}" class="atia-card p-5">
                            <div class="text-base font-bold text-ink">{{ $other['name'] }}</div>
                            <div class="mt-1 text-sm text-ink-secondary">{{ $other['headline'] }}</div>
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    </section>
@endsection

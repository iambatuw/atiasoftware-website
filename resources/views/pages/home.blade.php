@extends('layouts.app')

@section('title', 'ATİA Yazılım | Ön Muhasebe, Hızlı Satış ve E-Dönüşüm Çözümleri')

@section('content')
    @php
        $company = \App\Data\Catalog::COMPANY;
        $firstProductKey = array_key_first($products);
    @endphp

    {{-- Hero + Interactive Workspace Showcase --}}
    <section class="relative overflow-hidden bg-gradient-to-b from-atia-50/75 via-white to-white pt-10 pb-16 sm:pt-16 sm:pb-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="mx-auto max-w-3xl text-center">
                <h1 class="display-hero text-ink">
                    İşletmenizin tüm ticari akışı tek yazılımda.
                </h1>
                <p class="mt-5 text-base sm:text-lg text-ink-secondary leading-relaxed max-w-2xl mx-auto">
                    Ön muhasebe, barkodlu hızlı satış, restoran adisyon, üretim, teknik servis ve tekstil yönetimini GİB uyumlu e-dönüşüm altyapısıyla bir arada kullanın.
                </p>
                <div class="mt-8 flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-3">
                    <a href="{{ route('demo') }}" class="touch-target inline-flex items-center justify-center rounded-xl bg-atia-500 px-6 py-3.5 text-base font-semibold text-white shadow-sm hover:bg-atia-600 active:scale-[0.99] transition-all">
                        Ücretsiz Demo Talep Et
                    </a>
                    <a href="{{ $company['phone_href'] }}" class="touch-target inline-flex items-center justify-center gap-2 rounded-xl border border-surface-border bg-white px-6 py-3.5 text-base font-semibold text-ink hover:border-atia-300 hover:bg-atia-50 transition-colors tabular-nums">
                        <svg class="h-4 w-4 text-atia-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <span>{{ $company['phone_display'] }}</span>
                    </a>
                </div>
            </div>

            {{-- Interactive Product Switcher --}}
            <div class="mt-12 sm:mt-14" data-switcher>
                {{-- Module Selector Pills (scrollable cleanly on mobile) --}}
                <div class="flex items-center justify-start sm:justify-center gap-2 overflow-x-auto pb-2 -mx-4 px-4 sm:mx-0 sm:px-0 sm:flex-wrap" role="tablist" aria-label="Yazılım Modülleri">
                    @foreach($products as $key => $product)
                        @php $isFirst = $key === $firstProductKey; @endphp
                        <button type="button"
                            role="tab"
                            aria-selected="{{ $isFirst ? 'true' : 'false' }}"
                            data-switch-tab="{{ $key }}"
                            class="touch-target shrink-0 rounded-xl px-4 py-2.5 text-sm font-semibold transition-all cursor-pointer {{ $isFirst ? 'bg-atia-500 text-white shadow-sm' : 'bg-white text-ink border border-surface-border hover:border-atia-300' }}">
                            {{ $product['name'] }}
                        </button>
                    @endforeach
                </div>

                {{-- Active Product Interactive Preview Frame --}}
                <div class="mt-6 rounded-2xl border border-surface-border bg-white shadow-xl shadow-atia-900/5 overflow-hidden">
                    @foreach($products as $key => $product)
                        @php $isFirst = $key === $firstProductKey; @endphp
                        <div data-switch-panel="{{ $key }}" class="{{ $isFirst ? '' : 'hidden' }} grid grid-cols-1 lg:grid-cols-12">
                            {{-- Left Narrative --}}
                            <div class="lg:col-span-5 p-6 sm:p-8 lg:p-10 flex flex-col justify-between bg-surface-soft/60 border-b lg:border-b-0 lg:border-r border-surface-border">
                                <div>
                                    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-ink">{{ $product['name'] }}</h2>
                                    <p class="mt-2.5 text-base font-medium text-atia-700">{{ $product['headline'] }}</p>
                                    <p class="mt-3 text-sm text-ink-secondary leading-relaxed">{{ $product['summary'] }}</p>
                                    <ul class="mt-6 space-y-2.5">
                                        @foreach($product['highlights'] as $item)
                                            <li class="flex items-start gap-2.5 text-sm text-ink">
                                                <svg class="mt-0.5 h-4 w-4 shrink-0 text-atia-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" />
                                                </svg>
                                                <span>{{ $item }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                <div class="mt-8 flex flex-wrap items-center gap-3">
                                    <a href="{{ route('product.show', $product['slug']) }}" class="touch-target inline-flex items-center justify-center rounded-xl bg-atia-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-atia-600 transition-colors">
                                        {{ $product['name'] }} Sayfasını İncele
                                    </a>
                                    <a href="{{ route('demo') }}?urun={{ $product['slug'] }}" class="touch-target inline-flex items-center justify-center rounded-xl border border-surface-border bg-white px-4 py-2.5 text-sm font-semibold text-ink hover:bg-atia-50 transition-colors">
                                        Demo İste
                                    </a>
                                </div>
                            </div>

                            {{-- Right Live Software Window --}}
                            <div class="lg:col-span-7 p-5 sm:p-8 bg-white">
                                <div class="rounded-xl border border-surface-border bg-surface-soft/40 overflow-hidden">
                                    <div class="flex items-center justify-between border-b border-surface-border bg-white px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <span class="h-2.5 w-2.5 rounded-full bg-atia-200"></span>
                                            <span class="h-2.5 w-2.5 rounded-full bg-atia-300"></span>
                                            <span class="h-2.5 w-2.5 rounded-full bg-atia-500"></span>
                                            <span class="ml-2 text-xs font-semibold text-ink-secondary">{{ $product['preview']['window_title'] }}</span>
                                        </div>
                                        <span class="text-[11px] font-medium text-ink-secondary">Örnek Görünüm</span>
                                    </div>

                                    <div class="p-4 sm:p-5 space-y-4">
                                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                            @foreach($product['preview']['kpis'] as $kpi)
                                                <div class="rounded-xl border border-surface-border bg-white p-3.5">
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
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- E-Dönüşüm Ekosistemi --}}
    <section class="bg-atia-50/70 border-y border-surface-border py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                <div class="lg:col-span-5 reveal">
                    <h2 class="display-section text-ink">
                        GİB uyumlu eksiksiz e-dönüşüm altyapısı.
                    </h2>
                    <p class="mt-4 text-base text-ink-secondary leading-relaxed">
                        E-Fatura, E-Arşiv, E-İrsaliye ve E-Defter işlemleriniz için ayrı portallarla vakit kaybetmeyin. Kestiğiniz her belge doğrudan muhasebe ve stok kayıtlarınıza işlenir.
                    </p>
                    <div class="mt-7 flex flex-wrap gap-3">
                        <a href="{{ route('edonusum.index') }}" class="touch-target inline-flex items-center justify-center rounded-xl bg-atia-500 px-5 py-3 text-sm font-semibold text-white hover:bg-atia-600 transition-colors">
                            Tüm E-Dönüşüm Hizmetleri
                        </a>
                        <a href="{{ route('edonusum.show', 'e-fatura') }}" class="touch-target inline-flex items-center justify-center rounded-xl border border-surface-border bg-white px-5 py-3 text-sm font-semibold text-ink hover:border-atia-300 transition-colors">
                            E-Fatura Detayları
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-7 grid grid-cols-2 sm:grid-cols-3 gap-3 reveal reveal-delay-1">
                    @foreach($eTransformation as $e)
                        <a href="{{ route('edonusum.show', $e['slug']) }}" class="atia-card p-4 flex flex-col justify-between">
                            <span class="text-sm font-bold text-ink">{{ $e['name'] }}</span>
                            <span class="mt-2 text-xs text-atia-700 font-medium">İncele</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Tamamlayıcı Çözümler (Asymmetric Editorial List) --}}
    <section class="bg-white py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="max-w-2xl reveal">
                <h2 class="display-section text-ink">Yazılımla bütünleşik donanım ve güvenlik.</h2>
                <p class="mt-3 text-base text-ink-secondary">
                    Sadece yazılım değil; sahada sorunsuz çalışan POS terminalleri, barkod sistemleri, bulut yedekleme ve ağ güvenliğiyle tek muhatap sunuyoruz.
                </p>
            </div>

            <div class="mt-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($solutions as $index => $sol)
                    <a href="{{ route('solution.show', $sol['slug']) }}" class="atia-card p-6 flex flex-col justify-between reveal {{ $loop->index % 3 === 1 ? 'reveal-delay-1' : ($loop->index % 3 === 2 ? 'reveal-delay-2' : '') }}">
                        <div>
                            <h3 class="text-lg font-bold text-ink">{{ $sol['name'] }}</h3>
                            <p class="mt-2 text-sm text-ink-secondary leading-relaxed">{{ $sol['summary'] }}</p>
                        </div>
                        <div class="mt-5 pt-4 border-t border-surface-border text-sm font-semibold text-atia-700">
                            Çözümü İncele
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Direct CTA Band --}}
    <section class="bg-atia-900 text-white py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8 reveal">
                <div class="max-w-2xl">
                    <h2 class="text-2xl sm:text-4xl font-bold tracking-tight">
                        İşletmeniz için doğru kurulumu birlikte planlayalım.
                    </h2>
                    <p class="mt-3 text-base text-atia-100 leading-relaxed">
                        Hangi modülün iş akışınıza uygun olduğunu görmek için canlı demo talep edin veya doğrudan bizi arayın.
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0">
                    <a href="{{ route('demo') }}" class="touch-target inline-flex items-center justify-center rounded-xl bg-white px-6 py-3.5 text-base font-bold text-atia-900 hover:bg-atia-50 transition-colors">
                        Demo Talep Formu
                    </a>
                    <a href="{{ $company['phone_href'] }}" class="touch-target inline-flex items-center justify-center rounded-xl border border-atia-400/50 bg-atia-800 px-6 py-3.5 text-base font-semibold text-white hover:bg-atia-700 transition-colors tabular-nums">
                        {{ $company['phone_display'] }}
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

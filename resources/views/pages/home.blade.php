@extends('layouts.app')

@section('title', 'ATİA Yazılım | Ön Muhasebe, Hızlı Satış ve E-Dönüşüm Çözümleri')

@section('content')
    @php
        $company = \App\Data\Catalog::COMPANY;
        $firstProductKey = array_key_first($products);
    @endphp

    {{-- 1. Bölüm: Asimetrik Açık Mavi-Buz İlk Ekran ve Canlı Çalışma Alanı --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-atia-100/80 via-surface-canvas to-atia-50 pt-10 pb-16 sm:pt-14 sm:pb-22 border-b border-surface-border">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-8 items-center">
                {{-- Sol Anlatım --}}
                <div class="lg:col-span-5">
                    <h1 class="display-hero text-ink">
                        Ticari yazılımın en sade hali.
                    </h1>
                    <p class="mt-4 text-base sm:text-lg text-ink-secondary leading-relaxed">
                        Ön muhasebe, barkodlu hızlı satış, restoran adisyon, üretim, teknik servis ve tekstil yönetimini GİB uyumlu e-dönüşüm altyapısıyla tek merkezden yönetin.
                    </p>

                    <div class="mt-7 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                        <a href="{{ route('demo') }}" class="touch-target inline-flex items-center justify-center rounded-xl bg-atia-600 px-6 py-3.5 text-base font-semibold text-white shadow-sm hover:bg-atia-700 active:scale-[0.99] transition-all">
                            Ücretsiz Demo Talep Et
                        </a>
                        <a href="{{ $company['phone_href'] }}" class="touch-target inline-flex items-center justify-center gap-2 rounded-xl border border-surface-border bg-surface-card px-5 py-3.5 text-base font-semibold text-ink hover:border-atia-300 hover:bg-atia-50 transition-colors tabular-nums">
                            <svg class="h-4 w-4 text-atia-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <span>{{ $company['phone_display'] }}</span>
                        </a>
                    </div>

                    <div class="mt-8 pt-6 border-t border-surface-border/80 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs font-semibold text-ink-secondary">
                        <a href="{{ route('product.show', 'on-muhasebe') }}" class="hover:text-atia-700 transition-colors">Ön Muhasebe</a>
                        <a href="{{ route('product.show', 'hizli-satis') }}" class="hover:text-atia-700 transition-colors">Hızlı Satış</a>
                        <a href="{{ route('product.show', 'adisyon-takip') }}" class="hover:text-atia-700 transition-colors">Adisyon Takip</a>
                        <a href="{{ route('edonusum.index') }}" class="hover:text-atia-700 transition-colors">E-Dönüşüm</a>
                    </div>
                </div>

                {{-- Sağ: Uygulama İçi Kenar Çubuklu Canlı Çalışma Alanı --}}
                <div class="lg:col-span-7" data-switcher>
                    <div class="rounded-2xl border border-surface-border bg-surface-card shadow-2xl shadow-atia-900/10 overflow-hidden">
                        {{-- Pencere Üst Barı --}}
                        <div class="flex items-center justify-between border-b border-surface-border bg-atia-50/90 px-4 py-3">
                            <div class="flex items-center gap-2">
                                <img src="{{ asset('images/atia-icon.png') }}" alt="" class="h-4 w-4">
                                <span class="text-xs font-bold text-ink">ATİA Ticari Yazılım Paketi</span>
                            </div>
                            <span class="text-[11px] font-semibold text-atia-700">Canlı Modül Önizlemesi</span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-12 min-h-[380px]">
                            {{-- Uygulama İçi Sol Menü --}}
                            <div class="md:col-span-4 border-b md:border-b-0 md:border-r border-surface-border bg-surface-soft/70 p-3 flex md:flex-col gap-1 overflow-x-auto" role="tablist" aria-label="Yazılım Modülleri">
                                @foreach($products as $key => $product)
                                    @php $isFirst = $key === $firstProductKey; @endphp
                                    <button type="button"
                                        role="tab"
                                        aria-selected="{{ $isFirst ? 'true' : 'false' }}"
                                        data-switch-tab="{{ $key }}"
                                        class="touch-target shrink-0 text-left rounded-xl px-3.5 py-2.5 text-sm font-semibold transition-all cursor-pointer {{ $isFirst ? 'bg-atia-500 text-white shadow-xs' : 'text-ink-secondary hover:bg-atia-100/70 hover:text-ink' }}">
                                        {{ $product['name'] }}
                                    </button>
                                @endforeach
                            </div>

                            {{-- Sağ Çalışma Ekranı --}}
                            <div class="md:col-span-8 p-4 sm:p-5 bg-surface-card">
                                @foreach($products as $key => $product)
                                    @php $isFirst = $key === $firstProductKey; @endphp
                                    <div data-switch-panel="{{ $key }}" class="{{ $isFirst ? '' : 'hidden' }} space-y-4">
                                        <div class="flex items-start justify-between gap-3">
                                            <div>
                                                <h2 class="text-lg font-bold text-ink">{{ $product['name'] }}</h2>
                                                <p class="text-xs text-ink-secondary mt-0.5">{{ $product['headline'] }}</p>
                                            </div>
                                            <a href="{{ route('product.show', $product['slug']) }}" class="shrink-0 rounded-lg bg-atia-50 px-3 py-1.5 text-xs font-bold text-atia-700 hover:bg-atia-100 transition-colors">
                                                Detay
                                            </a>
                                        </div>

                                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                                            @foreach($product['preview']['kpis'] as $kpi)
                                                <div class="rounded-xl border border-surface-border bg-surface-soft/50 p-3">
                                                    <div class="text-[11px] font-medium text-ink-secondary">{{ $kpi['label'] }}</div>
                                                    <div class="mt-0.5 text-base font-bold text-ink tabular-nums">{{ $kpi['value'] }}</div>
                                                </div>
                                            @endforeach
                                        </div>

                                        <div class="rounded-xl border border-surface-border bg-surface-canvas/70 divide-y divide-surface-border">
                                            @foreach($product['preview']['rows'] as $row)
                                                <div class="flex items-center justify-between gap-3 px-3.5 py-2.5">
                                                    <div class="min-w-0">
                                                        <div class="flex items-center gap-2">
                                                            <span class="rounded bg-atia-100 px-1.5 py-0.5 text-[10px] font-bold text-atia-800 tabular-nums">{{ $row['code'] }}</span>
                                                            <span class="truncate text-xs sm:text-sm font-semibold text-ink">{{ $row['title'] }}</span>
                                                        </div>
                                                        <div class="mt-0.5 text-[11px] text-ink-secondary">{{ $row['meta'] }}</div>
                                                    </div>
                                                    <div class="text-xs sm:text-sm font-bold text-atia-700 tabular-nums shrink-0">{{ $row['amount'] }}</div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Bölüm: Koyu Lacivert Saha & Kasa Sahnesi (Hızlı Satış ve Adisyon) --}}
    <section class="bg-atia-900 text-white py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="max-w-2xl reveal">
                <h2 class="display-section text-white">Kasa önünde ve salonda sıfır bekleme.</h2>
                <p class="mt-3 text-base sm:text-lg text-atia-200 leading-relaxed">
                    Perakende mağazalar için barkodlu hızlı satış, kafe ve restoranlar için masa-mutfak adisyon akışı doğrudan sahadaki donanımla konuşur.
                </p>
            </div>

            <div class="mt-10 grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- Hızlı Satış Bloğu --}}
                <div class="rounded-2xl border border-atia-700/70 bg-atia-800/45 p-6 sm:p-8 flex flex-col justify-between reveal">
                    <div>
                        <h3 class="text-2xl font-bold text-white">Hızlı Satış</h3>
                        <p class="mt-2 text-sm sm:text-base text-atia-100 leading-relaxed">
                            Dokunmatik ekran, barkodlu terazi ve yeni nesil yazarkasa POS cihazlarıyla saniyeler içinde fiş kesin. İnternet kesilse bile satış durmaz.
                        </p>
                        <ul class="mt-5 space-y-2 text-sm text-atia-100">
                            <li>• CAS, Digi ve Bizerba terazi protokolleriyle tam uyum</li>
                            <li>• Parçalı tahsilat (nakit + kart), veresiye ve sepet bekletme</li>
                            <li>• Vardiya sonu kasa sayımı ve kasiyer yetki kontrolü</li>
                        </ul>
                    </div>
                    <div class="mt-7 pt-5 border-t border-atia-700/60 flex items-center justify-between">
                        <a href="{{ route('product.show', 'hizli-satis') }}" class="touch-target inline-flex items-center font-semibold text-atia-300 hover:text-white transition-colors">
                            Hızlı Satış Sayfasına Git
                        </a>
                        <a href="{{ route('demo') }}?urun=hizli-satis" class="touch-target inline-flex items-center rounded-xl bg-atia-500 px-4 py-2 text-sm font-semibold text-white hover:bg-atia-400 transition-colors">
                            Demo İste
                        </a>
                    </div>
                </div>

                {{-- Adisyon Takip Bloğu --}}
                <div class="rounded-2xl border border-atia-700/70 bg-atia-800/45 p-6 sm:p-8 flex flex-col justify-between reveal reveal-delay-1">
                    <div>
                        <h3 class="text-2xl font-bold text-white">Adisyon Takip</h3>
                        <p class="mt-2 text-sm sm:text-base text-atia-100 leading-relaxed">
                            Kat ve bahçe krokisi, garson el terminali, mutfak/bar yazıcı yönlendirmesi ve Caller ID paket servis takibi bir arada.
                        </p>
                        <ul class="mt-5 space-y-2 text-sm text-atia-100">
                            <li>• Tek dokunuşla masa taşıma, birleştirme ve hesap bölme</li>
                            <li>• Telefon çaldığında kayıtlı müşteri adresini ekrana getirme</li>
                            <li>• Porsiyon reçetesiyle otomatik hammadde maliyet düşümü</li>
                        </ul>
                    </div>
                    <div class="mt-7 pt-5 border-t border-atia-700/60 flex items-center justify-between">
                        <a href="{{ route('product.show', 'adisyon-takip') }}" class="touch-target inline-flex items-center font-semibold text-atia-300 hover:text-white transition-colors">
                            Adisyon Takip Sayfasına Git
                        </a>
                        <a href="{{ route('demo') }}?urun=adisyon-takip" class="touch-target inline-flex items-center rounded-xl bg-atia-500 px-4 py-2 text-sm font-semibold text-white hover:bg-atia-400 transition-colors">
                            Demo İste
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Bölüm: Asimetrik Sektörel Yazılımlar (Ön Muhasebe, Üretim, Teknik Servis, Tekstil) --}}
    <section class="bg-surface-soft py-16 sm:py-24 border-b border-surface-border">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 space-y-6">
            {{-- Öne Çıkan Geniş Blok: Ön Muhasebe --}}
            <div class="atia-card p-6 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center reveal">
                <div class="lg:col-span-7">
                    <h2 class="display-section text-ink">Ön Muhasebe</h2>
                    <p class="mt-3 text-base sm:text-lg text-ink-secondary leading-relaxed">
                        Cari hesap, çoklu depo stok takibi, kasa-banka, çek-senet ve GİB uyumlu E-Fatura süreçlerini tek programda birleştirin. Karmaşık menüler olmadan günlük finansal durumunuzu net görün.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('product.show', 'on-muhasebe') }}" class="touch-target inline-flex items-center justify-center rounded-xl bg-atia-600 px-5 py-3 text-sm font-semibold text-white hover:bg-atia-700 transition-colors">
                            Ön Muhasebe Detayları
                        </a>
                        <a href="{{ route('demo') }}?urun=on-muhasebe" class="touch-target inline-flex items-center justify-center rounded-xl border border-surface-border bg-surface-soft px-5 py-3 text-sm font-semibold text-ink hover:bg-atia-100/60 transition-colors">
                            Ücretsiz Demo
                        </a>
                    </div>
                </div>
                <div class="lg:col-span-5 grid grid-cols-2 gap-3">
                    <div class="rounded-xl border border-surface-border bg-surface-soft/70 p-4">
                        <div class="text-sm font-bold text-ink">Cari & Risk</div>
                        <div class="mt-1 text-xs text-ink-secondary">Vade uyarısı, plasiyer ciro ve tek tıkla ekstre paylaşımı.</div>
                    </div>
                    <div class="rounded-xl border border-surface-border bg-surface-soft/70 p-4">
                        <div class="text-sm font-bold text-ink">Stok & Depo</div>
                        <div class="mt-1 text-xs text-ink-secondary">Çoklu depo transferi, kritik stok bildirimi ve barkod sayımı.</div>
                    </div>
                    <div class="rounded-xl border border-surface-border bg-surface-soft/70 p-4">
                        <div class="text-sm font-bold text-ink">Kasa & Banka</div>
                        <div class="mt-1 text-xs text-ink-secondary">Döviz kasaları, POS komisyonları ve çek/senet portföyü.</div>
                    </div>
                    <div class="rounded-xl border border-surface-border bg-surface-soft/70 p-4">
                        <div class="text-sm font-bold text-ink">E-Fatura</div>
                        <div class="mt-1 text-xs text-ink-secondary">Gelen faturadan otomatik alış faturası ve stok girişi.</div>
                    </div>
                </div>
            </div>

            {{-- Üçlü Sektörel Modül Satırı --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach(['uretim', 'teknik-servis', 'tekstil-yonetimi'] as $idx => $slug)
                    @php $item = $products[$slug]; @endphp
                    <a href="{{ route('product.show', $item['slug']) }}" class="atia-card p-6 flex flex-col justify-between reveal {{ $idx === 1 ? 'reveal-delay-1' : ($idx === 2 ? 'reveal-delay-2' : '') }}">
                        <div>
                            <h3 class="text-xl font-bold text-ink">{{ $item['name'] }}</h3>
                            <p class="mt-2 text-sm font-semibold text-atia-700">{{ $item['headline'] }}</p>
                            <p class="mt-2 text-sm text-ink-secondary leading-relaxed">{{ $item['summary'] }}</p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-surface-border text-sm font-bold text-atia-700">
                            Modülü İncele
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. Bölüm: Doygun ATİA Mavisi E-Dönüşüm Alanı --}}
    <section class="bg-gradient-to-br from-atia-700 via-atia-600 to-atia-500 text-white py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                <div class="lg:col-span-5 reveal">
                    <h2 class="display-section text-white">GİB uyumlu eksiksiz e-dönüşüm altyapısı.</h2>
                    <p class="mt-4 text-base text-atia-100 leading-relaxed">
                        E-Fatura, E-Arşiv, E-İrsaliye ve E-Defter işlemleriniz için ayrı portallarla vakit kaybetmeyin. Kestiğiniz her belge doğrudan muhasebe ve stok kayıtlarınıza işlenir.
                    </p>
                    <div class="mt-7 flex flex-wrap gap-3">
                        <a href="{{ route('edonusum.index') }}" class="touch-target inline-flex items-center justify-center rounded-xl bg-white px-5 py-3 text-sm font-bold text-atia-800 hover:bg-atia-50 transition-colors">
                            Tüm E-Dönüşüm Hizmetleri
                        </a>
                        <a href="{{ route('edonusum.show', 'e-fatura') }}" class="touch-target inline-flex items-center justify-center rounded-xl border border-white/35 bg-atia-800/40 px-5 py-3 text-sm font-semibold text-white hover:bg-atia-800/70 transition-colors">
                            E-Fatura Detayları
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-7 grid grid-cols-2 sm:grid-cols-3 gap-3 reveal reveal-delay-1">
                    @foreach($eTransformation as $e)
                        <a href="{{ route('edonusum.show', $e['slug']) }}" class="rounded-xl border border-white/20 bg-atia-900/25 p-4 hover:bg-atia-900/45 transition-colors flex flex-col justify-between">
                            <span class="text-sm font-bold text-white">{{ $e['name'] }}</span>
                            <span class="mt-2 text-xs text-atia-200 font-medium">İncele</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 5. Bölüm: Donanım, E-Ticaret, Bulut Yedekleme ve Güvenlik --}}
    <section class="bg-surface-canvas py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="max-w-2xl reveal">
                <h2 class="display-section text-ink">Yazılımla bütünleşik donanım ve güvenlik.</h2>
                <p class="mt-3 text-base text-ink-secondary">
                    Sahada sorunsuz çalışan POS terminalleri, barkod sistemleri, bulut yedekleme ve ağ güvenliğiyle tek muhatap sunuyoruz.
                </p>
            </div>

            <div class="mt-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($solutions as $sol)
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
@endsection

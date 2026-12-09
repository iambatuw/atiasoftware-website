@extends('layouts.app')

@section('title', 'ATİA Yazılım | Ticari Yazılım ve E-Dönüşüm Sistemleri')

@section('content')
    @php
        $company = \App\Data\Catalog::COMPANY;
        $firstProductKey = array_key_first($products);
        $workflowSteps = [
            'satis' => [
                'label' => 'Satış ve Sipariş',
                'title' => 'Kasadan, masadan veya ofisten tek hamlede kayıt.',
                'desc' => 'Barkodlu hızlı satışta, restoran adisyonunda ya da toptan satış ekranında açılan her işlem anında sisteme işlenir.',
                'metric_label' => 'İşlem Süresi',
                'metric_value' => '1,4 sn',
                'detail_title' => 'Fiş #0418 • Perakende Kasa 01',
                'detail_sub' => 'Ödeme: Parçalı (Nakit + Banka Kartı) • ÖKC Onaylı',
            ],
            'stok' => [
                'label' => 'Otomatik Stok',
                'title' => 'Depo, raf ve reçete miktarları eşzamanlı güncellenir.',
                'desc' => 'Satılan ürün veya üretilen mamul için tanımlı hammadde ve stok kartları merkez ve şube depolarından otomatik düşülür.',
                'metric_label' => 'Depo Senkronizasyonu',
                'metric_value' => 'Anlık',
                'detail_title' => 'Merkez Depo + 2 Şube',
                'detail_sub' => 'Kritik stok uyarısı aktif • Barkod ve lot takibi açık',
            ],
            'efatura' => [
                'label' => 'GİB E-Fatura',
                'title' => 'Ayrı portala geçmeden doğrudan GİB iletimi.',
                'desc' => 'Onaylanan satış veya irsaliye kaydı tek tıkla E-Fatura ya da E-Arşiv belgesine dönüşür, müşterinize e-posta ile ulaşır.',
                'metric_label' => 'Arşiv Saklama',
                'metric_value' => '10 Yıl',
                'detail_title' => 'GİB Entegrasyonu • E-Fatura & E-Arşiv',
                'detail_sub' => 'Gelen faturalardan otomatik alış faturası oluşturma',
            ],
            'mutabakat' => [
                'label' => 'Kasa ve Banka',
                'title' => 'Gün sonu kasa, banka ve cari bakiye tek ekranda.',
                'desc' => 'Tahsilatlar, vadeli alacaklar, çek/senet portföyü ve plasiyer raporları gün sonunda hatasız kapanır.',
                'metric_label' => 'Gün Sonu Kapanış',
                'metric_value' => 'Tek Rapor',
                'detail_title' => 'TL, USD ve EUR Kasa Özeti',
                'detail_sub' => 'Cari ekstre ve vade hatırlatma paylaşımı hazır',
            ],
        ];
    @endphp

    {{-- 1. Bölüm: Açık Mavi İlk Sahne ve Etkileşimli Çalışma Alanı --}}
    <section class="relative overflow-hidden bg-gradient-to-b from-atia-200/75 via-surface-canvas to-surface-canvas pt-10 pb-16 sm:pt-16 sm:pb-24 border-b border-surface-border">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-10 items-center">
                <div class="lg:col-span-5">
                    <h1 class="display-hero text-ink">
                        İşinizi büyütürken sistemi sadeleştirin.
                    </h1>
                    <p class="mt-4 text-base sm:text-lg text-ink-secondary leading-relaxed">
                        Ön muhasebe, hızlı satış, adisyon, üretim, teknik servis ve tekstil yazılımlarını GİB uyumlu e-dönüşümle tek çatı altında kullanın.
                    </p>

                    <div class="mt-7 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                        <a href="{{ route('demo') }}" class="touch-target inline-flex items-center justify-center rounded-xl bg-atia-600 px-6 py-3.5 text-base font-semibold text-white shadow-sm hover:bg-atia-700 active:scale-[0.99] transition-all">
                            Ücretsiz Demo Talep Et
                        </a>
                        <a href="{{ $company['phone_href'] }}" class="touch-target inline-flex items-center justify-center gap-2 rounded-xl border border-surface-border bg-surface-card px-5 py-3.5 text-base font-semibold text-ink hover:border-atia-400 hover:bg-atia-50 transition-colors tabular-nums">
                            <svg class="h-4 w-4 text-atia-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <span>{{ $company['phone_display'] }}</span>
                        </a>
                    </div>
                </div>

                {{-- Etkileşimli Yazılım Sahnesi --}}
                <div class="lg:col-span-7 float-gentle" data-switcher>
                    <div class="rounded-2xl border border-surface-border bg-surface-card shadow-2xl shadow-atia-900/12 overflow-hidden">
                        <div class="flex items-center justify-between border-b border-surface-border bg-atia-100/80 px-4 py-3">
                            <div class="flex items-center gap-2">
                                <img src="{{ asset('images/atia-icon.png') }}" alt="" class="h-4 w-4">
                                <span class="text-xs font-bold text-ink">ATİA Çalışma Alanı</span>
                            </div>
                            <span class="text-xs font-semibold text-atia-700">Modül Seçin</span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-12 min-h-[370px]">
                            <div class="md:col-span-4 border-b md:border-b-0 md:border-r border-surface-border bg-atia-100/45 p-3 flex md:flex-col gap-1 overflow-x-auto" role="tablist" aria-label="Yazılım Modülleri">
                                @foreach($products as $key => $product)
                                    @php $isFirst = $key === $firstProductKey; @endphp
                                    <button type="button"
                                        role="tab"
                                        aria-selected="{{ $isFirst ? 'true' : 'false' }}"
                                        data-switch-tab="{{ $key }}"
                                        class="touch-target shrink-0 text-left rounded-xl px-3.5 py-2.5 text-sm font-semibold transition-all cursor-pointer {{ $isFirst ? 'bg-atia-600 text-white shadow-xs' : 'text-ink-secondary hover:bg-atia-200/60 hover:text-ink' }}">
                                        {{ $product['name'] }}
                                    </button>
                                @endforeach
                            </div>

                            <div class="md:col-span-8 p-4 sm:p-6 bg-surface-card">
                                @foreach($products as $key => $product)
                                    @php $isFirst = $key === $firstProductKey; @endphp
                                    <div data-switch-panel="{{ $key }}" class="{{ $isFirst ? '' : 'hidden' }} space-y-5">
                                        <div class="flex items-start justify-between gap-3">
                                            <div>
                                                <h2 class="text-lg font-bold text-ink">{{ $product['name'] }}</h2>
                                                <p class="text-xs text-ink-secondary mt-0.5">{{ $product['headline'] }}</p>
                                            </div>
                                            <a href="{{ route('product.show', $product['slug']) }}" class="shrink-0 rounded-lg bg-atia-100 px-3 py-1.5 text-xs font-bold text-atia-800 hover:bg-atia-200 transition-colors">
                                                Sayfaya Git
                                            </a>
                                        </div>

                                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 border-y border-surface-border py-3.5">
                                            @foreach($product['preview']['kpis'] as $kpi)
                                                <div>
                                                    <div class="text-xs font-medium text-ink-secondary">{{ $kpi['label'] }}</div>
                                                    <div class="mt-0.5 text-base font-bold text-ink tabular-nums">{{ $kpi['value'] }}</div>
                                                </div>
                                            @endforeach
                                        </div>

                                        <div class="divide-y divide-surface-border">
                                            @foreach($product['preview']['rows'] as $row)
                                                <div class="flex items-center justify-between gap-3 py-2.5 first:pt-0 last:pb-0">
                                                    <div class="min-w-0">
                                                        <div class="flex items-center gap-2">
                                                            <span class="rounded bg-atia-100 px-2 py-0.5 text-xs font-bold text-atia-800 tabular-nums">{{ $row['code'] }}</span>
                                                            <span class="truncate text-xs sm:text-sm font-semibold text-ink">{{ $row['title'] }}</span>
                                                        </div>
                                                        <div class="mt-0.5 text-xs text-ink-secondary">{{ $row['meta'] }}</div>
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

    {{-- 2. Bölüm: Yatay Kaydırılabilir Ürün Vitrini (Kart Gridi Yerine Akışkan Şerit) --}}
    <section class="bg-surface-soft py-16 sm:py-24 border-b border-surface-border">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 reveal">
                <div class="max-w-xl">
                    <h2 class="display-section text-ink">Her sektöre özel, aynı hızda.</h2>
                    <p class="mt-3 text-base text-ink-secondary">
                        İşletmenizin çalışma biçimine göre şekillenen 6 ana yazılım modülünü kaydırarak inceleyin.
                    </p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" id="rail-prev" aria-label="Önceki ürün" class="touch-target inline-flex items-center justify-center rounded-full border border-surface-border bg-surface-card px-4 py-2 text-sm font-bold text-ink hover:bg-atia-100 transition-colors cursor-pointer">
                        ←
                    </button>
                    <button type="button" id="rail-next" aria-label="Sonraki ürün" class="touch-target inline-flex items-center justify-center rounded-full border border-surface-border bg-surface-card px-4 py-2 text-sm font-bold text-ink hover:bg-atia-100 transition-colors cursor-pointer">
                        →
                    </button>
                </div>
            </div>

            <div id="product-rail" class="mt-10 flex gap-5 overflow-x-auto snap-x snap-mandatory rail-scroll pb-2">
                @foreach($products as $product)
                    <a href="{{ route('product.show', $product['slug']) }}" class="snap-start shrink-0 w-[85vw] sm:w-[390px] rounded-2xl border border-surface-border bg-surface-card p-6 sm:p-7 flex flex-col justify-between hover:border-atia-400 transition-all hover:-translate-y-1">
                        <div>
                            <h3 class="text-xl font-bold text-ink">{{ $product['name'] }}</h3>
                            <p class="mt-2 text-sm font-semibold text-atia-700">{{ $product['headline'] }}</p>
                            <p class="mt-3 text-sm text-ink-secondary leading-relaxed">{{ $product['summary'] }}</p>
                            <ul class="mt-5 space-y-2 border-t border-surface-border pt-4 text-xs text-ink-secondary">
                                @foreach(array_slice($product['highlights'], 0, 2) as $hl)
                                    <li>• {{ $hl }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="mt-6 text-sm font-bold text-atia-700">
                            {{ $product['name'] }} İncele →
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. Bölüm: Etkileşimli Adım Adım İş Akışı Sahnesi --}}
    <section class="bg-gradient-to-b from-atia-100 to-surface-canvas py-16 sm:py-24 border-b border-surface-border" data-switcher>
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="max-w-2xl reveal">
                <h2 class="display-section text-ink">Satıştan faturaya tek akış.</h2>
                <p class="mt-3 text-base text-ink-secondary">
                    Her adım bir sonrakini otomatik besler; aynı veriyi iki kez girmezsiniz.
                </p>
            </div>

            <div class="mt-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-5 flex flex-col gap-2" role="tablist" aria-label="İş Akışı Adımları">
                    @foreach($workflowSteps as $sKey => $step)
                        @php $isFirstStep = $sKey === 'satis'; @endphp
                        <button type="button"
                            role="tab"
                            aria-selected="{{ $isFirstStep ? 'true' : 'false' }}"
                            data-switch-tab="{{ $sKey }}"
                            class="touch-target text-left rounded-xl px-5 py-4 text-base font-bold transition-all cursor-pointer {{ $isFirstStep ? 'bg-atia-600 text-white shadow-xs' : 'text-ink-secondary hover:bg-atia-200/60 hover:text-ink' }}">
                            {{ $step['label'] }}
                        </button>
                    @endforeach
                </div>

                <div class="lg:col-span-7 rounded-2xl border border-surface-border bg-surface-card p-6 sm:p-9 shadow-lg shadow-atia-900/5">
                    @foreach($workflowSteps as $sKey => $step)
                        @php $isFirstStep = $sKey === 'satis'; @endphp
                        <div data-switch-panel="{{ $sKey }}" class="{{ $isFirstStep ? '' : 'hidden' }} space-y-6">
                            <div>
                                <h3 class="text-2xl font-bold text-ink">{{ $step['title'] }}</h3>
                                <p class="mt-3 text-base text-ink-secondary leading-relaxed">{{ $step['desc'] }}</p>
                            </div>

                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-t border-surface-border pt-6">
                                <div>
                                    <div class="text-sm font-bold text-ink">{{ $step['detail_title'] }}</div>
                                    <div class="mt-0.5 text-xs text-ink-secondary">{{ $step['detail_sub'] }}</div>
                                </div>
                                <div class="sm:text-right shrink-0">
                                    <div class="text-xs font-medium text-ink-secondary">{{ $step['metric_label'] }}</div>
                                    <div class="text-xl font-extrabold text-atia-700 tabular-nums">{{ $step['metric_value'] }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Bölüm: Sade E-Dönüşüm ve Donanım Özeti (Çizgisel Düzen) --}}
    <section class="bg-atia-700 text-white py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                <div class="lg:col-span-6 reveal">
                    <h2 class="display-section text-white">GİB uyumlu e-dönüşüm ve saha donanımları.</h2>
                    <p class="mt-4 text-base text-atia-50 leading-relaxed">
                        E-Fatura, E-Arşiv, E-İrsaliye ve E-Defter süreçlerinin yanında dokunmatik POS, barkodlu terazi, bulut yedekleme ve Mikrotik ağ güvenliğini tek noktadan temin edin.
                    </p>
                    <div class="mt-8 flex flex-col sm:flex-row gap-3">
                        <a href="{{ route('demo') }}" class="touch-target inline-flex items-center justify-center rounded-xl bg-white px-6 py-3.5 text-sm font-bold text-atia-900 hover:bg-atia-50 transition-colors">
                            Canlı Demo İsteyin
                        </a>
                        <a href="{{ $company['phone_href'] }}" class="touch-target inline-flex items-center justify-center rounded-xl border border-white/40 bg-atia-800/50 px-6 py-3.5 text-sm font-semibold text-white hover:bg-atia-800 transition-colors tabular-nums">
                            {{ $company['phone_display'] }}
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-6 divide-y divide-white/20 border-y border-white/20 reveal reveal-delay-1">
                    <a href="{{ route('edonusum.index') }}" class="flex items-center justify-between py-4 hover:pl-2 transition-all">
                        <div>
                            <div class="text-base font-bold text-white">E-Fatura, E-Arşiv ve E-İrsaliye</div>
                            <div class="text-xs text-atia-100">GİB uyumlu tüm elektronik belge hizmetleri</div>
                        </div>
                        <span class="text-sm font-semibold text-white">İncele →</span>
                    </a>
                    <a href="{{ route('solution.show', 'donanim-satisi') }}" class="flex items-center justify-between py-4 hover:pl-2 transition-all">
                        <div>
                            <div class="text-base font-bold text-white">POS, Terazi ve Barkod Donanımları</div>
                            <div class="text-xs text-atia-100">Yazılımla tam uyumlu kurulum dahil tedarik</div>
                        </div>
                        <span class="text-sm font-semibold text-white">İncele →</span>
                    </a>
                    <a href="{{ route('solution.show', 'e-ticaret') }}" class="flex items-center justify-between py-4 hover:pl-2 transition-all">
                        <div>
                            <div class="text-base font-bold text-white">Platin Market E-Ticaret Entegrasyonu</div>
                            <div class="text-xs text-atia-100">Mağaza stoğuyla eşzamanlı online satış</div>
                        </div>
                        <span class="text-sm font-semibold text-white">İncele →</span>
                    </a>
                    <a href="{{ route('solution.show', 'bulut-yedekleme') }}" class="flex items-center justify-between py-4 hover:pl-2 transition-all">
                        <div>
                            <div class="text-base font-bold text-white">Bulut Yedekleme ve Ağ Güvenliği</div>
                            <div class="text-xs text-atia-100">Şifreli günlük yedekleme ve Mikrotik firewall</div>
                        </div>
                        <span class="text-sm font-semibold text-white">İncele →</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

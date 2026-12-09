@extends('layouts.app')

@section('title', 'ATİA Yazılım | Ticari Yazılım ve E-Dönüşüm Sistemleri')

@section('content')
    @php
        $company = \App\Data\Catalog::COMPANY;
        $scenes = [
            'finans' => [
                'tab' => 'Ofis ve Ön Muhasebe',
                'title' => 'Cari, stok, kasa ve GİB e-fatura tek ekranda.',
                'desc' => 'Gelen faturaları tek tıkla stok ve cari hesaplara işleyin, vadeleri ve banka hareketlerini ayrı programlara bölünmeden takip edin.',
                'link' => route('product.show', 'on-muhasebe'),
                'link_label' => 'Ön Muhasebe Sayfası',
                'pillars' => [
                    ['label' => 'Cari ve Vade', 'text' => 'Risk limiti, plasiyer cirosu ve PDF/Excel ekstre paylaşımı'],
                    ['label' => 'Çoklu Depo', 'text' => 'Barkodlu sayım, kritik stok uyarısı ve şubeler arası transfer'],
                    ['label' => 'E-Dönüşüm', 'text' => 'Programdan çıkmadan E-Fatura, E-Arşiv ve E-İrsaliye gönderimi'],
                ],
            ],
            'saha' => [
                'tab' => 'Kasa, POS ve Adisyon',
                'title' => 'Kasa önünde ve restoran salonunda sıfır bekleme.',
                'desc' => 'Dokunmatik hızlı satış ekranı, barkodlu terazi, yeni nesil ÖKC ve mutfak/bar yazıcıları doğrudan yazılımla haberleşir.',
                'link' => route('product.show', 'hizli-satis'),
                'link_label' => 'Hızlı Satış ve Adisyon',
                'pillars' => [
                    ['label' => 'Çevrimdışı Güvenlik', 'text' => 'İnternet kesildiğinde yerel veri tabanıyla kesintisiz satış'],
                    ['label' => 'Masa ve Mutfak', 'text' => 'Kat krokisi, hesap bölme, Caller ID paket servis ve QR menü'],
                    ['label' => 'Donanım Uyumu', 'text' => 'Terazi, fiş yazıcı, el terminali ve Paygo ÖKC bağlantısı'],
                ],
            ],
            'uretim' => [
                'tab' => 'Üretim, Tekstil ve Servis',
                'title' => 'Atölyeden teslimata kadar izlenebilir süreçler.',
                'desc' => 'Ürün ağacı ve birim maliyetten renk-beden tekstil matrisine, seri numaralı teknik servis kabulünden fason takibine kadar tam kontrol.',
                'link' => route('product.show', 'uretim'),
                'link_label' => 'Sektörel Modülleri İncele',
                'pillars' => [
                    ['label' => 'Üretim ve Reçete', 'text' => 'Çok seviyeli ürün ağacı (BOM), fire oranı ve iş emri planlama'],
                    ['label' => 'Tekstil Yönetimi', 'text' => 'Renk, beden, asorti kırılımı, fason hakedişi ve çeki listesi'],
                    ['label' => 'Teknik Servis', 'text' => 'Seri no/IMEI geçmişi, parça değişimi ve otomatik SMS bildirimi'],
                ],
            ],
        ];
    @endphp

    {{-- 1. Bölüm: Apple Tarzı İnci Beyazı Editoryal Açılış ve Etkileşimli Sahne --}}
    <section class="relative overflow-hidden bg-surface-canvas pt-12 pb-16 sm:pt-20 sm:pb-24 border-b border-surface-border">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 text-center">
            <h1 class="display-hero text-ink hero-stagger max-w-4xl mx-auto">
                İşletmenizi tek merkezden yönetin.
            </h1>
            <p class="mt-5 text-base sm:text-xl text-ink-secondary max-w-2xl mx-auto leading-relaxed hero-stagger">
                Ön muhasebe, hızlı satış, adisyon, üretim, teknik servis ve GİB uyumlu e-dönüşüm tek sade altyapıda.
            </p>

            <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-4 hero-stagger">
                <a href="{{ route('demo') }}" class="touch-target inline-flex items-center justify-center rounded-full bg-atia-600 px-7 py-3.5 text-base font-semibold text-white hover:bg-atia-700 active:scale-[0.99] transition-all">
                    Ücretsiz Demo Talep Et
                </a>
                <a href="{{ $company['phone_href'] }}" class="touch-target inline-flex items-center justify-center gap-2 text-base font-semibold text-atia-600 hover:text-atia-700 transition-colors tabular-nums px-4 py-2">
                    <span>{{ $company['phone_display'] }}</span>
                </a>
            </div>

            {{-- Etkileşimli Apple Tarzı Sahne Seçici --}}
            <div class="mt-12 sm:mt-16 hero-stage-motion" data-switcher>
                <div class="inline-flex flex-wrap items-center justify-center gap-1.5 rounded-full border border-surface-border bg-surface-soft p-1.5" role="tablist" aria-label="Çalışma Alanları">
                    @foreach($scenes as $key => $scene)
                        @php $isFirst = $key === 'finans'; @endphp
                        <button type="button"
                            role="tab"
                            aria-selected="{{ $isFirst ? 'true' : 'false' }}"
                            data-switch-tab="{{ $key }}"
                            class="touch-target rounded-full px-5 py-2 text-sm font-semibold transition-all cursor-pointer {{ $isFirst ? 'bg-atia-600 text-white shadow-xs' : 'text-ink-secondary hover:text-ink hover:bg-atia-100/80' }}">
                            {{ $scene['tab'] }}
                        </button>
                    @endforeach
                </div>

                <div class="mt-7 rounded-3xl border border-surface-border bg-gradient-to-b from-surface-card to-atia-50/70 p-6 sm:p-12 text-left shadow-xl shadow-atia-900/5">
                    @foreach($scenes as $key => $scene)
                        @php $isFirst = $key === 'finans'; @endphp
                        <div data-switch-panel="{{ $key }}" class="{{ $isFirst ? '' : 'hidden' }}">
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                                <div class="lg:col-span-5">
                                    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-ink">{{ $scene['title'] }}</h2>
                                    <p class="mt-3 text-base text-ink-secondary leading-relaxed">{{ $scene['desc'] }}</p>
                                    <a href="{{ $scene['link'] }}" class="mt-6 touch-target inline-flex items-center gap-1.5 text-sm font-bold text-atia-600 hover:text-atia-700 transition-colors">
                                        <span>{{ $scene['link_label'] }}</span>
                                        <span aria-hidden="true">›</span>
                                    </a>
                                </div>

                                <div class="lg:col-span-7 divide-y divide-surface-border border-t lg:border-t-0 lg:border-l border-surface-border lg:pl-10">
                                    @foreach($scene['pillars'] as $pillar)
                                        <div class="py-4 first:pt-2 lg:first:pt-0 last:pb-0">
                                            <div class="text-base font-bold text-ink">{{ $pillar['label'] }}</div>
                                            <p class="mt-1 text-sm text-ink-secondary leading-relaxed">{{ $pillar['text'] }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Bölüm: Yapışkan (Sticky) Apple Akışı — Neden Tek Altyapı? --}}
    <section class="bg-surface-soft py-16 sm:py-28 border-b border-surface-border">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                <div class="lg:col-span-5 lg:sticky lg:top-24 gsap-reveal">
                    <h2 class="display-section text-ink">
                        Karmaşıklığı kaldıran mimari.
                    </h2>
                    <p class="mt-4 text-base sm:text-lg text-ink-secondary leading-relaxed">
                        Ayrı muhasebe, ayrı kasa ve ayrı e-fatura portalları arasında dosya taşımak yerine bütün süreci tek merkezde birleştirin.
                    </p>
                    <div class="mt-7">
                        <a href="{{ route('demo') }}" class="touch-target inline-flex items-center gap-1.5 text-base font-bold text-atia-600 hover:text-atia-700 transition-colors">
                            <span>Canlı sunum planlayın</span>
                            <span aria-hidden="true">›</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-7 divide-y divide-surface-border border-y border-surface-border">
                    <div class="py-8 gsap-reveal">
                        <h3 class="text-xl sm:text-2xl font-bold text-ink">Tek kayıt, eksiksiz yansıma</h3>
                        <p class="mt-2.5 text-base text-ink-secondary leading-relaxed">
                            Kasadan kesilen fiş, restoranda kapatılan masa veya atölyede tamamlanan iş emri aynı anda stoktan düşer, cari bakiyeyi ve günlük kasayı günceller.
                        </p>
                    </div>
                    <div class="py-8 gsap-reveal">
                        <h3 class="text-xl sm:text-2xl font-bold text-ink">İnternet kesintisinde bile durmayan saha</h3>
                        <p class="mt-2.5 text-base text-ink-secondary leading-relaxed">
                            Market kasasında veya yoğun akşam servisinde bağlantı kopsa bile satış ve mutfak yazıcı akışı yerel veri tabanıyla devam eder; bağlantı döndüğünde otomatik eşitlenir.
                        </p>
                    </div>
                    <div class="py-8 gsap-reveal">
                        <h3 class="text-xl sm:text-2xl font-bold text-ink">GİB mevzuatıyla tam bütünleşik e-dönüşüm</h3>
                        <p class="mt-2.5 text-base text-ink-secondary leading-relaxed">
                            E-Fatura, E-Arşiv, E-İrsaliye ve E-Defter süreçleri programın içinde yerleşiktir. Gelen faturaları tekrar elle girmeden tek onayla alış faturasına dönüştürürsünüz.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Bölüm: Yatay Kaydırılabilir Ürün Şeridi --}}
    <section class="bg-surface-canvas py-16 sm:py-24 border-b border-surface-border">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6 gsap-reveal">
                <div class="max-w-xl">
                    <h2 class="display-section text-ink">İhtiyacınız olan modülü seçin.</h2>
                    <p class="mt-3 text-base text-ink-secondary">
                        Altı temel sektör yazılımını sağa kaydırarak inceleyin.
                    </p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" id="rail-prev" aria-label="Önceki ürün" class="touch-target inline-flex items-center justify-center rounded-full border border-surface-border bg-surface-card px-4 py-2 text-sm font-bold text-ink hover:bg-atia-50 transition-colors cursor-pointer">
                        ←
                    </button>
                    <button type="button" id="rail-next" aria-label="Sonraki ürün" class="touch-target inline-flex items-center justify-center rounded-full border border-surface-border bg-surface-card px-4 py-2 text-sm font-bold text-ink hover:bg-atia-50 transition-colors cursor-pointer">
                        →
                    </button>
                </div>
            </div>

            <div id="product-rail" class="mt-10 flex gap-5 overflow-x-auto snap-x snap-mandatory rail-scroll pb-2">
                @foreach($products as $product)
                    <a href="{{ route('product.show', $product['slug']) }}" class="atia-card snap-start shrink-0 w-[85vw] sm:w-[390px] p-7 flex flex-col justify-between">
                        <div>
                            <h3 class="text-xl font-bold text-ink">{{ $product['name'] }}</h3>
                            <p class="mt-2 text-sm font-semibold text-atia-600">{{ $product['headline'] }}</p>
                            <p class="mt-3 text-sm text-ink-secondary leading-relaxed">{{ $product['summary'] }}</p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-surface-border text-sm font-bold text-atia-600">
                            Modülü İncele ›
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. Bölüm: Açık Mavi E-Dönüşüm, Donanım ve Doğrudan İletişim --}}
    <section class="bg-atia-100/80 py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                <div class="lg:col-span-6 gsap-reveal">
                    <h2 class="display-section text-ink">
                        Yazılım, e-dönüşüm ve saha donanımı tek adreste.
                    </h2>
                    <p class="mt-4 text-base text-ink-secondary leading-relaxed">
                        Hangi paketin işletmenize uygun olduğunu netleştirmek için canlı demo talep edebilir veya doğrudan ekibimizi arayabilirsiniz.
                    </p>
                    <div class="mt-8 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                        <a href="{{ route('demo') }}" class="touch-target inline-flex items-center justify-center rounded-full bg-atia-600 px-7 py-3.5 text-sm font-semibold text-white hover:bg-atia-700 transition-colors">
                            Demo Talep Formu
                        </a>
                        <a href="{{ $company['phone_href'] }}" class="touch-target inline-flex items-center justify-center rounded-full border border-surface-border bg-surface-card px-6 py-3.5 text-sm font-semibold text-ink hover:border-atia-400 transition-colors tabular-nums">
                            {{ $company['phone_display'] }}
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-6 divide-y divide-atia-200 border-y border-atia-200 gsap-reveal">
                    <a href="{{ route('edonusum.index') }}" class="flex items-center justify-between py-4 hover:pl-2 transition-all">
                        <div>
                            <div class="text-base font-bold text-ink">E-Fatura, E-Arşiv ve E-İrsaliye</div>
                            <div class="text-sm text-ink-secondary">GİB uyumlu tüm elektronik belge hizmetleri</div>
                        </div>
                        <span class="text-sm font-bold text-atia-600">İncele ›</span>
                    </a>
                    <a href="{{ route('solution.show', 'donanim-satisi') }}" class="flex items-center justify-between py-4 hover:pl-2 transition-all">
                        <div>
                            <div class="text-base font-bold text-ink">POS, Terazi ve Barkod Donanımları</div>
                            <div class="text-sm text-ink-secondary">Kurulum dahil anahtar teslim donanım tedariği</div>
                        </div>
                        <span class="text-sm font-bold text-atia-600">İncele ›</span>
                    </a>
                    <a href="{{ route('solution.show', 'e-ticaret') }}" class="flex items-center justify-between py-4 hover:pl-2 transition-all">
                        <div>
                            <div class="text-base font-bold text-ink">Platin Market E-Ticaret</div>
                            <div class="text-sm text-ink-secondary">Mağaza stoğuyla eşzamanlı online satış</div>
                        </div>
                        <span class="text-sm font-bold text-atia-600">İncele ›</span>
                    </a>
                    <a href="{{ route('solution.show', 'bulut-yedekleme') }}" class="flex items-center justify-between py-4 hover:pl-2 transition-all">
                        <div>
                            <div class="text-base font-bold text-ink">Bulut Yedekleme ve Ağ Güvenliği</div>
                            <div class="text-sm text-ink-secondary">Otomatik şifreli yedekleme ve Mikrotik firewall</div>
                        </div>
                        <span class="text-sm font-bold text-atia-600">İncele ›</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

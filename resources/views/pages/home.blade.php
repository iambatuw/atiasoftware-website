@extends('layouts.app')

@section('title', 'ATİA Yazılım | İşletmenizin Tüm Ritmi Tek Platformda')

@section('content')
    @php
        $modules = [
            'on-muhasebe' => [
                'name' => 'Ön Muhasebe',
                'title' => 'Cari, stok, kasa ve banka hareketleriniz her an kontrol altında.',
                'desc' => 'Alış ve satış faturalarınızı saniyeler içinde kesin, vadesi yaklaşan ödemeleri otomatik takip edin ve tüm şubelerinizin finansal durumunu tek ekrandan izleyin.',
                'bullets' => [
                    'Anlık cari hesap mutabakatı ve risk limiti takibi',
                    'Çoklu depo ve barkodlu stok sayım desteği',
                    'Otomatik banka entegrasyonu ile ekstre eşleştirme',
                ],
                'url' => route('product.show', 'on-muhasebe'),
                'metric_1_label' => 'Modül Kapsamı',
                'metric_1_val' => 'Cari, Stok, Kasa',
                'metric_2_label' => 'Belge Uyumu',
                'metric_2_val' => 'GİB E-Fatura',
                'status_text' => 'Tüm hareketler muhasebe ve stokla senkronize',
            ],
            'hizli-satis' => [
                'name' => 'Hızlı Satış',
                'title' => 'Kasa önünde sıra bekletmeyen dokunmatik barkod sistemi.',
                'desc' => 'Market, şarküteri ve perakende mağazalar için barkodlu terazi, yeni nesil ÖKC ve çevrimdışı çalışma garantisi sunan yüksek hızlı satış terminali.',
                'bullets' => [
                    'CAS, Digi ve Bizerba terazi protokolleriyle doğrudan bağlantı',
                    'İnternet kesildiğinde bile kesintisiz offline satış',
                    'Parçalı ödeme, müşteri bekletme ve kasiyer yetki kontrolü',
                ],
                'url' => route('product.show', 'hizli-satis'),
                'metric_1_label' => 'Çalışma Modu',
                'metric_1_val' => 'Çevrimiçi / Çevrimdışı',
                'metric_2_label' => 'Donanım',
                'metric_2_val' => 'ÖKC ve Terazi',
                'status_text' => 'Çoklu şube fiyat ve stok güncellemesi aktif',
            ],
            'adisyon-takip' => [
                'name' => 'Adisyon Takip',
                'title' => 'Masa, mutfak yazıcısı ve paket servisi tek akışta birleştirin.',
                'desc' => 'Restoran, kafe ve pastaneler için kat krokisi, garson el terminali, Caller ID paket servis ve reçete bazlı maliyet düşümü.',
                'bullets' => [
                    'Tek dokunuşla masa taşıma, birleştirme ve hesap bölme',
                    'Arayan müşteriyi tanıyan Caller ID ve kurye takibi',
                    'İçecek bara, sıcak sipariş mutfağa otomatik yönlendirme',
                ],
                'url' => route('product.show', 'adisyon-takip'),
                'metric_1_label' => 'Sipariş Akışı',
                'metric_1_val' => 'Salon ve Paket',
                'metric_2_label' => 'Menü',
                'metric_2_val' => 'QR ve El Terminali',
                'status_text' => 'Mutfak yazıcıları ve kurye takibi bağlı',
            ],
            'uretim' => [
                'name' => 'Üretim',
                'title' => 'Hammaddeden mamule her aşamayı maliyetle izleyin.',
                'desc' => 'Çok seviyeli ürün reçetesi (BOM), iş emri planlama, fason atölye takibi ve planlanan/gerçekleşen maliyet karşılaştırması.',
                'bullets' => [
                    'Reçete bazlı otomatik hammadde ve fire düşümü',
                    'Müşteri siparişinden tek tuşla iş emri oluşturma',
                    'Lot ve seri numarasıyla geriye dönük izlenebilirlik',
                ],
                'url' => route('product.show', 'uretim'),
                'metric_1_label' => 'Planlama',
                'metric_1_val' => 'Ürün Ağacı (BOM)',
                'metric_2_label' => 'Maliyet',
                'metric_2_val' => 'Birim ve Fire',
                'status_text' => 'İş emirleri ve satınalma talepleri eşzamanlı',
            ],
            'teknik-servis' => [
                'name' => 'Teknik Servis',
                'title' => 'Cihaz kabulünden teslimata kadar şeffaf servis yönetimi.',
                'desc' => 'Bilgisayar, telefon, kombi ve endüstriyel cihaz servisleri için arıza kaydı, garanti kontrolü, yedek parça ve otomatik SMS bilgilendirmesi.',
                'bullets' => [
                    'Seri numarası ve IMEI bazlı geçmiş cihaz kaydı',
                    'Onarım durumu değiştiğinde müşteriye otomatik SMS',
                    'Kullanılan parça ve işçiliği tek tıkla faturalama',
                ],
                'url' => route('product.show', 'teknik-servis'),
                'metric_1_label' => 'Cihaz Takibi',
                'metric_1_val' => 'Seri / IMEI',
                'metric_2_label' => 'Bildirim',
                'metric_2_val' => 'Otomatik SMS',
                'status_text' => 'Servis fişinden doğrudan fatura kesimi hazır',
            ],
            'tekstil-yonetimi' => [
                'name' => 'Tekstil Yönetimi',
                'title' => 'Renk, beden, asorti ve fason atölye süreçleri tek sistemde.',
                'desc' => 'Konfeksiyon ve tekstil firmaları için kesim, dikim, ütü-paket fason takibi, renk-beden matrisi ve barkodlu çeki listesi.',
                'bullets' => [
                    'Renk, beden ve asorti kırılımlı hızlı sipariş matrisi',
                    'Kumaş topu, parti/lot ve metraj/kg çift birim yönetimi',
                    'Fason atölye hakediş ve koli çeki listesi oluşturma',
                ],
                'url' => route('product.show', 'tekstil-yonetimi'),
                'metric_1_label' => 'Kırılım',
                'metric_1_val' => 'Renk ve Beden',
                'metric_2_label' => 'Süreç',
                'metric_2_val' => 'Fason ve Çeki Listesi',
                'status_text' => 'Koleksiyon ve sezon maliyetleri güncel',
            ],
            'e-donusum' => [
                'name' => 'E-Dönüşüm',
                'title' => 'GİB standartlarında eksiksiz dijital belge altyapısı.',
                'desc' => 'E-Fatura, E-Arşiv, E-İrsaliye, E-Defter, E-Mutabakat, KEP ve E-İmza hizmetlerini muhasebe programınızdan ayrılmadan yönetin.',
                'bullets' => [
                    'Gelen faturadan tek tuşla alış faturası oluşturma',
                    '10 yıl boyunca yasal geçerli güvenli dijital arşivleme',
                    'Toplu BA/BS ve cari bakiye mutabakatı gönderimi',
                ],
                'url' => route('edonusum.index'),
                'metric_1_label' => 'Belge Türleri',
                'metric_1_val' => '15 GİB Hizmeti',
                'metric_2_label' => 'Saklama',
                'metric_2_val' => '10 Yıl Arşiv',
                'status_text' => 'Tüm kayıtlar GİB altyapısıyla tam uyumlu',
            ],
        ];

        $storySteps = [
            [
                'time' => '09:00 • Hızlı Satış ve Adisyon',
                'title' => 'Kasa ve masalarda sıfır bekleme',
                'desc' => 'Sabah kapılar açıldığında barkodlu Hızlı Satış ve dokunmatik Adisyon ekranları saniyeler içinde işlem alır; stoklar anında güncellenir.',
                'panel_title' => 'Kasa ve Adisyon Senkronizasyonu',
                'rows' => [
                    ['label' => 'Donanım Bağlantısı', 'value' => 'Terazi ve Yeni Nesil ÖKC'],
                    ['label' => 'Stok Düşümü', 'value' => 'Otomatik'],
                    ['label' => 'Çevrimdışı Koruma', 'value' => 'Yerel Veri Tabanı'],
                ],
            ],
            [
                'time' => '13:30 • Ön Muhasebe ve Üretim',
                'title' => 'Atölyeden finans masasına anlık akış',
                'desc' => 'Üretim ve Tekstil modülleri hammadde sarfiyatını hesaplarken, Ön Muhasebe tüm cari tahsilatları ve banka hareketlerini gerçek zamanlı işler.',
                'panel_title' => 'Stok, Reçete ve Cari Mutabakat',
                'rows' => [
                    ['label' => 'Depo Transferi', 'value' => 'Çoklu Şube Uyumlu'],
                    ['label' => 'Maliyet Hesabı', 'value' => 'Reçete ve Fire Bazlı'],
                    ['label' => 'Risk Kontrolü', 'value' => 'Otomatik Vade Uyarısı'],
                ],
            ],
            [
                'time' => '18:00 • Otomatik E-Dönüşüm',
                'title' => 'Tek tıkla E-Fatura ve gün sonu',
                'desc' => 'Gün içinde kesilen tüm irsaliye ve siparişler E-Fatura ve E-Arşiv belgelerine dönüşür; kasa ve banka kapanışı tek raporda tamamlanır.',
                'panel_title' => 'GİB İletimi ve Kapanış Raporu',
                'rows' => [
                    ['label' => 'Belge Dönüşümü', 'value' => 'İrsaliyeden E-Faturaya'],
                    ['label' => 'Saklama Güvencesi', 'value' => '10 Yıl Yasal Arşiv'],
                    ['label' => 'Gün Sonu', 'value' => 'Tek Ekranda Kasa Özeti'],
                ],
            ],
        ];

        $taglineWords = [
            ['text' => 'Karmaşık', 'accent' => false],
            ['text' => 'ticari', 'accent' => false],
            ['text' => 'süreçleri', 'accent' => false],
            ['text' => 'sadeleştiriyor,', 'accent' => true],
            ['text' => 'veriyi', 'accent' => false],
            ['text' => 'hızla', 'accent' => false],
            ['text' => 'kârlı', 'accent' => true],
            ['text' => 'kararlara', 'accent' => false],
            ['text' => 'dönüştürüyoruz.', 'accent' => false],
        ];
    @endphp

    {{-- 1. Bölüm: Hero ve Katmanlı Çoklu Cihaz Ürün Vitrini --}}
    <section class="relative overflow-hidden pt-12 pb-24 sm:pt-20 sm:pb-32">
        <div class="pointer-events-none absolute inset-x-0 -top-24 h-[520px] bg-[radial-gradient(ellipse_70%_55%_at_50%_0%,rgba(27,133,196,0.20),transparent_70%)]" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
            <div class="mx-auto max-w-3xl text-center">
                <h1 class="display-hero text-ink hero-stagger">
                    İşletmenizin tüm ritmi tek bir platformda.
                </h1>
                <p class="mt-5 text-base sm:text-lg text-ink-secondary max-w-2xl mx-auto leading-relaxed hero-stagger">
                    ATİA Yazılım; Ön Muhasebe, Hızlı Satış, Adisyon, Üretim ve E-Dönüşüm süreçlerinizi tek sade ekosistemde birleştirir.
                </p>
                <div class="mt-8 flex justify-center hero-stagger">
                    <a href="{{ route('demo') }}" class="touch-target inline-flex items-center justify-center rounded-full bg-atia-600 px-8 py-4 text-base font-semibold text-white shadow-lg shadow-black/30 hover:bg-atia-700 hover:-translate-y-0.5 active:scale-[0.98] transition-all">
                        Ücretsiz Demo Talep Et
                    </a>
                </div>
            </div>

            {{-- Katmanlı Çoklu Cihaz Ürün Vitrini (Örnek Arayüz Gösterimi) --}}
            <div class="mt-14 sm:mt-20 relative max-w-6xl mx-auto hero-stage-motion">
                {{-- Ana Masaüstü Yazılım Çerçevesi --}}
                <div class="rounded-2xl border border-surface-border bg-surface-card shadow-2xl shadow-black/50 overflow-hidden">
                    <div class="flex items-center justify-between border-b border-surface-border bg-surface-canvas px-4 sm:px-5 py-3">
                        <div class="flex items-center gap-2" aria-hidden="true">
                            <span class="h-2.5 w-2.5 rounded-full bg-surface-border"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-surface-border"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-surface-border"></span>
                        </div>
                        <div class="rounded-full border border-surface-border bg-surface-card px-4 py-1 text-xs font-semibold text-ink-secondary">
                            ATİA Ticari Suite • Örnek Ekran
                        </div>
                        <span class="hidden sm:inline-block rounded-full bg-atia-200/80 border border-atia-300/20 px-3 py-0.5 text-xs font-semibold text-atia-300">
                            GİB Uyumlu
                        </span>
                    </div>

                    <div class="grid grid-cols-12 bg-surface-bright">
                        {{-- Kenar Çubuğu --}}
                        <div class="hidden md:flex col-span-3 flex-col justify-between border-r border-surface-border bg-surface-canvas p-5">
                            <div class="space-y-1.5">
                                <div class="px-3 pb-2 text-xs font-bold text-ink-secondary">Modüller</div>
                                <a href="{{ route('product.show', 'on-muhasebe') }}" class="flex items-center gap-2.5 rounded-xl bg-atia-200/75 px-3 py-2.5 text-sm font-semibold text-atia-300">
                                    <span>Ön Muhasebe</span>
                                </a>
                                <a href="{{ route('product.show', 'hizli-satis') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-medium text-ink-secondary hover:bg-atia-100 hover:text-ink transition-colors">
                                    <span>Hızlı Satış</span>
                                </a>
                                <a href="{{ route('product.show', 'adisyon-takip') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-medium text-ink-secondary hover:bg-atia-100 hover:text-ink transition-colors">
                                    <span>Adisyon Takip</span>
                                </a>
                                <a href="{{ route('product.show', 'uretim') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-medium text-ink-secondary hover:bg-atia-100 hover:text-ink transition-colors">
                                    <span>Üretim ve Tekstil</span>
                                </a>
                                <a href="{{ route('edonusum.index') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-medium text-ink-secondary hover:bg-atia-100 hover:text-ink transition-colors">
                                    <span>E-Dönüşüm</span>
                                </a>
                            </div>

                            <div class="mt-6 pt-4 border-t border-surface-border">
                                <div class="text-xs text-ink-secondary">E-Fatura Altyapısı</div>
                                <div class="mt-1 flex items-center gap-2 text-sm font-semibold text-ink">
                                    <span class="h-2 w-2 rounded-full bg-atia-400"></span>
                                    <span>Doğrudan GİB</span>
                                </div>
                            </div>
                        </div>

                        {{-- Ana Çalışma Alanı --}}
                        <div class="col-span-12 md:col-span-9 p-5 sm:p-8 lg:pb-16">
                            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                                <div>
                                    <div class="text-xs font-semibold text-atia-400">Örnek Finansal Görünüm</div>
                                    <div class="text-lg sm:text-xl font-bold text-ink mt-0.5">Nakit Akışı ve E-Fatura Özeti</div>
                                </div>
                                <a href="{{ route('demo') }}" class="rounded-full bg-atia-600 px-4 py-1.5 text-xs font-semibold text-white hover:bg-atia-700 transition-colors">
                                    Canlı Demo İsteyin
                                </a>
                            </div>

                            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 border-t border-surface-border pt-6">
                                {{-- Haftalık Hacim Grafiği (Örnek Görsel) --}}
                                <div class="lg:col-span-2 lg:pr-6 lg:border-r border-surface-border">
                                    <div class="flex items-center justify-between mb-4">
                                        <span class="text-sm font-semibold text-ink">Haftalık Tahsilat Akışı (Örnek)</span>
                                        <span class="rounded-full bg-atia-100 px-2.5 py-0.5 text-xs font-semibold text-atia-300">7 Günlük</span>
                                    </div>
                                    <div class="h-36 flex items-end justify-between gap-2 pt-3" aria-hidden="true">
                                        <div class="hero-bar origin-bottom w-full rounded-t-lg bg-surface-border/70 h-[44%]"></div>
                                        <div class="hero-bar origin-bottom w-full rounded-t-lg bg-surface-border/90 h-[62%]"></div>
                                        <div class="hero-bar origin-bottom w-full rounded-t-lg bg-atia-200 h-[54%]"></div>
                                        <div class="hero-bar origin-bottom w-full rounded-t-lg bg-atia-200 h-[76%]"></div>
                                        <div class="hero-bar origin-bottom w-full rounded-t-lg bg-atia-500 h-[92%]"></div>
                                        <div class="hero-bar origin-bottom w-full rounded-t-lg bg-atia-400 h-[82%]"></div>
                                        <div class="hero-bar origin-bottom w-full rounded-t-lg bg-atia-300 h-[98%]"></div>
                                    </div>
                                    <div class="mt-2.5 flex justify-between text-xs font-semibold text-ink-secondary">
                                        <span>Pzt</span><span>Sal</span><span>Çar</span><span>Per</span><span>Cum</span><span>Cmt</span><span>Paz</span>
                                    </div>
                                </div>

                                {{-- Örnek İşlem Akışı --}}
                                <div class="flex flex-col justify-between">
                                    <div>
                                        <div class="text-sm font-semibold text-ink mb-4">Örnek Hareketler</div>
                                        <div class="space-y-3">
                                            <div class="hero-feed-row flex items-center justify-between pb-2.5 border-b border-surface-border">
                                                <div>
                                                    <div class="text-xs font-bold text-ink">E-Fatura #4821</div>
                                                    <div class="text-xs text-ink-secondary">Onaylandı</div>
                                                </div>
                                                <span class="text-xs font-bold text-atia-400 tabular-nums">42.800 ₺</span>
                                            </div>
                                            <div class="hero-feed-row flex items-center justify-between pb-2.5 border-b border-surface-border">
                                                <div>
                                                    <div class="text-xs font-bold text-ink">POS Kasa #02</div>
                                                    <div class="text-xs text-ink-secondary">Gün Sonu</div>
                                                </div>
                                                <span class="text-xs font-bold text-ink tabular-nums">18.450 ₺</span>
                                            </div>
                                            <div class="hero-feed-row flex items-center justify-between">
                                                <div>
                                                    <div class="text-xs font-bold text-ink">Tekstil Parti #19</div>
                                                    <div class="text-xs text-ink-secondary">Sevkiyat</div>
                                                </div>
                                                <span class="text-xs font-bold text-ink tabular-nums">1.200 Adet</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Sol Alt Katmanlı POS Terminali Kartı --}}
                <div class="hidden lg:block float-pos absolute -bottom-12 -left-6 w-72 rounded-2xl border border-atia-400/35 bg-atia-900 p-5 text-ink shadow-2xl shadow-black/60">
                    <div class="flex items-center justify-between pb-3 border-b border-surface-border">
                        <span class="text-sm font-bold text-ink">Hızlı Satış POS</span>
                        <span class="h-2 w-2 rounded-full bg-atia-300"></span>
                    </div>
                    <div class="py-3.5">
                        <div class="text-xs text-ink-secondary">Örnek Sepet</div>
                        <div class="mt-0.5 text-2xl font-bold text-ink tabular-nums">1.480,00 ₺</div>
                    </div>
                    <div class="flex items-center justify-between pt-3 border-t border-surface-border text-xs text-ink-secondary">
                        <span>ÖKC / Temassız</span>
                        <a href="{{ route('product.show', 'hizli-satis') }}" class="rounded-full bg-atia-600 px-3 py-1 font-semibold text-white hover:bg-atia-700 transition-colors">
                            İncele
                        </a>
                    </div>
                </div>

                {{-- Sağ Alt Katmanlı Mobil Eşlikçi Kartı --}}
                <div class="hidden lg:block float-mobile absolute -bottom-12 -right-6 w-64 rounded-2xl border border-atia-400/30 bg-surface-card p-4 shadow-2xl shadow-black/60">
                    <div class="flex items-center justify-between pb-3 border-b border-surface-border">
                        <span class="text-sm font-bold text-ink">ATİA Mobil Takip</span>
                        <span class="text-xs font-semibold text-atia-400">Örnek</span>
                    </div>
                    <div class="py-3">
                        <div class="text-xs text-ink-secondary">Kasa Bakiyesi</div>
                        <div class="mt-0.5 text-lg font-bold text-ink tabular-nums">384.920 ₺</div>
                    </div>
                    <div class="flex items-center justify-between pt-3 border-t border-surface-border text-xs font-semibold text-atia-300">
                        <span>E-Arşiv Senkron</span>
                        <span>Hazır</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Bölüm: 7 Temel Modül Keşfi --}}
    <section class="bg-surface-bright border-t border-surface-border py-16 sm:py-24" id="urunler" data-switcher>
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10 gsap-reveal">
                <div class="max-w-2xl">
                    <h2 class="display-section text-ink">Her departman için kusursuz uyum.</h2>
                </div>
                <p class="text-sm sm:text-base text-ink-secondary max-w-md">
                    İhtiyacınız olan modülleri seçin; işletmeniz büyüdükçe yeni modülleri tek tıkla sisteme ekleyin.
                </p>
            </div>

            {{-- Yatay Kaydırılabilir Modül Sekmeleri --}}
            <div class="flex items-center gap-2.5 overflow-x-auto rail-scroll pb-3 mb-7" role="tablist" aria-label="Yazılım Modülleri">
                @foreach($modules as $key => $mod)
                    @php $isFirst = $key === 'on-muhasebe'; @endphp
                    <button type="button"
                        role="tab"
                        aria-selected="{{ $isFirst ? 'true' : 'false' }}"
                        data-switch-tab="{{ $key }}"
                        class="touch-target shrink-0 rounded-full px-5 py-2.5 text-sm font-semibold transition-all cursor-pointer {{ $isFirst ? 'bg-atia-600 text-white shadow-xs' : 'bg-surface-card text-ink-secondary border border-surface-border hover:text-ink hover:bg-atia-100/80' }}">
                        {{ $mod['name'] }}
                    </button>
                @endforeach
            </div>

            {{-- Aktif Modül Detay Sahnesi --}}
            <div class="rounded-2xl border border-surface-border bg-surface-card p-6 sm:p-10 shadow-xl shadow-black/30 gsap-reveal">
                @foreach($modules as $key => $mod)
                    @php $isFirst = $key === 'on-muhasebe'; @endphp
                    <div data-switch-panel="{{ $key }}" class="{{ $isFirst ? '' : 'hidden' }} grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-6 space-y-5">
                            <h3 class="text-2xl sm:text-3xl font-bold text-ink leading-snug">{{ $mod['title'] }}</h3>
                            <p class="text-base text-ink-secondary leading-relaxed">{{ $mod['desc'] }}</p>
                            <ul class="space-y-2.5 pt-1">
                                @foreach($mod['bullets'] as $b)
                                    <li class="flex items-start gap-2.5 text-sm text-ink">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-atia-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" />
                                        </svg>
                                        <span>{{ $b }}</span>
                                    </li>
                                @endforeach
                            </ul>
                            <div class="pt-2">
                                <a href="{{ $mod['url'] }}" class="touch-target inline-flex items-center gap-2 rounded-full bg-atia-600 px-6 py-3 text-sm font-semibold text-white hover:bg-atia-700 transition-colors">
                                    {{ $mod['name'] }} Sayfasını İncele
                                </a>
                            </div>
                        </div>

                        <div class="lg:col-span-6 lg:border-l border-surface-border lg:pl-10 space-y-5">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-bold text-ink">{{ $mod['name'] }} Özeti</span>
                                <span class="rounded-full bg-atia-100 px-3 py-1 text-xs font-semibold text-atia-300">Aktif Modül</span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 border-y border-surface-border py-5">
                                <div>
                                    <div class="text-xs text-ink-secondary">{{ $mod['metric_1_label'] }}</div>
                                    <div class="mt-1 text-base font-bold text-ink">{{ $mod['metric_1_val'] }}</div>
                                </div>
                                <div>
                                    <div class="text-xs text-ink-secondary">{{ $mod['metric_2_label'] }}</div>
                                    <div class="mt-1 text-base font-bold text-atia-400">{{ $mod['metric_2_val'] }}</div>
                                </div>
                            </div>
                            <div class="text-sm font-medium text-ink-secondary">
                                {{ $mod['status_text'] }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. Bölüm: Kelime Bazlı Slogan Açılışı (Derin Obsidiyen Lacivert Sahne) --}}
    <section class="bg-atia-900 text-ink py-24 sm:py-36 border-y border-surface-border">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 text-center">
            <p id="tagline-reveal" class="display-hero leading-tight tracking-tight">
                @foreach($taglineWords as $w)
                    <span class="tagline-word inline-block mr-2 {{ $w['accent'] ? 'text-atia-300' : 'text-ink' }}">{{ $w['text'] }}</span>
                @endforeach
            </p>
        </div>
    </section>

    {{-- 4. Bölüm: Etkileşimli İş Akışı Hikayesi --}}
    <section class="bg-surface-canvas py-16 sm:py-28 border-b border-surface-border">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="max-w-2xl mb-12 gsap-reveal">
                <h2 class="display-section text-ink">
                    Sabahın ilk satışından akşamki E-Fatura kapanışına.
                </h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                <div class="lg:col-span-6 space-y-5">
                    @foreach($storySteps as $idx => $step)
                        @php $isFirst = $idx === 0; @endphp
                        <button type="button"
                            data-story-step="{{ $idx }}"
                            aria-selected="{{ $isFirst ? 'true' : 'false' }}"
                            class="gsap-reveal w-full text-left cursor-pointer rounded-2xl border p-6 transition-all {{ $isFirst ? 'bg-surface-card shadow-lg border-atia-400/60' : 'bg-surface-soft border-surface-border hover:bg-surface-card' }}">
                            <div class="flex items-center gap-3 mb-2.5">
                                <span data-step-badge class="inline-flex h-8 w-8 items-center justify-center rounded-full text-sm font-bold {{ $isFirst ? 'bg-atia-600 text-white' : 'bg-surface-canvas text-ink-secondary' }}">
                                    {{ $idx + 1 }}
                                </span>
                                <span class="text-xs font-bold text-atia-400">{{ $step['time'] }}</span>
                            </div>
                            <h3 class="text-lg font-bold text-ink">{{ $step['title'] }}</h3>
                            <p class="mt-2 text-sm text-ink-secondary leading-relaxed">{{ $step['desc'] }}</p>
                        </button>
                    @endforeach
                </div>

                <div class="lg:col-span-6 gsap-reveal">
                    <div class="rounded-2xl border border-surface-border bg-surface-card p-6 sm:p-8 shadow-xl shadow-black/35">
                        @foreach($storySteps as $idx => $step)
                            @php $isFirst = $idx === 0; @endphp
                            <div data-story-panel="{{ $idx }}" class="{{ $isFirst ? '' : 'hidden' }}">
                                <div class="pb-5 border-b border-surface-border">
                                    <div class="text-xs font-bold text-atia-400">{{ $step['time'] }}</div>
                                    <div class="mt-1 text-xl font-bold text-ink">{{ $step['panel_title'] }}</div>
                                </div>
                                <div class="py-6 space-y-3">
                                    @foreach($step['rows'] as $row)
                                        <div data-story-row class="flex items-center justify-between rounded-xl bg-surface-canvas px-4 py-3.5 border border-surface-border/60">
                                            <span class="text-sm text-ink-secondary">{{ $row['label'] }}</span>
                                            <span class="text-sm font-bold text-ink">{{ $row['value'] }}</span>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="pt-4 border-t border-surface-border flex items-center justify-between text-sm">
                                    <span class="text-ink-secondary">Tüm şubelerle uyumlu</span>
                                    <a href="{{ route('demo') }}" class="font-bold text-atia-400 hover:text-atia-300 hover:underline">Canlı İncele ›</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. Bölüm: Kapanış Çağrısı --}}
    <section class="bg-surface-bright py-16 sm:py-24">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 text-center gsap-reveal">
            <h2 class="display-section text-ink">
                İşletmenizi ATİA ile tanıştırmaya hazır mısınız?
            </h2>
            <p class="mt-4 text-base sm:text-lg text-ink-secondary leading-relaxed">
                Uzman ekibimiz, işletmenizin ihtiyaçlarına özel canlı demo sunumu için hazır.
            </p>
            <div class="mt-8">
                <a href="{{ route('demo') }}" class="touch-target inline-flex items-center justify-center rounded-full bg-atia-600 px-8 py-4 text-base font-semibold text-white shadow-lg shadow-black/30 hover:bg-atia-700 transition-all">
                    Ücretsiz Demo Talep Et
                </a>
            </div>
        </div>
    </section>
@endsection

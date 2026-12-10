@extends('layouts.app')

@section('title', 'ATİA Ön Muhasebe, Mali Mühür ve Hızlı Satış | Çorlu, Tekirdağ')
@section('meta_description', 'Çorlu, Tekirdağ, İstanbul ve Türkiye geneli Ön Muhasebe, Hızlı Satış POS, Restoran Adisyon, Üretim, Teknik Servis, Mali Mühür ve E-Fatura.')
@section('meta_keywords', 'ön muhasebe programı, çorlu ön muhasebe, tekirdağ ön muhasebe, istanbul ön muhasebe, mali mühür, e-fatura, hızlı satış barkod, restoran adisyon, tekstil yönetimi, atia yazılım')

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
                'hour' => '09:00',
                'stage' => 'Hızlı Satış ve Adisyon',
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
                'hour' => '13:30',
                'stage' => 'Ön Muhasebe ve Üretim',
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
                'hour' => '18:00',
                'stage' => 'Otomatik E-Dönüşüm',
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
            'Karmaşık', 'ticari', 'süreçleri', 'sadeleştiriyor,',
            'veriyi', 'hızla', 'kârlı', 'kararlara', 'dönüştürüyoruz.',
        ];

        $ecosystemTiles = [
            ['icon' => 'muhasebe', 'label' => 'Ön Muhasebe', 'badge_bg' => '#228DCD', 'url' => route('product.show', 'on-muhasebe')],
            ['icon' => 'hizli-satis', 'label' => 'Hızlı Satış', 'badge_bg' => '#C94B4B', 'url' => route('product.show', 'hizli-satis')],
            ['icon' => 'restoran', 'label' => 'Restoran & Kafe', 'badge_bg' => '#2E8555', 'url' => route('product.show', 'adisyon-takip')],
            ['icon' => 'teknik-servis', 'label' => 'Teknik Servis', 'badge_bg' => '#B83B78', 'url' => route('product.show', 'teknik-servis')],
            ['icon' => 'caller-id', 'label' => 'Caller ID', 'badge_bg' => '#D4732A', 'url' => route('product.show', 'adisyon-takip')],
            ['icon' => 'uretim', 'label' => 'Üretim', 'badge_bg' => '#2B8594', 'url' => route('product.show', 'uretim')],
            ['icon' => 'tekstil', 'label' => 'Tekstil Yönetimi', 'badge_bg' => '#355872', 'url' => route('product.show', 'tekstil-yonetimi')],
            ['icon' => 'barkod', 'label' => 'Barkod Sistemleri', 'badge_bg' => '#784B8A', 'url' => route('solution.show', 'donanim-satisi')],
        ];

        $heroSlides = [
            [
                'nav' => 'Ön Muhasebe',
                'top_title' => 'Ön Muhasebe ve Finans',
                'top_badge' => 'GİB Uyumlu',
                'footer_label' => 'E-Fatura Altyapısı',
                'footer_value' => 'Doğrudan GİB Bağlantısı',
                'eyebrow' => 'Finansal Özet',
                'title' => 'Nakit Akışı ve E-Fatura',
                'visual_type' => 'bars',
                'chart_title' => 'Haftalık Tahsilat Akışı',
                'chart_badge' => '7 Gün',
                'bars' => ['h-[44%]', 'h-[62%]', 'h-[54%]', 'h-[76%]', 'h-[92%]', 'h-[82%]', 'h-[98%]'],
                'days' => ['Pzt', 'Sal', 'Çar', 'Per', 'Cum', 'Cmt', 'Paz'],
                'feed_title' => 'Son İşlemler',
                'rows' => [
                    ['title' => 'E-Fatura #4821', 'meta' => 'Onaylandı', 'val' => '42.800 ₺', 'accent' => true],
                    ['title' => 'POS Kasa #02', 'meta' => 'Gün Sonu', 'val' => '18.450 ₺', 'accent' => false],
                    ['title' => 'Tekstil Parti #19', 'meta' => 'Sevkiyat', 'val' => '1.200 Adet', 'accent' => false],
                ],
                'url' => route('product.show', 'on-muhasebe'),
            ],
            [
                'nav' => 'Hızlı Satış',
                'top_title' => 'Hızlı Satış ve Kasa POS',
                'top_badge' => 'Çevrimdışı Hazır',
                'footer_label' => 'Donanım Bağlantısı',
                'footer_value' => 'Terazi, ÖKC & Paygo',
                'eyebrow' => 'Anlık Kasa Akışı',
                'title' => 'Barkodlu Satış ve Terazi',
                'visual_type' => 'pos_photo',
                'chart_title' => 'Kasa & Donanım İstasyonu',
                'chart_badge' => 'Canlı Bağlantı',
                'photo' => 'images/hero-pos.jpg',
                'photo_alt' => 'ATİA Hızlı Satış POS kasası, barkod okuyucu, dijital terazi ve yazarkasa POS donanımı',
                'chips' => ['Barkod Okuyucu', 'Dijital Terazi • 0,64 kg', 'Paygo & Hugin ÖKC'],
                'feed_title' => 'Kasa Hareketleri',
                'rows' => [
                    ['title' => 'Market Kasa #01', 'meta' => '218 Fiş • Aktif', 'val' => '64.890 ₺', 'accent' => true],
                    ['title' => 'Terazi Gramaj', 'meta' => '0,640 kg Tartım', 'val' => '243,20 ₺', 'accent' => false],
                    ['title' => 'Paygo / Hugin', 'meta' => 'GMP3 Onaylı POS', 'val' => '421,20 ₺', 'accent' => false],
                ],
                'url' => route('product.show', 'hizli-satis'),
            ],
            [
                'nav' => 'Adisyon Takip',
                'top_title' => 'Restoran & Kafe Adisyon',
                'top_badge' => 'Caller ID Aktif',
                'footer_label' => 'Sipariş Yönlendirme',
                'footer_value' => 'Mutfak & Bar Yazıcısı',
                'eyebrow' => 'Salon ve Paket',
                'title' => 'Masa Düzeni ve Kurye',
                'visual_type' => 'photo_tables',
                'chart_title' => 'Aktif Masa Görünümü',
                'chart_badge' => '14 / 24 Dolu',
                'photo' => 'images/hero-adisyon.jpg',
                'photo_alt' => 'Restoran ve kafe salon masa düzeni görünümü',
                'tables' => [
                    ['name' => 'Bahçe 01', 'state' => 'Açık • 640 ₺', 'active' => true],
                    ['name' => 'Bahçe 04', 'state' => 'Hazır • 1.480 ₺', 'active' => true],
                    ['name' => 'Salon 02', 'state' => 'Hesap • 860 ₺', 'active' => true],
                    ['name' => 'Salon 05', 'state' => 'Müsait', 'active' => false],
                ],
                'feed_title' => 'Açık Siparişler',
                'rows' => [
                    ['title' => 'Bahçe Masa #04', 'meta' => '4 Kişi • Hazır', 'val' => '1.480 ₺', 'accent' => true],
                    ['title' => 'Salon Masa #02', 'meta' => 'Hesap İstendi', 'val' => '860 ₺', 'accent' => false],
                    ['title' => 'Paket • Caller ID', 'meta' => 'Kurye Yolda', 'val' => '540 ₺', 'accent' => false],
                ],
                'url' => route('product.show', 'adisyon-takip'),
            ],
            [
                'nav' => 'Üretim ve Tekstil',
                'top_title' => 'Üretim, MRP & Tekstil',
                'top_badge' => 'Reçete & Fason',
                'footer_label' => 'Maliyet Kontrolü',
                'footer_value' => 'Fire ve Parti/Lot Takibi',
                'eyebrow' => 'Atölye Planlama',
                'title' => 'İş Emri ve Renk-Beden',
                'visual_type' => 'production',
                'chart_title' => 'Kumaş & Depo Durumu',
                'chart_badge' => '4.800 Adet',
                'facilities' => [
                    ['image' => 'images/hero-kumas.jpg', 'alt' => 'Renkli kumaş topları ve tekstil stoğu', 'name' => 'Kumaş Stoku', 'meta' => '24 Top • 1.840 m'],
                    ['image' => 'images/hero-depo.jpg', 'alt' => 'Endüstriyel depo rafları ve sevkiyat kolileri', 'name' => 'Merkez Depo', 'meta' => 'Raf B-12 • Hazır'],
                ],
                'stages' => [
                    ['label' => 'Kesim & Dikim Bandı', 'pct' => 'w-[86%]', 'val' => '%86'],
                    ['label' => 'Ütü, Paket & Çeki', 'pct' => 'w-[68%]', 'val' => '%68'],
                ],
                'feed_title' => 'Aktif Emirler',
                'rows' => [
                    ['title' => 'İş Emri #2045', 'meta' => 'Montaj • %75', 'val' => '124.500 ₺', 'accent' => true],
                    ['title' => 'Fason #118', 'meta' => 'S / M / L / XL', 'val' => '4.800 Adet', 'accent' => false],
                    ['title' => 'Çeki #044', 'meta' => '32 Koli • Onaylı', 'val' => 'Sevk Hazır', 'accent' => false],
                ],
                'url' => route('product.show', 'uretim'),
            ],
            [
                'nav' => 'E-Dönüşüm',
                'top_title' => 'GİB E-Dönüşüm Merkezi',
                'top_badge' => 'Mali Mühür & E-İmza',
                'footer_label' => 'Resmi Saklama',
                'footer_value' => 'TÜBİTAK Kamu SM Uyumlu',
                'eyebrow' => 'Dijital Mevzuat',
                'title' => 'E-Fatura, E-Arşiv & Mali Mühür',
                'visual_type' => 'edonusum_photo',
                'chart_title' => 'Aktif GİB Modülleri',
                'chart_badge' => '10 Yıl Arşiv',
                'logo' => 'images/mali-muhur-logo.png',
                'logo_alt' => 'TÜBİTAK Kamu SM Mali Mühür Logosu',
                'statuses' => [
                    ['name' => 'E-Fatura & Arşiv', 'state' => 'GİB Doğrudan Onay'],
                    ['name' => 'E-İrsaliye', 'state' => 'QR Kodlu & Beratlı'],
                    ['name' => 'E-Mutabakat', 'state' => 'BA/BS Toplu Onay'],
                ],
                'feed_title' => 'Belge Durumları',
                'rows' => [
                    ['title' => 'GİB E-Fatura', 'meta' => 'Cariye İşlendi', 'val' => 'İletildi', 'accent' => true],
                    ['title' => 'E-Defter Beratı', 'meta' => 'Mühür İmzalı', 'val' => 'Arşivlendi', 'accent' => false],
                    ['title' => 'E-Mutabakat', 'meta' => 'BA/BS Onaylı', 'val' => '%100 Uyum', 'accent' => false],
                ],
                'url' => route('edonusum.index'),
            ],
        ];
    @endphp

    {{-- 1. Bölüm: Sola Hizalı Asimetrik Hero ve Çoklu Cihaz Vitrini --}}
    <section class="relative overflow-hidden pt-10 pb-16 sm:pt-14 sm:pb-24">
        <div class="pointer-events-none absolute inset-x-0 -top-24 h-[520px] bg-[radial-gradient(ellipse_65%_50%_at_30%_0%,rgba(34,141,205,0.09),transparent_70%)]" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                {{-- Sol Sütun: Başlık, Açıklama ve Aksiyonlar --}}
                <div class="lg:col-span-5 text-left">
                    <h1 class="display-hero font-extrabold text-ink hero-stagger">
                        İşletmenizin tüm ritmi tek platformda.
                    </h1>
                    <p class="mt-5 text-base sm:text-lg text-ink-secondary max-w-xl leading-relaxed hero-stagger">
                        ATİA Yazılım; ön muhasebe, hızlı satış, adisyon, üretim ve e-dönüşüm süreçlerinizi tek sade ekosistemde birleştirir.
                    </p>
                    <div class="mt-8 flex flex-wrap items-center gap-4 hero-stagger">
                        <a href="{{ route('demo') }}" class="touch-target inline-flex items-center justify-center rounded-full bg-atia-600 px-7 py-3.5 text-base font-semibold text-white shadow-lg shadow-slate-900/12 hover:bg-atia-700 hover:-translate-y-0.5 active:scale-[0.98] transition-all">
                            Ücretsiz Demo Talep Et
                        </a>
                        <a href="#urunler" class="touch-target inline-flex items-center justify-center rounded-full border border-surface-border bg-surface-card px-6 py-3.5 text-sm font-semibold text-ink hover:border-atia-500 hover:bg-atia-100/70 transition-colors">
                            Modülleri İncele
                        </a>
                    </div>
                </div>

                {{-- Sağ Sütun: Odaklı Ürün Vitrini (Otomatik Sırayla Geçişli) --}}
                <div class="lg:col-span-7 hero-stage-motion">
                    <div data-hero-showcase class="rounded-2xl border border-surface-border bg-surface-card shadow-2xl shadow-slate-900/10 overflow-hidden">
                        <div class="flex items-center justify-between border-b border-surface-border bg-surface-soft px-5 py-3.5">
                            <span data-hero-top-title class="text-sm font-bold text-ink">
                                {{ $heroSlides[0]['top_title'] }}
                            </span>
                            <span data-hero-top-badge class="rounded-full bg-atia-100 border border-atia-200 px-3 py-0.5 text-xs font-semibold text-atia-700">
                                {{ $heroSlides[0]['top_badge'] }}
                            </span>
                        </div>

                        <div class="grid grid-cols-12 bg-surface-card">
                            {{-- Kenar Çubuğu --}}
                            <div class="hidden sm:flex col-span-4 lg:col-span-3 flex-col justify-between border-r border-surface-border bg-surface-soft p-3.5">
                                <div class="space-y-1" role="tablist" aria-label="Vitrin Modül Geçişi">
                                    <div class="px-3 pb-2 text-xs font-bold text-ink-secondary">Modüller</div>
                                    @foreach($heroSlides as $sIdx => $slide)
                                        @php $isFirstSlide = $sIdx === 0; @endphp
                                        <button type="button"
                                            role="tab"
                                            aria-selected="{{ $isFirstSlide ? 'true' : 'false' }}"
                                            data-hero-tab="{{ $sIdx }}"
                                            data-top-title="{{ $slide['top_title'] }}"
                                            data-top-badge="{{ $slide['top_badge'] }}"
                                            data-footer-label="{{ $slide['footer_label'] }}"
                                            data-footer-value="{{ $slide['footer_value'] }}"
                                            class="w-full text-left flex items-center rounded-xl px-3 py-2 text-sm transition-colors cursor-pointer {{ $isFirstSlide ? 'bg-atia-100 text-atia-700 font-semibold' : 'text-ink-secondary font-medium hover:bg-atia-100 hover:text-ink' }}">
                                            <span>{{ $slide['nav'] }}</span>
                                        </button>
                                    @endforeach
                                </div>

                                <div class="mt-5 pt-3 border-t border-surface-border">
                                    <div data-hero-footer-label class="text-xs text-ink-secondary">{{ $heroSlides[0]['footer_label'] }}</div>
                                    <div data-hero-footer-value class="mt-1 text-xs font-semibold text-ink">{{ $heroSlides[0]['footer_value'] }}</div>
                                </div>
                            </div>

                            {{-- Ana Çalışma Alanı --}}
                            <div class="col-span-12 sm:col-span-8 lg:col-span-9 p-5">
                                @foreach($heroSlides as $sIdx => $slide)
                                    @php $isFirstSlide = $sIdx === 0; @endphp
                                    <div data-hero-panel="{{ $sIdx }}" class="{{ $isFirstSlide ? '' : 'hidden' }}">
                                        <div class="flex items-start justify-between gap-3">
                                            <div>
                                                <div class="text-xs font-semibold text-atia-600">{{ $slide['eyebrow'] }}</div>
                                                <div class="text-lg font-extrabold text-ink mt-0.5">{{ $slide['title'] }}</div>
                                            </div>
                                            <a href="{{ $slide['url'] }}" class="shrink-0 text-xs font-bold text-atia-600 hover:text-atia-700 transition-colors">
                                                İncele ›
                                            </a>
                                        </div>

                                        <div class="mt-4 grid grid-cols-1 sm:grid-cols-12 gap-5 border-t border-surface-border pt-4">
                                            {{-- Modüle Özel Görselleştirme --}}
                                            <div class="sm:col-span-7 sm:pr-4 sm:border-r border-surface-border">
                                                <div class="flex items-center justify-between mb-3">
                                                    <span class="text-xs font-semibold text-ink">{{ $slide['chart_title'] }}</span>
                                                    <span class="rounded-full bg-atia-100 px-2.5 py-0.5 text-xs font-semibold text-atia-700">{{ $slide['chart_badge'] }}</span>
                                                </div>

                                                @if($slide['visual_type'] === 'bars')
                                                    <div class="h-28 flex items-end justify-between gap-2 pt-2" aria-hidden="true">
                                                        @php
                                                            $barColors = ['bg-surface-border/75', 'bg-surface-border', 'bg-atia-200', 'bg-atia-300', 'bg-atia-500', 'bg-atia-400', 'bg-atia-600'];
                                                        @endphp
                                                        @foreach($slide['bars'] as $bIdx => $barHeight)
                                                            <div class="hero-bar origin-bottom w-full rounded-t-lg {{ $barColors[$bIdx] ?? 'bg-atia-500' }} {{ $barHeight }}"></div>
                                                        @endforeach
                                                    </div>
                                                    <div class="mt-2 flex justify-between text-[11px] font-semibold text-ink-secondary">
                                                        @foreach($slide['days'] as $dayLabel)
                                                            <span>{{ $dayLabel }}</span>
                                                        @endforeach
                                                    </div>
                                                @elseif($slide['visual_type'] === 'pos_photo')
                                                    <div class="hero-visual-item rounded-xl border border-surface-border bg-surface-soft overflow-hidden">
                                                        <img src="{{ asset($slide['photo']) }}" alt="{{ $slide['photo_alt'] }}" class="h-32 w-full object-cover" loading="lazy" decoding="async" />
                                                    </div>
                                                    <div class="mt-2.5 flex flex-wrap gap-1.5">
                                                        @foreach($slide['chips'] as $chip)
                                                            <span class="hero-visual-item rounded-lg border border-surface-border bg-surface-soft px-2.5 py-1 text-[11px] font-semibold text-ink">{{ $chip }}</span>
                                                        @endforeach
                                                    </div>
                                                @elseif($slide['visual_type'] === 'photo_tables')
                                                    <div class="hero-visual-item rounded-xl border border-surface-border bg-surface-soft overflow-hidden">
                                                        <img src="{{ asset($slide['photo']) }}" alt="{{ $slide['photo_alt'] }}" class="h-24 w-full object-cover" loading="lazy" decoding="async" />
                                                    </div>
                                                    <div class="grid grid-cols-2 gap-2 mt-2.5">
                                                        @foreach($slide['tables'] as $tbl)
                                                            <div class="hero-visual-item rounded-lg border px-2.5 py-1.5 {{ !empty($tbl['active']) ? 'border-atia-300 bg-atia-100/70' : 'border-surface-border bg-surface-soft' }}">
                                                                <div class="flex items-center justify-between gap-1.5">
                                                                    <span class="text-xs font-bold text-ink">{{ $tbl['name'] }}</span>
                                                                    <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ !empty($tbl['active']) ? 'bg-atia-500' : 'bg-surface-border' }}"></span>
                                                                </div>
                                                                <div class="mt-0.5 text-[11px] font-medium {{ !empty($tbl['active']) ? 'text-atia-700' : 'text-ink-secondary' }}">{{ $tbl['state'] }}</div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @elseif($slide['visual_type'] === 'production')
                                                    <div class="grid grid-cols-2 gap-2.5 pt-1">
                                                        @foreach($slide['facilities'] as $fac)
                                                            <div class="hero-visual-item rounded-xl border border-surface-border bg-surface-card overflow-hidden shadow-2xs">
                                                                <img src="{{ asset($fac['image']) }}" alt="{{ $fac['alt'] }}" class="h-24 w-full object-cover" loading="lazy" decoding="async" />
                                                                <div class="px-2.5 py-2 border-t border-surface-border bg-surface-soft">
                                                                    <div class="text-xs font-bold text-ink leading-snug">{{ $fac['name'] }}</div>
                                                                    <div class="mt-0.5 text-[11px] font-medium text-atia-700 leading-snug">{{ $fac['meta'] }}</div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                    <div class="space-y-2 mt-2.5">
                                                        @foreach($slide['stages'] as $stg)
                                                            <div class="hero-visual-item">
                                                                <div class="flex items-center justify-between text-xs mb-1">
                                                                    <span class="font-semibold text-ink">{{ $stg['label'] }}</span>
                                                                    <span class="font-bold text-atia-600 tabular-nums">{{ $stg['val'] }}</span>
                                                                </div>
                                                                <div class="h-1.5 w-full rounded-full bg-surface-soft overflow-hidden">
                                                                    <div class="h-full rounded-full bg-atia-600 {{ $stg['pct'] }}"></div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @elseif($slide['visual_type'] === 'edonusum_photo')
                                                    <div class="hero-visual-item rounded-xl border border-atia-300 bg-atia-100/60 p-2.5 flex items-center gap-3">
                                                        <img src="{{ asset($slide['logo']) }}" alt="{{ $slide['logo_alt'] }}" class="h-12 w-12 rounded-lg bg-white p-1 border border-surface-border object-contain shrink-0" loading="lazy" decoding="async" />
                                                        <div class="min-w-0">
                                                            <div class="text-xs font-extrabold text-ink">Mali Mühür & E-İmza</div>
                                                            <div class="mt-0.5 text-[11px] font-semibold text-atia-700">TÜBİTAK Kamu SM • Token Aktif</div>
                                                        </div>
                                                    </div>
                                                    <div class="space-y-2 mt-2.5">
                                                        @foreach($slide['statuses'] as $st)
                                                            <div class="hero-visual-item rounded-lg border border-surface-border bg-surface-soft px-3 py-1.5 flex items-center justify-between gap-2">
                                                                <span class="text-xs font-bold text-ink">{{ $st['name'] }}</span>
                                                                <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-atia-700">
                                                                    <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-atia-500"></span>
                                                                    <span>{{ $st['state'] }}</span>
                                                                </span>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>

                                            {{-- Son İşlem Hareketleri --}}
                                            <div class="sm:col-span-5">
                                                <div class="text-xs font-semibold text-ink mb-3">{{ $slide['feed_title'] }}</div>
                                                <div class="space-y-2.5">
                                                    @foreach($slide['rows'] as $rIdx => $r)
                                                        <div class="hero-feed-row flex items-center justify-between gap-2 {{ $rIdx < 2 ? 'pb-2 border-b border-surface-border' : '' }}">
                                                            <div class="min-w-0">
                                                                <div class="text-xs font-bold text-ink truncate">{{ $r['title'] }}</div>
                                                                <div class="text-xs text-ink-secondary truncate">{{ $r['meta'] }}</div>
                                                            </div>
                                                            <span class="text-xs font-bold shrink-0 tabular-nums {{ !empty($r['accent']) ? 'text-atia-600' : 'text-ink' }}">{{ $r['val'] }}</span>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Alt Eşlikçi Modül Kartları --}}
                    <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <a href="{{ route('product.show', 'hizli-satis') }}" class="float-pos group rounded-2xl border border-atia-300/60 bg-surface-card px-5 py-4 text-ink shadow-xl shadow-slate-900/10 hover:border-atia-500 transition-colors flex items-center justify-between gap-4">
                            <div>
                                <div class="text-sm font-bold text-ink group-hover:text-atia-600 transition-colors">Hızlı Satış POS</div>
                                <div class="mt-0.5 text-xs text-ink-secondary">ÖKC ve barkodlu terazi uyumu</div>
                            </div>
                            <span class="text-lg font-bold text-ink tabular-nums shrink-0">1.480,00 ₺</span>
                        </a>

                        <a href="{{ route('edonusum.index') }}" class="float-companion group atia-panel px-5 py-4 hover:border-atia-500 transition-colors flex items-center justify-between gap-4">
                            <div>
                                <div class="text-sm font-bold text-ink group-hover:text-atia-600 transition-colors">GİB E-Dönüşüm</div>
                                <div class="mt-0.5 text-xs text-ink-secondary">10 yıl yasal dijital arşiv</div>
                            </div>
                            <span class="text-sm font-bold text-atia-600 shrink-0">E-Fatura ve E-Arşiv</span>
                        </a>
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
                    <h2 class="display-section font-extrabold text-ink">Her departman için kusursuz uyum.</h2>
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
            <div class="rounded-2xl border border-surface-border bg-surface-card p-6 sm:p-10 shadow-xl shadow-slate-900/8 gsap-reveal">
                @foreach($modules as $key => $mod)
                    @php $isFirst = $key === 'on-muhasebe'; @endphp
                    <div data-switch-panel="{{ $key }}" class="{{ $isFirst ? '' : 'hidden' }} grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-6 space-y-5">
                            <h3 class="text-2xl sm:text-3xl font-extrabold text-ink leading-snug">{{ $mod['title'] }}</h3>
                            <p class="text-base text-ink-secondary leading-relaxed">{{ $mod['desc'] }}</p>
                            <ul class="space-y-2.5 pt-1">
                                @foreach($mod['bullets'] as $b)
                                    <li class="flex items-start gap-2.5 text-sm text-ink">
                                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-atia-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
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
                                <span class="rounded-full bg-atia-100 px-3 py-1 text-xs font-semibold text-atia-700">Aktif Modül</span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 border-y border-surface-border py-5">
                                <div>
                                    <div class="text-xs text-ink-secondary">{{ $mod['metric_1_label'] }}</div>
                                    <div class="mt-1 text-base font-bold text-ink">{{ $mod['metric_1_val'] }}</div>
                                </div>
                                <div>
                                    <div class="text-xs text-ink-secondary">{{ $mod['metric_2_label'] }}</div>
                                    <div class="mt-1 text-base font-bold text-atia-600">{{ $mod['metric_2_val'] }}</div>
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

    {{-- 3. Bölüm: Sola Hizalı Kelime Bazlı Slogan Açılışı --}}
    <section class="bg-surface-soft text-ink py-20 sm:py-28 border-y border-surface-border">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <p id="tagline-reveal" class="display-hero font-extrabold max-w-4xl text-left leading-tight tracking-tight text-ink">
                @foreach($taglineWords as $w)
                    <span class="tagline-word inline-block mr-2">{{ $w }}</span>
                @endforeach
            </p>
        </div>
    </section>

    {{-- 4. Bölüm: Etkileşimli İş Akışı Hikayesi --}}
    <section class="bg-surface-canvas py-16 sm:py-24 border-b border-surface-border">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="max-w-2xl mb-12 gsap-reveal">
                <h2 class="display-section font-extrabold text-ink">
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
                                <span class="text-xs font-bold text-atia-600 tabular-nums">{{ $step['hour'] }}</span>
                                <span class="text-xs font-semibold text-ink-secondary">{{ $step['stage'] }}</span>
                            </div>
                            <h3 class="text-lg font-extrabold text-ink">{{ $step['title'] }}</h3>
                            <p class="mt-2 text-sm text-ink-secondary leading-relaxed">{{ $step['desc'] }}</p>
                        </button>
                    @endforeach
                </div>

                <div class="lg:col-span-6 gsap-reveal">
                    <div class="atia-panel p-6 sm:p-8">
                        @foreach($storySteps as $idx => $step)
                            @php $isFirst = $idx === 0; @endphp
                            <div data-story-panel="{{ $idx }}" class="{{ $isFirst ? '' : 'hidden' }}">
                                <div class="pb-5 border-b border-surface-border">
                                    <div class="flex items-center gap-2 text-xs font-bold text-atia-600 tabular-nums">
                                        <span>{{ $step['hour'] }}</span>
                                        <span class="text-ink-secondary font-semibold">{{ $step['stage'] }}</span>
                                    </div>
                                    <div class="mt-1.5 text-xl font-extrabold text-ink">{{ $step['panel_title'] }}</div>
                                </div>
                                <div class="divide-y divide-surface-border/80">
                                    @foreach($step['rows'] as $row)
                                        <div data-story-row class="flex items-center justify-between gap-4 py-4">
                                            <span class="text-sm text-ink-secondary">{{ $row['label'] }}</span>
                                            <span class="text-sm font-bold text-ink text-right">{{ $row['value'] }}</span>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="pt-4 border-t border-surface-border flex items-center justify-between text-sm">
                                    <span class="text-ink-secondary">Tüm şubelerde anlık senkronizasyon</span>
                                    <a href="{{ route('product.show', 'on-muhasebe') }}" class="font-semibold text-atia-600 hover:text-atia-700 transition-colors">Modülleri İncele</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Kompakt Modül ve Çözüm Ekosistemi Şeridi --}}
            <div class="mt-12 sm:mt-14 pt-8 border-t border-surface-border/80">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-5">
                    <div>
                        <p class="text-xs font-bold tracking-wide text-atia-600">Çözüm Ekosistemi</p>
                        <h3 class="mt-0.5 text-base sm:text-lg font-extrabold text-ink">Tüm Modül ve Donanım Çözümlerimiz</h3>
                    </div>
                    <p class="text-xs text-ink-secondary">İlgili modül sayfasına tek tıkla geçin.</p>
                </div>

                <nav aria-label="Yazılım ve Donanım Modülleri">
                    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-3">
                        @foreach($ecosystemTiles as $tile)
                            <a href="{{ $tile['url'] }}"
                                class="group touch-target rounded-2xl border border-surface-border bg-surface-card px-2.5 py-3.5 flex flex-col items-center justify-center gap-2 text-center shadow-xs hover:border-atia-500 hover:-translate-y-0.5 transition-all">
                                <span style="background-color: {{ $tile['badge_bg'] }};" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-white shadow-xs ring-1 ring-black/5 group-hover:scale-105 transition-transform">
                                @switch($tile['icon'])
                                    @case('muhasebe')
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.65" aria-hidden="true">
                                            <rect x="4" y="3.5" width="11" height="17" rx="2" />
                                            <path stroke-linecap="round" d="M7 7.5h5M7 11.5h1.5M10.5 11.5H12M7 14.5h1.5M10.5 14.5H12M7 17.5h1.5M10.5 17.5H12" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M18.5 5v12.5l1.5 2.5 1.5-2.5V5a1.5 1.5 0 00-3 0z" />
                                        </svg>
                                        @break
                                    @case('hizli-satis')
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.65" aria-hidden="true">
                                            <rect x="4" y="5" width="11.5" height="15" rx="2" />
                                            <path stroke-linecap="round" d="M7 8.5h5.5M7 12.5h1.5M10 12.5h1.5M7 15.5h1.5M10 15.5h1.5" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.5 9.5H20a1.5 1.5 0 011.5 1.5v5a1.5 1.5 0 01-1.5 1.5h-4.5" />
                                        </svg>
                                        @break
                                    @case('restoran')
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.65" aria-hidden="true">
                                            <circle cx="12" cy="12" r="5" />
                                            <circle cx="12" cy="12" r="2.75" />
                                            <path stroke-linecap="round" d="M4.5 5v5.5a1.5 1.5 0 001.5 1.5v7M3.5 5v3.5M5.5 5v3.5M19.5 5v14M19.5 5c1.2 1.2 1.2 4.5 0 5.5" />
                                        </svg>
                                        @break
                                    @case('teknik-servis')
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.65" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z" />
                                        </svg>
                                        @break
                                    @case('caller-id')
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.65" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6.5C4 14 10 20 17.5 20h1.2a1.8 1.8 0 001.8-1.8v-2a1.2 1.2 0 00-.9-1.15l-3.1-.78a1.2 1.2 0 00-1.25.43l-.8.95a10 10 0 01-5.1-5.1l.95-.8a1.2 1.2 0 00.43-1.25L9 5.9A1.2 1.2 0 007.85 5H5.8A1.8 1.8 0 004 6.8z" />
                                            <circle cx="17" cy="7" r="4" />
                                            <path stroke-linecap="round" d="M15.8 5.6v2.8M17.6 5.6h.6a1.1 1.1 0 010 2.8h-.6V5.6z" />
                                        </svg>
                                        @break
                                    @case('uretim')
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.65" aria-hidden="true">
                                            <rect x="3" y="15" width="18" height="4" rx="2" />
                                            <path stroke-linecap="round" d="M7 17h.01M12 17h.01M17 17h.01" />
                                            <rect x="5" y="10" width="6" height="5" rx="1" />
                                            <circle cx="16" cy="7" r="2" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 15v-3.5a2 2 0 012-2h2a2 2 0 012 2V15" />
                                        </svg>
                                        @break
                                    @case('tekstil')
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.65" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 5h5l1 14H5L6 5z" />
                                            <path stroke-linecap="round" d="M4.5 5h8M4 19h9M6 9l5.5 2M5.8 13l5.7 2" />
                                            <circle cx="16" cy="17.5" r="1.5" />
                                            <circle cx="20" cy="17.5" r="1.5" />
                                            <path stroke-linecap="round" d="M16.8 16.2L20.5 6M19.2 16.2L15.5 6" />
                                        </svg>
                                        @break
                                    @case('barkod')
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.65" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6.5l8 2.5a1.5 1.5 0 011 1.4v2a1.5 1.5 0 01-1.5 1.5h-2.5l-1.5 5.5H11l1.2-6-3.2-.8 1.5-6.1z" />
                                            <path stroke-linecap="round" d="M4 13v5M6.5 13v5M9 14v4" />
                                        </svg>
                                        @break
                                @endswitch
                            </span>
                            <span class="text-xs font-bold text-ink leading-tight">{{ $tile['label'] }}</span>
                        </a>
                    @endforeach
                </div>
            </nav>
            </div>
        </div>
    </section>

    {{-- 5. Bölüm: Sıkça Sorulan Sorular (SEO ve Bilgi Bankası) --}}
    <x-faq-section :faqs="\App\Data\Catalog::homeFaqs()" section-class="bg-surface-canvas border-b border-surface-border py-14 sm:py-16" />

    {{-- 6. Bölüm: Asimetrik Kapanış Bandı --}}
    <section class="bg-surface-bright py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 gsap-reveal">
            <div class="atia-panel p-8 sm:p-12 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-8 text-left">
                    <h2 class="display-section font-extrabold text-ink">
                        İşletmenizi ATİA ile tanıştırmaya hazır mısınız?
                    </h2>
                    <p class="mt-3 text-base sm:text-lg text-ink-secondary max-w-[54ch] leading-relaxed">
                        Çorlu, Tekirdağ, Trakya ve İstanbul başta olmak üzere Türkiye genelindeki ekibimiz, işletmenizin ihtiyaçlarına özel canlı demo ve yerinde kurulum için hazır.
                    </p>
                </div>
                <div class="lg:col-span-4 flex lg:justify-end">
                    <a href="{{ route('demo') }}" class="touch-target inline-flex items-center justify-center rounded-full bg-atia-600 px-8 py-4 text-base font-semibold text-white shadow-lg shadow-slate-900/12 hover:bg-atia-700 transition-all">
                        Ücretsiz Demo Talep Et
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

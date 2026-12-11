@extends('layouts.app')

@php
    $slug = $page['slug'];
    $pageType = match ($slug) {
        'hakkimizda' => 'AboutPage',
        'iletisim' => 'ContactPage',
        default => 'WebPage',
    };

    $corpSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => $pageType,
                'name' => $page['title'] . ' | ATIA Yazılım',
                'description' => $page['subtitle'] . ' Çorlu, Tekirdağ, İstanbul ve Türkiye geneli hizmet.',
                'url' => route('page.' . $slug),
                'about' => ['@id' => url('/') . '#business'],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Ana Sayfa', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $page['title'], 'item' => route('page.' . $slug)],
                ],
            ],
        ],
    ];
@endphp

@section('title', $page['title'] . ' — Çorlu, Tekirdağ, İstanbul | ATIA Yazılım')
@section('meta_description', $page['subtitle'] . ' Çorlu, Tekirdağ, İstanbul ve Türkiye geneli destek.')
@section('meta_keywords', mb_strtolower($page['title']) . ', atia yazılım, aksiyon bilişim çorlu, tekirdağ yazılım firması, istanbul ön muhasebe, mali mühür destek')

@push('structured_data')
    <script type="application/ld+json">{!! json_encode($corpSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')
    @php
        $company = \App\Data\Catalog::COMPANY;
        $slug = $page['slug'];
    @endphp

    <section class="bg-gradient-to-b from-[#cbd5e0] to-surface-canvas pt-10 pb-12 sm:pt-16 sm:pb-16 border-b border-surface-border">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <nav class="mb-5 flex items-center gap-2 text-xs font-medium text-ink-secondary" aria-label="Sayfa Yolu">
                <a href="{{ route('home') }}" class="hover:text-atia-600 transition-colors">Ana Sayfa</a>
                <span aria-hidden="true">/</span>
                <span class="text-ink font-semibold">{{ $page['title'] }}</span>
            </nav>
            <h1 class="display-hero text-ink max-w-3xl">{{ $page['title'] }}</h1>
            <p class="mt-3 text-base sm:text-lg text-ink-secondary max-w-2xl leading-relaxed">{{ $page['subtitle'] }}</p>
        </div>
    </section>

    <section class="py-12 sm:py-16 bg-surface-canvas">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            @if($slug === 'hakkimizda')
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                    <div class="lg:col-span-7 max-w-[65ch] space-y-5 text-base text-ink-secondary leading-relaxed">
                        <p>
                            <strong class="text-ink">ATIA Yazılım</strong>, 2003 yılından bu yana {{ $company['legal_name'] }} bünyesinde ticari yazılım, barkod otomasyonu, üretim takibi ve e-dönüşüm çözümleri geliştiren teknoloji firmasıdır.
                        </p>
                        <p>
                            Çorlu/Tekirdağ merkezli ekibimizle Çerkezköy, Ergene, Kapaklı, Trakya ve İstanbul başta olmak üzere Türkiye genelindeki KOBİ'lere, perakende mağazalarına, restoranlara, teknik servislere ve tekstil üreticilerine saha gerçeklerine uygun, hızlı ve uzun ömürlü yazılımlar sunuyoruz.
                        </p>
                        <p>
                            Satış sonrası teknik destek, donanım kurulumu ve mevzuat güncellemelerinde işletmelerin tek muhatapla çözüm üretmesini hedefliyoruz.
                        </p>
                    </div>
                    <div class="lg:col-span-5">
                        <x-contact-panel title="Kurumsal Bilgiler" badge="2003'ten Bugüne" :show-legal-name="true" />
                    </div>
                </div>

            @elseif($slug === 'atia-bayisi-olun')
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                    <div class="lg:col-span-6 space-y-4">
                        <h2 class="text-2xl font-bold text-ink">Bölgenizde ATIA Çözüm Ortağı Olun</h2>
                        <p class="text-base text-ink-secondary leading-relaxed">
                            Bilgisayar, barkod donanımı, yazarkasa POS veya muhasebe danışmanlığı alanında faaliyet gösteriyorsanız ATIA bayilik ağına katılarak müşterilerinize anahtar teslim ticari yazılım ve e-dönüşüm hizmeti sunabilirsiniz.
                        </p>
                        <ul class="space-y-3 pt-2 text-sm sm:text-base text-ink">
                            <li class="flex items-start gap-2.5">
                                <span class="mt-1.5 h-2 w-2 rounded-full bg-atia-600 shrink-0"></span>
                                <span>Yüksek bayi kar marjı ve yenileme gelir modeli</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="mt-1.5 h-2 w-2 rounded-full bg-atia-600 shrink-0"></span>
                                <span>Merkez teknik destek ve kurulum eğitimi</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="mt-1.5 h-2 w-2 rounded-full bg-atia-600 shrink-0"></span>
                                <span>E-Fatura, E-Arşiv ve donanım tedariğinde özel fiyatlandırma</span>
                            </li>
                        </ul>
                    </div>
                    <div class="lg:col-span-6">
                        <div class="atia-panel overflow-hidden">
                            <div class="flex items-center justify-between border-b border-surface-border px-6 py-4">
                                <h3 class="text-lg font-bold text-ink">Bayilik Başvurusu</h3>
                                <span class="rounded-full bg-atia-100 px-3 py-1 text-xs font-semibold text-atia-700">Çözüm Ortağı</span>
                            </div>
                            <div class="p-6 sm:p-7">
                                <p class="text-sm text-ink-secondary leading-relaxed">Doğrudan <a href="{{ $company['phone_href'] }}" class="font-semibold text-atia-600 hover:text-atia-700 tabular-nums">{{ $company['phone_display'] }}</a> numaralı hattımızdan veya iletişim formumuzdan bayilik görüşmesi talep edebilirsiniz.</p>
                                <a href="{{ route('page.iletisim') }}" class="mt-5 touch-target inline-flex items-center justify-center rounded-full bg-atia-600 px-6 py-3 text-sm font-semibold text-white hover:bg-atia-700 transition-colors">
                                    Başvuru Formuna Git
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            @elseif($slug === 'banka-hesaplarimiz')
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    <div class="lg:col-span-7">
                        <div class="atia-panel overflow-hidden">
                            <div class="flex items-center justify-between border-b border-surface-border px-6 py-4">
                                <h2 class="text-lg font-bold text-ink">Resmi Hesap ve Ödeme Bilgileri</h2>
                                <span class="rounded-full bg-atia-100 px-3 py-1 text-xs font-semibold text-atia-700">Havale / EFT</span>
                            </div>
                            <div class="divide-y divide-surface-border/80">
                                <div class="px-6 py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div>
                                        <div class="text-xs font-semibold text-ink-secondary">Hesap Sahibi Unvanı</div>
                                        <p class="mt-1 text-base font-semibold text-atia-600">{{ $company['legal_name'] }}</p>
                                    </div>
                                    <button type="button"
                                        data-copy-text="{{ $company['legal_name'] }}"
                                        class="touch-target shrink-0 inline-flex items-center justify-center rounded-full border border-surface-border bg-surface-canvas px-4 py-2 text-xs font-semibold text-ink hover:border-atia-500 hover:bg-atia-100/70 transition-colors cursor-pointer">
                                        Unvanı Kopyala
                                    </button>
                                </div>
                                <div class="px-6 py-5">
                                    <div class="text-xs font-semibold text-ink-secondary">Ödeme Açıklaması ve IBAN Teyidi</div>
                                    <p class="mt-1.5 max-w-[62ch] text-sm text-ink-secondary leading-relaxed">
                                        Havale ve EFT işlemlerinizde açıklama bölümüne firma unvanınızı ve fatura numaranızı belirtmeniz muhasebe eşleştirmesini hızlandırır. Güncel banka IBAN paylaşımı ve ödeme teyidi için sağdaki finans iletişim kanallarımızdan ekibimize ulaşabilirsiniz.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="lg:col-span-5">
                        <x-contact-panel title="Finans ve Teyit Hattı" badge="Mesai İçi Aktif" />
                    </div>
                </div>

            @elseif($slug === 'aydinlatma-metni')
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                    <div class="lg:col-span-7 max-w-[68ch] space-y-6 text-sm sm:text-base text-ink-secondary leading-relaxed">
                        <div class="atia-panel overflow-hidden">
                            <div class="flex items-center justify-between border-b border-surface-border px-6 py-4">
                                <span class="text-sm font-bold text-ink">6698 Sayılı KVKK Aydınlatma Metni</span>
                                <span class="rounded-full bg-atia-100 px-3 py-1 text-xs font-semibold text-atia-700">2026 Güncel Sürüm</span>
                            </div>
                            <div class="p-6 text-sm text-ink-secondary leading-relaxed">
                                <p class="max-w-[60ch]">
                                    İşbu aydınlatma metni, <strong class="text-ink">ATIA Yazılım</strong> tarafından 6698 sayılı Kişisel Verilerin Korunması Kanunu'nun 10. maddesi ve Aydınlatma Yükümlülüğünün Yerine Getirilmesinde Uyulacak Usul ve Esaslar Hakkında Tebliğ ile Kanun'un 2024–2026 güncel değişiklikleri çerçevesinde ilgili kişileri bilgilendirmek amacıyla hazırlanmıştır.
                                </p>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <h2 class="text-lg font-bold text-ink">1. Veri Sorumlusu ve İşlenen Veri Kategorileri</h2>
                            <p>
                                Web sitemizdeki iletişim ve demo formları aracılığıyla iletilen ad-soyad (kimlik), telefon numarası ve e-posta adresi (iletişim), firma bilgisi ve talep notu (müşteri işlem) ile bağlantı zaman damgası (işlem güvenliği) verileri yalnızca ilgili talep kapsamında işlenmektedir.
                            </p>
                        </div>

                        <div class="space-y-3">
                            <h2 class="text-lg font-bold text-ink">2. İşleme Amaçları ve Hukuki Sebepler</h2>
                            <p>
                                Kişisel verileriniz; ticari yazılım ve e-dönüşüm ürünlerine ilişkin demo sunumu planlanması, teknik destek sağlanması, teklif/sözleşme süreçlerinin yürütülmesi ve bilgi güvenliği kayıtlarının tutulması amaçlarıyla KVKK madde 5/2 (c) sözleşmenin kurulması ve ifası, (ç) hukuki yükümlülük ve (f) meşru menfaat hukuki sebeplerine dayanılarak işlenir.
                            </p>
                        </div>

                        <div class="space-y-3">
                            <h2 class="text-lg font-bold text-ink">3. Veri Aktarımı ve 2026 Yurt Dışı Güvenceleri</h2>
                            <p>
                                Kişisel verileriniz yasal düzenlemeler gereği yetkili kamu kurum ve kuruluşları dışında üçüncü kişilere aktarılmaz. Altyapı veya hizmet sağlayıcılarla yurt dışına aktarım gerekmesi halinde KVKK madde 9 kapsamındaki güncel yeterlilik kararları, standart sözleşme mekanizmaları veya açık rıza güvenceleri uygulanır.
                            </p>
                        </div>

                        <div class="space-y-3">
                            <h2 class="text-lg font-bold text-ink">4. Saklama Süresi ve İmha</h2>
                            <p>
                                Verileriniz talep ve sözleşme ilişkisinin gerektirdiği süre ile Türk Ticaret Kanunu ve Vergi Usul Kanunu kapsamındaki yasal zamanaşımı süreleri boyunca muhafaza edilir; amacın ortadan kalkmasını takip eden ilk periyodik imha döneminde silinir, yok edilir veya anonim hale getirilir.
                            </p>
                        </div>

                        <div class="space-y-3">
                            <h2 class="text-lg font-bold text-ink">5. İlgili Kişinin KVKK Madde 11 Hakları</h2>
                            <p>
                                Kişisel verilerinizin işlenip işlenmediğini öğrenme, bilgi talep etme, amacına uygun kullanılıp kullanılmadığını sorgulama, eksik veya yanlış işlenen verilerin düzeltilmesini ve şartlar dahilinde silinmesini isteme haklarınıza ilişkin başvurularınızı <a href="mailto:{{ $company['email'] }}" class="font-semibold text-atia-600 hover:text-atia-700 transition-colors">{{ $company['email'] }}</a> adresine yazılı olarak veya Veri Sorumlusuna Başvuru Usul ve Esasları Hakkında Tebliğ uyarınca iletebilirsiniz.
                            </p>
                        </div>
                    </div>

                    <div class="lg:col-span-5">
                        <x-contact-panel title="KVKK Başvuru Kanalları" badge="2026 Yürürlük" />
                    </div>
                </div>

            @elseif($slug === 'kariyer')
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="atia-card p-6 flex flex-col justify-between">
                        <div>
                            <h2 class="text-lg font-bold text-ink">Yazılım ve Teknik Destek Uzmanı</h2>
                            <p class="mt-2.5 text-sm text-ink-secondary leading-relaxed">Ön muhasebe, SQL veri tabanı ve e-fatura süreçlerinde müşterilerimize telefon/uzak masaüstü desteği verecek ekip arkadaşları arıyoruz.</p>
                        </div>
                        <span class="mt-5 text-xs font-semibold text-atia-600">Çorlu Merkez • Tam Zamanlı</span>
                    </div>
                    <div class="atia-card p-6 flex flex-col justify-between">
                        <div>
                            <h2 class="text-lg font-bold text-ink">Saha Satış ve Kurulum Uzmanı</h2>
                            <p class="mt-2.5 text-sm text-ink-secondary leading-relaxed">Perakende, restoran ve üretim işletmelerine ürün demosu sunacak ve donanım kurulumlarını gerçekleştirecek adaylar.</p>
                        </div>
                        <span class="mt-5 text-xs font-semibold text-atia-600">Saha Operasyonu • Tam Zamanlı</span>
                    </div>
                    <div class="atia-panel overflow-hidden flex flex-col justify-between">
                        <div class="border-b border-surface-border px-6 py-4 flex items-center justify-between">
                            <h3 class="text-base font-bold text-ink">Başvuru Gönderin</h3>
                            <span class="rounded-full bg-atia-100 px-3 py-1 text-xs font-semibold text-atia-700">Açık Pozisyonlar</span>
                        </div>
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <p class="text-sm text-ink-secondary leading-relaxed">
                                Özgeçmişinizi konu başlığında pozisyon adı belirterek doğrudan insan kaynakları adresimize gönderebilirsiniz.
                            </p>
                            <a href="mailto:{{ $company['email'] }}" class="mt-5 touch-target inline-flex items-center justify-center rounded-full bg-atia-600 px-5 py-3 text-sm font-semibold text-white hover:bg-atia-700 transition-colors">
                                {{ $company['email'] }}
                            </a>
                        </div>
                    </div>
                </div>

            @elseif($slug === 'dokumantasyon')
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                    <div class="lg:col-span-7">
                        @php
                            $faqs = [
                                ['q' => 'ATIA Ön Muhasebe verilerim E-Fatura ile nasıl eşleşir?', 'a' => 'Gelen ve giden faturalarınız vergi numarası ve stok koduna göre otomatik eşleştirilir. Tek onayla cari ve stok kartlarınıza işlenir.'],
                                ['q' => 'İnternet kesildiğinde Hızlı Satış kasam çalışmaya devam eder mi?', 'a' => 'Evet. Hızlı Satış modülü yerel veritabanıyla kesintisiz çalışır; internet geri geldiğinde satış hareketleri merkeze otomatik aktarılır.'],
                                ['q' => 'Çoklu şube veya depo takibi yapabilir miyim?', 'a' => 'Evet. Merkez ve şubeler arasındaki stok transferlerini, şube bazlı kasa ve ciro raporlarını tek panelden izleyebilirsiniz.'],
                                ['q' => 'Kurulum ve kullanıcı eğitimi nasıl sağlanıyor?', 'a' => 'Lisans aktivasyonu sonrasında uzak bağlantı veya yerinde kurulum ile veritabanı ayarlarınız yapılır ve ekibinize kullanım eğitimi verilir.'],
                            ];
                        @endphp
                        <div class="atia-panel overflow-hidden divide-y divide-surface-border">
                            @foreach($faqs as $idx => $faq)
                                <div>
                                    <button type="button" data-faq-btn="faq-{{ $idx }}" aria-expanded="false" class="atia-panel-row touch-target flex w-full items-center justify-between gap-4 px-6 py-4.5 text-left text-base font-semibold text-ink cursor-pointer">
                                        <span>{{ $faq['q'] }}</span>
                                        <span data-faq-icon class="text-xl font-normal text-atia-600 transition-transform shrink-0">+</span>
                                    </button>
                                    <div id="faq-{{ $idx }}" class="hidden border-t border-surface-border/60 bg-surface-soft/50 px-6 py-4 text-sm text-ink-secondary leading-relaxed">
                                        {{ $faq['a'] }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="lg:col-span-5">
                        <x-contact-panel title="Teknik Destek Hattı" badge="Uzaktan Destek" />
                    </div>
                </div>

            @elseif($slug === 'indirmeler')
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    <div class="atia-card p-6 flex flex-col justify-between">
                        <div>
                            <div class="text-xs font-semibold text-atia-600">Windows 10 / 11 • Anında Destek</div>
                            <h2 class="mt-1.5 text-lg font-bold text-ink">Uzak Destek Bağlantı Aracı</h2>
                            <p class="mt-2 text-sm text-ink-secondary leading-relaxed">Teknik destek ekibimizin bilgisayarınıza güvenli bağlantı kurabilmesi için kullandığımız oturum destek istemcisi.</p>
                        </div>
                        <a href="{{ $company['phone_href'] }}" class="mt-5 touch-target inline-flex items-center justify-center rounded-xl bg-atia-100 px-4 py-2.5 text-sm font-semibold text-atia-700 hover:bg-atia-200 transition-colors">
                            Destek Hattı: {{ $company['phone_display'] }}
                        </a>
                    </div>
                    <div class="atia-card p-6 flex flex-col justify-between">
                        <div>
                            <div class="text-xs font-semibold text-atia-600">Lisanslı Kullanıcılar • Sürüm Doğrulama</div>
                            <h2 class="mt-1.5 text-lg font-bold text-ink">ATIA Güncel Kurulum Paketi</h2>
                            <p class="mt-2 text-sm text-ink-secondary leading-relaxed">Mevcut lisanslı işletmeler için veritabanı, barkod okuyucu ve terazi sürücülerini içeren güncel paket.</p>
                        </div>
                        <a href="{{ route('page.iletisim') }}" class="mt-5 touch-target inline-flex items-center justify-center rounded-xl border border-surface-border bg-surface-canvas px-4 py-2.5 text-sm font-semibold text-ink hover:bg-atia-100 transition-colors">
                            Lisans Güncelleme Talebi
                        </a>
                    </div>
                    <div class="atia-card p-6 flex flex-col justify-between">
                        <div>
                            <div class="text-xs font-semibold text-atia-600">GİB E-Fatura • USB Token / Akıllı Kart</div>
                            <h2 class="mt-1.5 text-lg font-bold text-ink">E-İmza & Mali Mühür Sürücüleri</h2>
                            <p class="mt-2 text-sm text-ink-secondary leading-relaxed">USB token ve akıllı kart okuyucu kurulum adımları ile sürücü doğrulaması için kurulum rehberine göz atın.</p>
                        </div>
                        <a href="{{ route('edonusum.show', 'mali-muhur') }}" class="mt-5 touch-target inline-flex items-center justify-center rounded-xl border border-surface-border bg-surface-canvas px-4 py-2.5 text-sm font-semibold text-ink hover:bg-atia-100 transition-colors">
                            Mali Mühür Kurulum Rehberi
                        </a>
                    </div>
                </div>

            @elseif($slug === 'iletisim')
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                    <div class="lg:col-span-5">
                        <x-contact-panel title="İletişim Kanalları" badge="Hızlı Ulaşım" />
                    </div>

                    <div class="lg:col-span-7">
                        <div class="atia-panel p-6 sm:p-8">
                            @if(session('contact_success'))
                                <div class="mb-6 rounded-xl border border-atia-500/40 bg-atia-100 p-4 text-sm font-medium text-ink" role="status">
                                    {{ session('contact_success') }}
                                </div>
                            @endif

                            @if($errors->any())
                                <div class="mb-6 rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-900" role="alert">
                                    <ul class="list-disc pl-5 space-y-1">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('contact.submit') }}" class="space-y-4">
                                @csrf
                                <div class="hidden" aria-hidden="true">
                                    <label for="contact_website_url">Web Sitesi</label>
                                    <input type="text" id="contact_website_url" name="website_url" value="" tabindex="-1" autocomplete="off">
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="c_name" class="block text-sm font-semibold text-ink">Ad Soyad *</label>
                                        <input type="text" id="c_name" name="full_name" value="{{ old('full_name') }}" required
                                            aria-invalid="{{ $errors->has('full_name') ? 'true' : 'false' }}"
                                            class="mt-1.5 block w-full rounded-xl border {{ $errors->has('full_name') ? 'border-red-500 bg-red-50/40' : 'border-surface-border bg-[#dce2e8]' }} px-4 py-3 text-sm text-ink placeholder:text-ink-secondary/85 focus:border-atia-600 focus:bg-surface-card focus:outline-none"
                                            placeholder="Örn. Ahmet Yılmaz">
                                        @error('full_name')
                                            <p class="mt-1 text-xs font-medium text-red-700" role="alert">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <x-phone-input id="c_phone" label="Telefon *" />
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="c_email" class="block text-sm font-semibold text-ink">E-Posta</label>
                                        <input type="email" id="c_email" name="email" value="{{ old('email') }}"
                                            aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                                            class="mt-1.5 block w-full rounded-xl border {{ $errors->has('email') ? 'border-red-500 bg-red-50/40' : 'border-surface-border bg-[#dce2e8]' }} px-4 py-3 text-sm text-ink placeholder:text-ink-secondary/85 focus:border-atia-600 focus:bg-surface-card focus:outline-none"
                                            placeholder="adiniz@firma.com">
                                        @error('email')
                                            <p class="mt-1 text-xs font-medium text-red-700" role="alert">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="c_subject" class="block text-sm font-semibold text-ink">Konu *</label>
                                        <input type="text" id="c_subject" name="subject" value="{{ old('subject') }}" required
                                            aria-invalid="{{ $errors->has('subject') ? 'true' : 'false' }}"
                                            class="mt-1.5 block w-full rounded-xl border {{ $errors->has('subject') ? 'border-red-500 bg-red-50/40' : 'border-surface-border bg-[#dce2e8]' }} px-4 py-3 text-sm text-ink placeholder:text-ink-secondary/85 focus:border-atia-600 focus:bg-surface-card focus:outline-none"
                                            placeholder="Satış, destek, bayilik...">
                                        @error('subject')
                                            <p class="mt-1 text-xs font-medium text-red-700" role="alert">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                                <div>
                                    <label for="c_message" class="block text-sm font-semibold text-ink">Mesajınız *</label>
                                    <textarea id="c_message" name="message" rows="4" required
                                        aria-invalid="{{ $errors->has('message') ? 'true' : 'false' }}"
                                        class="mt-1.5 block w-full rounded-xl border {{ $errors->has('message') ? 'border-red-500 bg-red-50/40' : 'border-surface-border bg-[#dce2e8]' }} px-4 py-3 text-sm text-ink placeholder:text-ink-secondary/85 focus:border-atia-600 focus:bg-surface-card focus:outline-none"
                                        placeholder="Talebinizi veya sorunuzu kısaca yazın.">{{ old('message') }}</textarea>
                                    @error('message')
                                        <p class="mt-1 text-xs font-medium text-red-700" role="alert">{{ $message }}</p>
                                    @enderror
                                </div>
                                <button type="submit" class="touch-target w-full rounded-full bg-atia-600 px-6 py-3.5 text-base font-semibold text-white hover:bg-atia-700 transition-colors cursor-pointer">
                                    Mesajı Gönder
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

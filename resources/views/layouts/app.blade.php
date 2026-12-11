@php
    use App\Data\Catalog;
    $company = Catalog::COMPANY;
    $navProducts = Catalog::products();
    $navETransform = Catalog::eTransformation();
    $navSolutions = Catalog::solutions();
@endphp
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ATİA Yazılım | Ön Muhasebe, E-Fatura, Mali Mühür ve Hızlı Satış')</title>
    <meta name="description" content="@yield('meta_description', 'Çorlu, Tekirdağ, İstanbul ve Türkiye geneli KOBİ ve işletmeler için Ön Muhasebe, Hızlı Satış POS, Restoran Adisyon, Üretim, Teknik Servis, Mali Mühür ve GİB E-Dönüşüm yazılımları.')">
    @hasSection('meta_keywords')
        <meta name="keywords" content="@yield('meta_keywords')">
    @else
        <meta name="keywords" content="ön muhasebe programı, çorlu ön muhasebe, tekirdağ ön muhasebe, istanbul ön muhasebe, mali mühür, e-fatura, hızlı satış programı, adisyon sistemi, barkod sistemi, atia yazılım">
    @endif
    <meta name="robots" content="@yield('meta_robots', 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1')">
    <meta name="author" content="ATİA Yazılım — Aksiyon Bilişim">
    <link rel="canonical" href="{{ $canonicalUrl ?? url()->current() }}">
    <link rel="alternate" hreflang="tr-TR" href="{{ $canonicalUrl ?? url()->current() }}">
    <link rel="alternate" hreflang="x-default" href="{{ $canonicalUrl ?? url()->current() }}">
    <link rel="sitemap" type="application/xml" title="Site Haritası" href="{{ route('sitemap') }}">
    <link rel="alternate" type="text/plain" title="ATİA Yazılım LLM Özeti" href="{{ url('/llms.txt') }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:locale" content="tr_TR">
    <meta property="og:site_name" content="ATİA Yazılım">
    <meta property="og:title" content="@yield('title', 'ATİA Yazılım | Ön Muhasebe, E-Fatura, Mali Mühür ve Hızlı Satış')">
    <meta property="og:description" content="@yield('meta_description', 'Çorlu, Tekirdağ, İstanbul ve Türkiye geneli KOBİ ve işletmeler için Ön Muhasebe, Hızlı Satış POS, Restoran Adisyon, Üretim, Teknik Servis, Mali Mühür ve GİB E-Dönüşüm yazılımları.')">
    <meta property="og:url" content="{{ $canonicalUrl ?? url()->current() }}">
    <meta property="og:image" content="{{ asset('images/atia-og.png') }}">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="ATİA Yazılım | Ticari Yazılımlar, Mali Mühür ve GİB E-Dönüşüm">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'ATİA Yazılım | Ön Muhasebe, E-Fatura, Mali Mühür ve Hızlı Satış')">
    <meta name="twitter:description" content="@yield('meta_description', 'Çorlu, Tekirdağ, İstanbul ve Türkiye geneli ticari yazılımlar ve GİB e-dönüşüm çözümleri.')">
    <meta name="twitter:image" content="{{ asset('images/atia-og.png') }}">
    <meta name="geo.region" content="TR-59">
    <meta name="geo.placename" content="Çorlu, Tekirdağ">
    <meta name="geo.position" content="{{ $company['geo']['lat'] }};{{ $company['geo']['lng'] }}">
    <meta name="ICBM" content="{{ $company['geo']['lat'] }}, {{ $company['geo']['lng'] }}">
    <meta name="theme-color" content="#d8e0e8">
    <link rel="icon" type="image/png" href="{{ asset('images/atia-icon.png') }}">
    @php
        $areaServedNodes = array_map(
            fn (string $area): array => [
                '@type' => $area === 'Türkiye' ? 'Country' : 'City',
                'name' => $area,
            ],
            $company['service_areas'] ?? ['Çorlu', 'Tekirdağ', 'İstanbul', 'Türkiye']
        );

        $schemaPayload = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => ['LocalBusiness', 'SoftwareCompany'],
                    '@id' => url('/') . '#business',
                    'name' => 'ATİA Yazılım',
                    'alternateName' => ['ATİA Yazılım (Aksiyon Bilişim)', 'Aksiyon Bilişim Çorlu', 'ATİA Soft'],
                    'legalName' => $company['legal_name'],
                    'foundingDate' => '2003',
                    'url' => url('/'),
                    'logo' => asset('images/atia-logo.png'),
                    'image' => asset('images/atia-og.png'),
                    'telephone' => '+90-212-909-4656',
                    'email' => $company['email'],
                    'priceRange' => '₺₺',
                    'hasMap' => $company['maps_url'],
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => 'Şeyh Sinan, Hacı Salih Sk. 8B',
                        'addressLocality' => 'Çorlu',
                        'addressRegion' => 'Tekirdağ',
                        'postalCode' => '59850',
                        'addressCountry' => 'TR',
                    ],
                    'geo' => [
                        '@type' => 'GeoCoordinates',
                        'latitude' => (float) $company['geo']['lat'],
                        'longitude' => (float) $company['geo']['lng'],
                    ],
                    'areaServed' => $areaServedNodes,
                    'knowsAbout' => [
                        'Ön Muhasebe Programı',
                        'Hızlı Satış ve Barkodlu POS Sistemleri',
                        'POS Çözümleri (Paygo ve Hugin ÖKC)',
                        'Restoran Adisyon Otomasyonu',
                        'Üretim ve Maliyet Takip Yazılımı (MRP)',
                        'Teknik Servis Takip Programı',
                        'Tekstil ve Fason Yönetim Programı',
                        'Mali Mühür Başvurusu ve Kurulumu',
                        'GİB E-Fatura, E-Arşiv, E-İrsaliye ve E-Defter',
                        'E-İmza ve KEP (Kayıtlı Elektronik Posta)',
                    ],
                    'openingHoursSpecification' => [
                        [
                            '@type' => 'OpeningHoursSpecification',
                            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                            'opens' => '09:00',
                            'closes' => '18:00',
                        ],
                    ],
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => url('/') . '#website',
                    'url' => url('/'),
                    'name' => 'ATİA Yazılım',
                    'inLanguage' => 'tr-TR',
                    'publisher' => ['@id' => url('/') . '#business'],
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($schemaPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
    @stack('structured_data')
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface-canvas text-ink antialiased selection:bg-atia-200 selection:text-ink">
    {{-- Yüzen Buzlu Cam Hap Gezinme Çubuğu --}}
    <header id="site-header" class="sticky top-3 z-40 px-4 sm:px-6">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 rounded-full border border-surface-border/90 nav-pill-glass px-4 sm:px-6 h-14 sm:h-16 shadow-lg shadow-slate-900/8">
            {{-- Marka Logosu --}}
            <a href="{{ route('home') }}" class="flex items-center shrink-0 py-1" aria-label="ATİA Yazılım Ana Sayfa">
                <img src="{{ asset('images/atia-logo.png') }}" alt="ATİA Yazılım" class="atia-brand-mark h-7 sm:h-8 w-auto">
            </a>

            {{-- Masaüstü Menü --}}
            <nav class="hidden lg:flex items-center gap-1" aria-label="Ana Menü">
                {{-- Ürünler --}}
                <div class="relative" data-dropdown-wrapper>
                    <button type="button"
                        data-dropdown-trigger="menu-urunler"
                        aria-expanded="false"
                        class="touch-target inline-flex items-center gap-1 rounded-full px-3.5 py-2 text-sm font-semibold text-ink-secondary hover:text-ink hover:bg-atia-100/80 transition-colors cursor-pointer">
                        Ürünler
                        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <div id="menu-urunler" class="hidden absolute left-0 top-full mt-3 w-[520px] rounded-2xl border border-surface-border bg-surface-card p-4 shadow-xl shadow-slate-900/10">
                        <div class="grid grid-cols-2 gap-1.5">
                            @foreach($navProducts as $p)
                                <a href="{{ route('product.show', $p['slug']) }}" class="group rounded-xl p-3 hover:bg-atia-100/70 transition-colors">
                                    <div class="text-sm font-semibold text-ink group-hover:text-atia-600">{{ $p['name'] }}</div>
                                    <div class="mt-0.5 text-xs text-ink-secondary line-clamp-2">{{ $p['headline'] }}</div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- E-Dönüşüm --}}
                <div class="relative" data-dropdown-wrapper>
                    <button type="button"
                        data-dropdown-trigger="menu-edonusum"
                        aria-expanded="false"
                        class="touch-target inline-flex items-center gap-1 rounded-full px-3.5 py-2 text-sm font-semibold text-ink-secondary hover:text-ink hover:bg-atia-100/80 transition-colors cursor-pointer">
                        E-Dönüşüm
                        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <div id="menu-edonusum" class="hidden absolute left-0 top-full mt-3 w-[580px] rounded-2xl border border-surface-border bg-surface-card p-4 shadow-xl shadow-slate-900/10">
                        <div class="mb-2 flex items-center justify-between border-b border-surface-border pb-2 px-2">
                            <span class="text-xs font-semibold text-atia-700">GİB Uyumlu E-Dönüşüm Hizmetleri</span>
                            <a href="{{ route('edonusum.index') }}" class="text-xs font-semibold text-atia-600 hover:text-atia-700">Tümünü Gör</a>
                        </div>
                        <div class="grid grid-cols-3 gap-1">
                            @foreach($navETransform as $e)
                                <a href="{{ route('edonusum.show', $e['slug']) }}" class="rounded-lg px-2.5 py-2 text-sm font-medium text-ink hover:bg-atia-100/70 hover:text-atia-600 transition-colors">
                                    {{ $e['name'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Çözümler --}}
                <div class="relative" data-dropdown-wrapper>
                    <button type="button"
                        data-dropdown-trigger="menu-cozumler"
                        aria-expanded="false"
                        class="touch-target inline-flex items-center gap-1 rounded-full px-3.5 py-2 text-sm font-semibold text-ink-secondary hover:text-ink hover:bg-atia-100/80 transition-colors cursor-pointer">
                        Çözümler
                        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <div id="menu-cozumler" class="hidden absolute left-0 top-full mt-3 w-80 rounded-2xl border border-surface-border bg-surface-card p-3 shadow-xl shadow-slate-900/10">
                        @foreach($navSolutions as $s)
                            <a href="{{ route('solution.show', $s['slug']) }}" class="block rounded-xl p-2.5 hover:bg-atia-100/70 transition-colors">
                                <div class="text-sm font-semibold text-ink">{{ $s['name'] }}</div>
                                <div class="text-xs text-ink-secondary line-clamp-1">{{ $s['headline'] }}</div>
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Kurumsal --}}
                <div class="relative" data-dropdown-wrapper>
                    <button type="button"
                        data-dropdown-trigger="menu-kurumsal"
                        aria-expanded="false"
                        class="touch-target inline-flex items-center gap-1 rounded-full px-3.5 py-2 text-sm font-semibold text-ink-secondary hover:text-ink hover:bg-atia-100/80 transition-colors cursor-pointer">
                        Kurumsal
                        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <div id="menu-kurumsal" class="hidden absolute left-0 top-full mt-3 w-64 rounded-2xl border border-surface-border bg-surface-card p-2 shadow-xl shadow-slate-900/10">
                        <a href="{{ route('page.hakkimizda') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium text-ink hover:bg-atia-100/70 hover:text-atia-600">Hakkımızda</a>
                        <a href="{{ route('page.atia-bayisi-olun') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium text-ink hover:bg-atia-100/70 hover:text-atia-600">ATİA Bayisi Olun</a>
                        <a href="{{ route('page.banka-hesaplarimiz') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium text-ink hover:bg-atia-100/70 hover:text-atia-600">Banka Hesaplarımız</a>
                        <a href="{{ route('page.aydinlatma-metni') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium text-ink hover:bg-atia-100/70 hover:text-atia-600">Aydınlatma Metni</a>
                        <a href="{{ route('page.kariyer') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium text-ink hover:bg-atia-100/70 hover:text-atia-600">İnsan Kaynakları</a>
                    </div>
                </div>

                {{-- Destek --}}
                <div class="relative" data-dropdown-wrapper>
                    <button type="button"
                        data-dropdown-trigger="menu-destek"
                        aria-expanded="false"
                        class="touch-target inline-flex items-center gap-1 rounded-full px-3.5 py-2 text-sm font-semibold text-ink-secondary hover:text-ink hover:bg-atia-100/80 transition-colors cursor-pointer">
                        Destek
                        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <div id="menu-destek" class="hidden absolute right-0 top-full mt-3 w-60 rounded-2xl border border-surface-border bg-surface-card p-2 shadow-xl shadow-slate-900/10">
                        <a href="{{ route('page.dokumantasyon') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium text-ink hover:bg-atia-100/70 hover:text-atia-600">Dokümantasyon</a>
                        <a href="{{ route('page.indirmeler') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium text-ink hover:bg-atia-100/70 hover:text-atia-600">İndirmeler ve Uzak Destek</a>
                        <a href="{{ route('page.iletisim') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium text-ink hover:bg-atia-100/70 hover:text-atia-600">İletişim</a>
                    </div>
                </div>
            </nav>

            {{-- Sağ Demo Butonu ve Mobil Menü Açma --}}
            <div class="flex items-center gap-2">
                <a href="{{ route('demo') }}" class="touch-target whitespace-nowrap inline-flex items-center justify-center rounded-full bg-atia-600 px-3.5 sm:px-5 py-2 text-xs sm:text-sm font-semibold text-white hover:bg-atia-700 active:scale-[0.98] transition-all">
                    Demo Talep Et
                </a>

                <button type="button"
                    id="mobile-menu-toggle"
                    aria-expanded="false"
                    aria-controls="mobile-drawer"
                    class="lg:hidden touch-target inline-flex items-center gap-1.5 rounded-full border border-surface-border bg-surface-card px-3 py-2 text-sm font-semibold text-ink cursor-pointer">
                    <svg class="h-4 w-4 text-ink" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <span>Menü</span>
                </button>
            </div>
        </div>
    </header>

    {{-- Mobil Tam Ekran Çekmece Menü --}}
    <div id="mobile-drawer" class="hidden fixed inset-0 z-50 bg-surface-canvas/95 backdrop-blur-lg lg:hidden overflow-y-auto" role="dialog" aria-modal="true" aria-label="Mobil Menü">
        <div class="flex items-center justify-between border-b border-surface-border px-4 h-16">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <img src="{{ asset('images/atia-logo.png') }}" alt="ATİA Yazılım" class="atia-brand-mark h-8 w-auto">
            </a>
            <button type="button" id="mobile-menu-close" class="touch-target inline-flex items-center gap-1.5 rounded-full border border-surface-border bg-surface-card px-3.5 py-2 text-sm font-semibold text-ink cursor-pointer">
                <span>Kapat</span>
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="px-4 py-5 space-y-2">
            <div class="border-b border-surface-border pb-2">
                <button type="button" data-mobile-accordion="mob-urunler" aria-expanded="true" class="touch-target flex w-full items-center justify-between py-2.5 text-base font-bold text-ink">
                    <span>Ürünler</span>
                    <svg data-accordion-icon class="h-5 w-5 text-ink-secondary transition-transform rotate-180" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                    </svg>
                </button>
                <div id="mob-urunler" class="grid grid-cols-1 gap-1 pt-1 pb-2">
                    @foreach($navProducts as $p)
                        <a href="{{ route('product.show', $p['slug']) }}" class="touch-target flex items-center rounded-xl px-3 py-2.5 text-sm font-medium text-ink hover:bg-atia-100/70">
                            {{ $p['name'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="border-b border-surface-border pb-2">
                <button type="button" data-mobile-accordion="mob-edonusum" aria-expanded="false" class="touch-target flex w-full items-center justify-between py-2.5 text-base font-bold text-ink">
                    <span>E-Dönüşüm</span>
                    <svg data-accordion-icon class="h-5 w-5 text-ink-secondary transition-transform" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                    </svg>
                </button>
                <div id="mob-edonusum" class="hidden grid grid-cols-2 gap-1 pt-1 pb-2">
                    @foreach($navETransform as $e)
                        <a href="{{ route('edonusum.show', $e['slug']) }}" class="touch-target flex items-center rounded-xl px-3 py-2 text-sm font-medium text-ink hover:bg-atia-100/70">
                            {{ $e['name'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="border-b border-surface-border pb-2">
                <button type="button" data-mobile-accordion="mob-cozumler" aria-expanded="false" class="touch-target flex w-full items-center justify-between py-2.5 text-base font-bold text-ink">
                    <span>Çözümler</span>
                    <svg data-accordion-icon class="h-5 w-5 text-ink-secondary transition-transform" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                    </svg>
                </button>
                <div id="mob-cozumler" class="hidden grid grid-cols-1 gap-1 pt-1 pb-2">
                    @foreach($navSolutions as $s)
                        <a href="{{ route('solution.show', $s['slug']) }}" class="touch-target flex items-center rounded-xl px-3 py-2 text-sm font-medium text-ink hover:bg-atia-100/70">
                            {{ $s['name'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-2 gap-2 pt-2">
                <a href="{{ route('page.hakkimizda') }}" class="touch-target flex items-center rounded-xl bg-surface-soft px-3.5 py-2.5 text-sm font-semibold text-ink">Hakkımızda</a>
                <a href="{{ route('page.atia-bayisi-olun') }}" class="touch-target flex items-center rounded-xl bg-surface-soft px-3.5 py-2.5 text-sm font-semibold text-ink">Bayimiz Olun</a>
                <a href="{{ route('page.dokumantasyon') }}" class="touch-target flex items-center rounded-xl bg-surface-soft px-3.5 py-2.5 text-sm font-semibold text-ink">Dokümantasyon</a>
                <a href="{{ route('page.indirmeler') }}" class="touch-target flex items-center rounded-xl bg-surface-soft px-3.5 py-2.5 text-sm font-semibold text-ink">İndirmeler</a>
                <a href="{{ route('page.iletisim') }}" class="touch-target flex items-center rounded-xl bg-surface-soft px-3.5 py-2.5 text-sm font-semibold text-ink col-span-2">İletişim ve Banka Bilgileri</a>
            </div>

            <div class="pt-4 space-y-3">
                <a href="{{ $company['phone_href'] }}" class="touch-target flex w-full items-center justify-center gap-2 rounded-full border border-surface-border bg-surface-card px-4 py-3 text-base font-bold text-atia-600 tabular-nums">
                    {{ $company['phone_display'] }}
                </a>
                <a href="{{ route('demo') }}" class="touch-target flex w-full items-center justify-center rounded-full bg-atia-600 px-4 py-3 text-base font-semibold text-white">
                    Ücretsiz Demo Talep Et
                </a>
            </div>
        </div>
    </div>

    <main>
        @yield('content')
    </main>

    {{-- Sadeleştirilmiş Alt Bilgi (Footer) --}}
    <footer class="border-t border-surface-border bg-surface-canvas pt-14 pb-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="flex flex-col lg:flex-row justify-between gap-10">
                <div class="space-y-3 max-w-sm">
                    <a href="{{ route('home') }}" class="inline-block">
                        <img src="{{ asset('images/atia-logo.png') }}" alt="ATİA Yazılım" class="atia-brand-mark h-8 w-auto">
                    </a>
                    <p class="text-sm text-ink-secondary leading-relaxed">
                        Ön muhasebe, hızlı satış, adisyon, üretim, teknik servis, tekstil ve GİB uyumlu e-dönüşüm yazılımları.
                    </p>
                    <p class="text-sm font-bold text-atia-600 tabular-nums">
                        <a href="{{ $company['phone_href'] }}" class="hover:text-atia-700 transition-colors">{{ $company['phone_display'] }}</a>
                    </p>
                    <p class="text-xs text-ink-secondary leading-relaxed">
                        <a href="{{ $company['maps_url'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-atia-600 underline decoration-surface-border underline-offset-4 transition-colors">{{ $company['address'] }}</a>
                    </p>
                    <p class="text-xs text-ink-secondary">
                        <a href="mailto:{{ $company['email'] }}" class="hover:text-atia-600 transition-colors">{{ $company['email'] }}</a>
                    </p>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-8 text-sm">
                    <div>
                        <h3 class="text-xs font-bold text-ink">Yazılımlar</h3>
                        <ul class="mt-3 space-y-2 text-ink-secondary">
                            @foreach($navProducts as $p)
                                <li><a href="{{ route('product.show', $p['slug']) }}" class="hover:text-atia-600 transition-colors">{{ $p['name'] }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-ink">Çözümler</h3>
                        <ul class="mt-3 space-y-2 text-ink-secondary">
                            <li><a href="{{ route('edonusum.index') }}" class="hover:text-atia-600 transition-colors">E-Dönüşüm Merkezi</a></li>
                            <li><a href="{{ route('edonusum.show', 'e-fatura') }}" class="hover:text-atia-600 transition-colors">E-Fatura & E-Arşiv</a></li>
                            <li><a href="{{ route('edonusum.show', 'mali-muhur') }}" class="hover:text-atia-600 transition-colors">Mali Mühür & E-İmza</a></li>
                            @foreach($navSolutions as $s)
                                <li><a href="{{ route('solution.show', $s['slug']) }}" class="hover:text-atia-600 transition-colors">{{ $s['name'] }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-ink">Kurumsal</h3>
                        <ul class="mt-3 space-y-2 text-ink-secondary">
                            <li><a href="{{ route('demo') }}" class="font-semibold text-atia-600 hover:text-atia-700 transition-colors">Demo Talep Et</a></li>
                            <li><a href="{{ route('page.hakkimizda') }}" class="hover:text-atia-600 transition-colors">Hakkımızda</a></li>
                            <li><a href="{{ route('page.atia-bayisi-olun') }}" class="hover:text-atia-600 transition-colors">Bayimiz Olun</a></li>
                            <li><a href="{{ route('page.banka-hesaplarimiz') }}" class="hover:text-atia-600 transition-colors">Banka Hesaplarımız</a></li>
                            <li><a href="{{ route('page.dokumantasyon') }}" class="hover:text-atia-600 transition-colors">Dokümantasyon</a></li>
                            <li><a href="{{ route('page.aydinlatma-metni') }}" class="hover:text-atia-600 transition-colors">KVKK Aydınlatma Metni</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mt-10 flex flex-col gap-2 border-t border-surface-border pt-6 text-xs text-ink-secondary sm:flex-row sm:items-center sm:justify-between">
                <p>ATİA Yazılım • Çorlu, Tekirdağ, İstanbul ve Türkiye Geneli Ticari Yazılım &amp; E-Dönüşüm</p>
                <p class="tabular-nums">© {{ Catalog::copyrightYears() }} ATİA Yazılım. Tüm hakları saklıdır.</p>
            </div>
        </div>
    </footer>

    {{-- Yüzer Hızlı İletişim Çubuğu (Mobil & Masaüstü) --}}
    @php
        $waDigits = preg_replace('/\D+/', '', $company['phone_href']);
        $waUrl = 'https://wa.me/' . $waDigits . '?text=' . rawurlencode('Merhaba, ATİA Yazılım ürünleri hakkında bilgi almak istiyorum.');
    @endphp
    <div class="pointer-events-none fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-40" role="region" aria-label="Hızlı İletişim">
        <div class="pointer-events-auto flex items-center gap-1.5 rounded-full border border-surface-border bg-surface-card/95 backdrop-blur-md p-1.5 shadow-xl shadow-slate-900/12">
            <a href="{{ $company['phone_href'] }}"
                class="touch-target inline-flex items-center justify-center gap-2 rounded-full bg-atia-600 px-3.5 sm:px-4 py-2 text-xs sm:text-sm font-semibold text-white hover:bg-atia-700 active:scale-[0.98] transition-all"
                aria-label="Hemen Ara: {{ $company['phone_display'] }}">
                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                </svg>
                <span class="sm:hidden">Ara</span>
                <span class="hidden sm:inline tabular-nums">{{ $company['phone_display'] }}</span>
            </a>

            <a href="{{ $waUrl }}"
                target="_blank"
                rel="noopener noreferrer"
                class="touch-target inline-flex items-center justify-center gap-1.5 rounded-full border border-emerald-800/25 bg-emerald-700 px-3.5 sm:px-4 py-2 text-xs sm:text-sm font-semibold text-white hover:bg-emerald-800 active:scale-[0.98] transition-all"
                aria-label="WhatsApp ile Hızlı İletişim">
                <svg class="h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm5.82 14.07c-.24.68-1.42 1.31-1.97 1.39-.51.08-1.15.11-1.85-.11-.43-.14-.98-.32-1.69-.62-2.96-1.28-4.89-4.26-5.04-4.46-.15-.2-1.2-1.6-1.2-3.05 0-1.45.76-2.16 1.03-2.46.27-.3.59-.37.79-.37.2 0 .4 0 .57.01.18.01.43-.07.67.51.24.59.84 2.04.91 2.19.07.15.12.32.02.52-.1.2-.15.32-.3.5-.15.17-.31.39-.45.52-.15.15-.3.31-.13.61.17.3.77 1.27 1.66 2.06 1.14 1.02 2.1 1.34 2.4 1.49.3.15.47.12.64-.07.18-.2.74-.86.94-1.16.2-.3.4-.25.67-.15.27.1 1.72.81 2.02.96.3.15.49.22.56.34.07.13.07.72-.17 1.4z" />
                </svg>
                <span>WhatsApp</span>
            </a>
        </div>
    </div>
</body>
</html>

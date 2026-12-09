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
    <title>@yield('title', 'ATİA Yazılım | Ticari Yazılımlar ve E-Dönüşüm Çözümleri')</title>
    <meta name="description" content="@yield('meta_description', 'Ön muhasebe, barkodlu hızlı satış, adisyon takip, üretim, teknik servis, tekstil yönetimi ve GİB uyumlu e-dönüşüm çözümleri.')">
    <link rel="icon" type="image/png" href="{{ asset('images/atia-icon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface-canvas text-ink antialiased selection:bg-atia-200 selection:text-ink">

    {{-- Top Contact Bar (Desktop) --}}
    <div class="hidden md:block border-b border-surface-border bg-atia-100/65 text-xs text-ink-secondary">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-2">
            <p class="truncate">Ticari Yazılım, E-Dönüşüm ve Donanım Çözümleri</p>
            <div class="flex items-center gap-6 tabular-nums">
                <a href="mailto:{{ $company['email'] }}" class="hover:text-atia-600 transition-colors">{{ $company['email'] }}</a>
                <a href="{{ $company['phone_href'] }}" class="font-semibold text-atia-700 hover:text-atia-500 transition-colors">
                    {{ $company['phone_display'] }}
                </a>
            </div>
        </div>
    </div>

    {{-- Sticky Frosted Navigation --}}
    <header id="site-header" class="sticky top-0 z-40 border-b border-transparent nav-frosted transition-all duration-200">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 h-16 lg:h-[72px]">
            {{-- Brand Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0 py-1" aria-label="ATİA Yazılım Ana Sayfa">
                <img src="{{ asset('images/atia-logo.png') }}" alt="ATİA Yazılım" class="h-8 sm:h-9 w-auto">
            </a>

            {{-- Desktop Navigation --}}
            <nav class="hidden lg:flex items-center gap-1" aria-label="Ana Menü">
                {{-- Ürünler --}}
                <div class="relative" data-dropdown-wrapper>
                    <button type="button"
                        data-dropdown-trigger="menu-urunler"
                        aria-expanded="false"
                        class="touch-target inline-flex items-center gap-1.5 rounded-lg px-3.5 py-2 text-sm font-semibold text-ink hover:bg-atia-50 hover:text-atia-700 transition-colors cursor-pointer">
                        Ürünler
                        <svg class="h-4 w-4 text-ink-secondary" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <div id="menu-urunler" class="hidden absolute left-0 top-full mt-2 w-[540px] rounded-2xl border border-surface-border bg-white p-4 shadow-xl shadow-atia-900/5">
                        <div class="grid grid-cols-2 gap-1.5">
                            @foreach($navProducts as $p)
                                <a href="{{ route('product.show', $p['slug']) }}" class="group rounded-xl p-3 hover:bg-atia-50 transition-colors">
                                    <div class="text-sm font-semibold text-ink group-hover:text-atia-700">{{ $p['name'] }}</div>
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
                        class="touch-target inline-flex items-center gap-1.5 rounded-lg px-3.5 py-2 text-sm font-semibold text-ink hover:bg-atia-50 hover:text-atia-700 transition-colors cursor-pointer">
                        E-Dönüşüm
                        <svg class="h-4 w-4 text-ink-secondary" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <div id="menu-edonusum" class="hidden absolute left-0 top-full mt-2 w-[620px] rounded-2xl border border-surface-border bg-white p-4 shadow-xl shadow-atia-900/5">
                        <div class="mb-2 flex items-center justify-between border-b border-surface-border pb-2 px-2">
                            <span class="text-xs font-semibold uppercase tracking-wider text-atia-700">GİB Uyumlu E-Dönüşüm</span>
                            <a href="{{ route('edonusum.index') }}" class="text-xs font-semibold text-atia-600 hover:text-atia-700">Tümünü Gör</a>
                        </div>
                        <div class="grid grid-cols-3 gap-1">
                            @foreach($navETransform as $e)
                                <a href="{{ route('edonusum.show', $e['slug']) }}" class="rounded-lg px-2.5 py-2 text-sm font-medium text-ink hover:bg-atia-50 hover:text-atia-700 transition-colors">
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
                        class="touch-target inline-flex items-center gap-1.5 rounded-lg px-3.5 py-2 text-sm font-semibold text-ink hover:bg-atia-50 hover:text-atia-700 transition-colors cursor-pointer">
                        Çözümler
                        <svg class="h-4 w-4 text-ink-secondary" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <div id="menu-cozumler" class="hidden absolute left-0 top-full mt-2 w-80 rounded-2xl border border-surface-border bg-white p-3 shadow-xl shadow-atia-900/5">
                        @foreach($navSolutions as $s)
                            <a href="{{ route('solution.show', $s['slug']) }}" class="block rounded-xl p-2.5 hover:bg-atia-50 transition-colors">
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
                        class="touch-target inline-flex items-center gap-1.5 rounded-lg px-3.5 py-2 text-sm font-semibold text-ink hover:bg-atia-50 hover:text-atia-700 transition-colors cursor-pointer">
                        Kurumsal
                        <svg class="h-4 w-4 text-ink-secondary" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <div id="menu-kurumsal" class="hidden absolute left-0 top-full mt-2 w-64 rounded-2xl border border-surface-border bg-white p-2 shadow-xl shadow-atia-900/5">
                        <a href="{{ route('page.hakkimizda') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium text-ink hover:bg-atia-50 hover:text-atia-700">Hakkımızda</a>
                        <a href="{{ route('page.atia-bayisi-olun') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium text-ink hover:bg-atia-50 hover:text-atia-700">ATİA Bayisi Olun</a>
                        <a href="{{ route('page.banka-hesaplarimiz') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium text-ink hover:bg-atia-50 hover:text-atia-700">Banka Hesaplarımız</a>
                        <a href="{{ route('page.aydinlatma-metni') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium text-ink hover:bg-atia-50 hover:text-atia-700">Aydınlatma Metni</a>
                        <a href="{{ route('page.kariyer') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium text-ink hover:bg-atia-50 hover:text-atia-700">İnsan Kaynakları</a>
                    </div>
                </div>

                {{-- Destek --}}
                <div class="relative" data-dropdown-wrapper>
                    <button type="button"
                        data-dropdown-trigger="menu-destek"
                        aria-expanded="false"
                        class="touch-target inline-flex items-center gap-1.5 rounded-lg px-3.5 py-2 text-sm font-semibold text-ink hover:bg-atia-50 hover:text-atia-700 transition-colors cursor-pointer">
                        Destek
                        <svg class="h-4 w-4 text-ink-secondary" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <div id="menu-destek" class="hidden absolute right-0 top-full mt-2 w-60 rounded-2xl border border-surface-border bg-white p-2 shadow-xl shadow-atia-900/5">
                        <a href="{{ route('page.dokumantasyon') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium text-ink hover:bg-atia-50 hover:text-atia-700">Dokümantasyon</a>
                        <a href="{{ route('page.indirmeler') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium text-ink hover:bg-atia-50 hover:text-atia-700">İndirmeler & Uzak Destek</a>
                        <a href="{{ route('page.iletisim') }}" class="block rounded-xl px-3 py-2.5 text-sm font-medium text-ink hover:bg-atia-50 hover:text-atia-700">İletişim</a>
                    </div>
                </div>
            </nav>

            {{-- Right CTA + Mobile Menu Button --}}
            <div class="flex items-center gap-2 sm:gap-3">
                <a href="{{ $company['phone_href'] }}" class="hidden sm:inline-flex lg:hidden xl:inline-flex touch-target items-center gap-2 rounded-xl border border-surface-border bg-white px-3.5 py-2 text-sm font-semibold text-ink hover:border-atia-300 hover:bg-atia-50 transition-colors tabular-nums">
                    <svg class="h-4 w-4 text-atia-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    <span>{{ $company['phone_display'] }}</span>
                </a>

                <a href="{{ route('demo') }}" class="touch-target inline-flex items-center justify-center rounded-xl bg-atia-500 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-atia-600 active:scale-[0.99] transition-all">
                    Demo Talep Et
                </a>

                <button type="button"
                    id="mobile-menu-toggle"
                    aria-expanded="false"
                    aria-controls="mobile-drawer"
                    class="lg:hidden touch-target inline-flex items-center gap-1.5 rounded-xl border border-surface-border bg-white px-3 py-2 text-sm font-semibold text-ink hover:bg-atia-50 cursor-pointer">
                    <svg class="h-5 w-5 text-ink" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <span>Menü</span>
                </button>
            </div>
        </div>
    </header>

    {{-- Mobile Navigation Drawer --}}
    <div id="mobile-drawer" class="hidden fixed inset-0 z-50 bg-white lg:hidden overflow-y-auto" role="dialog" aria-modal="true" aria-label="Mobil Menü">
        <div class="flex items-center justify-between border-b border-surface-border px-4 h-16">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <img src="{{ asset('images/atia-logo.png') }}" alt="ATİA Yazılım" class="h-8 w-auto">
            </a>
            <button type="button" id="mobile-menu-close" class="touch-target inline-flex items-center gap-1.5 rounded-xl border border-surface-border px-3 py-2 text-sm font-semibold text-ink cursor-pointer">
                <span>Kapat</span>
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="px-4 py-5 space-y-2">
            {{-- Ürünler Accordion --}}
            <div class="border-b border-surface-border pb-2">
                <button type="button" data-mobile-accordion="mob-urunler" aria-expanded="true" class="touch-target flex w-full items-center justify-between py-2.5 text-base font-bold text-ink">
                    <span>Ürünler</span>
                    <svg data-accordion-icon class="h-5 w-5 text-ink-secondary transition-transform rotate-180" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                    </svg>
                </button>
                <div id="mob-urunler" class="grid grid-cols-1 gap-1 pt-1 pb-2">
                    @foreach($navProducts as $p)
                        <a href="{{ route('product.show', $p['slug']) }}" class="touch-target flex items-center rounded-xl px-3 py-2.5 text-sm font-medium text-ink hover:bg-atia-50">
                            {{ $p['name'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- E-Dönüşüm Accordion --}}
            <div class="border-b border-surface-border pb-2">
                <button type="button" data-mobile-accordion="mob-edonusum" aria-expanded="false" class="touch-target flex w-full items-center justify-between py-2.5 text-base font-bold text-ink">
                    <span>E-Dönüşüm</span>
                    <svg data-accordion-icon class="h-5 w-5 text-ink-secondary transition-transform" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                    </svg>
                </button>
                <div id="mob-edonusum" class="hidden grid grid-cols-2 gap-1 pt-1 pb-2">
                    @foreach($navETransform as $e)
                        <a href="{{ route('edonusum.show', $e['slug']) }}" class="touch-target flex items-center rounded-xl px-3 py-2 text-sm font-medium text-ink hover:bg-atia-50">
                            {{ $e['name'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Çözümler Accordion --}}
            <div class="border-b border-surface-border pb-2">
                <button type="button" data-mobile-accordion="mob-cozumler" aria-expanded="false" class="touch-target flex w-full items-center justify-between py-2.5 text-base font-bold text-ink">
                    <span>Çözümler</span>
                    <svg data-accordion-icon class="h-5 w-5 text-ink-secondary transition-transform" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                    </svg>
                </button>
                <div id="mob-cozumler" class="hidden grid grid-cols-1 gap-1 pt-1 pb-2">
                    @foreach($navSolutions as $s)
                        <a href="{{ route('solution.show', $s['slug']) }}" class="touch-target flex items-center rounded-xl px-3 py-2 text-sm font-medium text-ink hover:bg-atia-50">
                            {{ $s['name'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Kurumsal & Destek --}}
            <div class="grid grid-cols-2 gap-2 pt-2">
                <a href="{{ route('page.hakkimizda') }}" class="touch-target flex items-center rounded-xl bg-surface-soft px-3.5 py-2.5 text-sm font-semibold text-ink">Hakkımızda</a>
                <a href="{{ route('page.atia-bayisi-olun') }}" class="touch-target flex items-center rounded-xl bg-surface-soft px-3.5 py-2.5 text-sm font-semibold text-ink">Bayimiz Olun</a>
                <a href="{{ route('page.dokumantasyon') }}" class="touch-target flex items-center rounded-xl bg-surface-soft px-3.5 py-2.5 text-sm font-semibold text-ink">Dokümantasyon</a>
                <a href="{{ route('page.indirmeler') }}" class="touch-target flex items-center rounded-xl bg-surface-soft px-3.5 py-2.5 text-sm font-semibold text-ink">İndirmeler</a>
                <a href="{{ route('page.iletisim') }}" class="touch-target flex items-center rounded-xl bg-surface-soft px-3.5 py-2.5 text-sm font-semibold text-ink col-span-2">İletişim & Banka Bilgileri</a>
            </div>

            <div class="pt-4 space-y-3">
                <a href="{{ $company['phone_href'] }}" class="touch-target flex w-full items-center justify-center gap-2 rounded-xl border border-atia-200 bg-atia-50 px-4 py-3 text-base font-bold text-atia-700 tabular-nums">
                    {{ $company['phone_display'] }}
                </a>
                <a href="{{ route('demo') }}" class="touch-target flex w-full items-center justify-center rounded-xl bg-atia-500 px-4 py-3 text-base font-semibold text-white">
                    Ücretsiz Demo Talep Et
                </a>
            </div>
        </div>
    </div>

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Clean Light-Surface Footer --}}
    <footer class="border-t border-surface-border bg-surface-soft pt-14 pb-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-12">
                <div class="lg:col-span-4 space-y-4">
                    <a href="{{ route('home') }}" class="inline-block">
                        <img src="{{ asset('images/atia-logo.png') }}" alt="ATİA Yazılım" class="h-9 w-auto">
                    </a>
                    <p class="text-sm text-ink-secondary max-w-sm leading-relaxed">
                        İşletmelerin ön muhasebe, hızlı satış, adisyon, üretim, teknik servis ve e-dönüşüm süreçlerini tek merkezden yöneten yerli ticari yazılım altyapısı.
                    </p>
                    <div class="space-y-1.5 pt-1 text-sm">
                        <p class="font-semibold text-ink tabular-nums">
                            <a href="{{ $company['phone_href'] }}" class="hover:text-atia-600 transition-colors">{{ $company['phone_display'] }}</a>
                        </p>
                        <p class="text-ink-secondary">
                            <a href="mailto:{{ $company['email'] }}" class="hover:text-atia-600 transition-colors">{{ $company['email'] }}</a>
                        </p>
                        <p class="text-ink-secondary">{{ $company['address'] }}</p>
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-ink">Ürünler</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-ink-secondary">
                        @foreach($navProducts as $p)
                            <li><a href="{{ route('product.show', $p['slug']) }}" class="hover:text-atia-600 transition-colors">{{ $p['name'] }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div class="lg:col-span-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-ink">E-Dönüşüm</h3>
                    <ul class="mt-4 grid grid-cols-2 gap-x-4 gap-y-2.5 text-sm text-ink-secondary">
                        @foreach(array_slice($navETransform, 0, 10) as $e)
                            <li><a href="{{ route('edonusum.show', $e['slug']) }}" class="hover:text-atia-600 transition-colors">{{ $e['name'] }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div class="lg:col-span-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-ink">Kurumsal ve Destek</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-ink-secondary">
                        <li><a href="{{ route('demo') }}" class="font-semibold text-atia-700 hover:text-atia-600 transition-colors">Demo Talep Formu</a></li>
                        <li><a href="{{ route('page.hakkimizda') }}" class="hover:text-atia-600 transition-colors">Hakkımızda</a></li>
                        <li><a href="{{ route('page.atia-bayisi-olun') }}" class="hover:text-atia-600 transition-colors">ATİA Bayisi Olun</a></li>
                        <li><a href="{{ route('page.banka-hesaplarimiz') }}" class="hover:text-atia-600 transition-colors">Banka Hesaplarımız</a></li>
                        <li><a href="{{ route('page.dokumantasyon') }}" class="hover:text-atia-600 transition-colors">Dokümantasyon</a></li>
                        <li><a href="{{ route('page.indirmeler') }}" class="hover:text-atia-600 transition-colors">İndirmeler</a></li>
                        <li><a href="{{ route('page.aydinlatma-metni') }}" class="hover:text-atia-600 transition-colors">KVKK Aydınlatma Metni</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-12 flex flex-col gap-3 border-t border-surface-border pt-6 text-xs text-ink-secondary sm:flex-row sm:items-center sm:justify-between">
                <p>{{ $company['legal_name'] }}</p>
                <p class="tabular-nums">© {{ $company['years'] }} ATİA Yazılım. Tüm hakları saklıdır.</p>
            </div>
        </div>
    </footer>
</body>
</html>

@extends('layouts.app')

@section('title', $product['name'] . ' Programı | ATİA Yazılım')
@section('meta_description', $product['summary'])

@section('content')
    @php $company = \App\Data\Catalog::COMPANY; @endphp

    {{-- Ürün Üst Alanı --}}
    <section class="bg-gradient-to-b from-[#0C243E] to-surface-canvas pt-10 pb-14 sm:pt-16 sm:pb-20 border-b border-surface-border">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <nav class="mb-6 flex items-center gap-2 text-xs font-medium text-ink-secondary" aria-label="Sayfa Yolu">
                <a href="{{ route('home') }}" class="hover:text-atia-300 transition-colors">Ana Sayfa</a>
                <span aria-hidden="true">/</span>
                <span class="text-ink font-semibold">{{ $product['name'] }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                <div class="lg:col-span-7 hero-stagger">
                    <h1 class="display-hero text-ink">{{ $product['name'] }}</h1>
                    <p class="mt-3 text-xl sm:text-2xl font-semibold text-atia-400 leading-snug">
                        {{ $product['headline'] }}
                    </p>
                    <p class="mt-4 text-base text-ink-secondary leading-relaxed max-w-2xl">
                        {{ $product['summary'] }}
                    </p>
                    <p class="mt-3 text-sm text-ink-secondary">
                        <strong class="font-semibold text-ink">Kimler için uygun:</strong> {{ $product['audience'] }}
                    </p>

                    <div class="mt-8 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                        <a href="{{ route('demo') }}?urun={{ $product['slug'] }}" class="touch-target inline-flex items-center justify-center rounded-full bg-atia-600 px-6 py-3.5 text-base font-semibold text-white hover:bg-atia-700 transition-colors">
                            {{ $product['name'] }} Demosu İste
                        </a>
                        <a href="{{ $company['phone_href'] }}" class="touch-target inline-flex items-center justify-center rounded-full border border-surface-border bg-surface-card px-6 py-3.5 text-base font-semibold text-ink hover:border-atia-400 transition-colors tabular-nums">
                            {{ $company['phone_display'] }}
                        </a>
                    </div>
                </div>

                {{-- Temel Kazanımlar Özeti --}}
                <div class="lg:col-span-5 hero-stage-motion">
                    <div class="atia-panel overflow-hidden">
                        <div class="flex items-center justify-between border-b border-surface-border px-6 py-4">
                            <h2 class="text-lg font-bold text-ink">Temel Yetenekler</h2>
                            <span class="rounded-full bg-atia-100 px-3 py-1 text-xs font-semibold text-atia-300">Özellik Özeti</span>
                        </div>
                        <ul class="divide-y divide-surface-border/80">
                            @foreach($product['highlights'] as $item)
                                <li class="flex items-start gap-3 px-6 py-4 text-sm sm:text-base text-ink">
                                    <svg class="mt-1 h-4 w-4 shrink-0 text-atia-300" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" />
                                    </svg>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Modül Detayları (Çizgisel Editoryal Akış) --}}
    <section class="py-14 sm:py-20 bg-surface-canvas">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="max-w-2xl gsap-reveal">
                <h2 class="display-section text-ink">Süreç ve modül kapsamı</h2>
                <p class="mt-3 text-base text-ink-secondary">
                    {{ $product['name'] }} paketinde günlük işinizi hızlandıran başlıca işlevler.
                </p>
            </div>

            <div class="mt-10 divide-y divide-surface-border border-y border-surface-border">
                @foreach($product['modules'] as $mod)
                    <div class="py-8 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start gsap-reveal">
                        <div class="lg:col-span-5">
                            <h3 class="text-xl font-extrabold text-ink">{{ $mod['title'] }}</h3>
                            <p class="mt-2 text-sm sm:text-base text-ink-secondary leading-relaxed">{{ $mod['description'] }}</p>
                        </div>
                        <ul class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($mod['items'] as $item)
                                <li class="flex items-start gap-2.5 text-sm text-ink">
                                    <span class="mt-2 h-1.5 w-1.5 rounded-full bg-atia-400 shrink-0"></span>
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
    <section class="bg-surface-soft border-t border-surface-border py-14 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <h2 class="text-xl sm:text-2xl font-extrabold text-ink">Diğer ATİA Yazılımları</h2>
            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">
                @foreach($allProducts as $other)
                    @if($other['slug'] !== $product['slug'])
                        <a href="{{ route('product.show', $other['slug']) }}" class="atia-card p-5 flex flex-col justify-between">
                            <div>
                                <div class="text-base font-bold text-ink">{{ $other['name'] }}</div>
                                <div class="mt-1.5 text-sm text-ink-secondary leading-relaxed">{{ $other['headline'] }}</div>
                            </div>
                            <span class="mt-4 text-xs font-semibold text-atia-300">İncele</span>
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    </section>
@endsection

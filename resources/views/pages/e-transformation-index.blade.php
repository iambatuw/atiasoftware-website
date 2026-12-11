@extends('layouts.app')

@php
    $eFaqs = [
        ['q' => 'Mali Mühür ve E-İmza başvurusu ile kurulum desteği veriyor musunuz?', 'a' => 'Evet. Çorlu, Tekirdağ, İstanbul ve Türkiye geneli firmalara Mali Mühür ve E-İmza başvuru rehberliği, USB sürücü kurulumu ve GİB E-Fatura aktivasyonu sağlıyoruz.'],
        ['q' => 'E-Fatura, E-Arşiv ve E-İrsaliye belgeleri ne kadar süre arşivlenir?', 'a' => 'Düzenlenen ve alınan tüm E-Fatura, E-Arşiv ve E-İrsaliye belgeleri GİB standartlarına uygun olarak 10 yıl boyunca güvenli dijital arşivde saklanır.'],
        ['q' => 'ATIA Ön Muhasebe dışında harici bir portal kullanmam gerekir mi?', 'a' => 'Hayır. E-Fatura, E-Arşiv, E-İrsaliye, E-Mutabakat ve diğer e-dönüşüm işlemlerinizi doğrudan ATIA Ön Muhasebe içinden yönetebilirsiniz.'],
    ];

    $itemListElements = [];
    $pos = 1;
    foreach ($items as $entry) {
        $itemListElements[] = [
            '@type' => 'ListItem',
            'position' => $pos++,
            'name' => $entry['name'],
            'url' => route('edonusum.show', $entry['slug']),
        ];
    }

    $eIndexSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'ItemList',
                'name' => 'ATIA E-Dönüşüm ve Mali Mühür Çözümleri',
                'itemListElement' => $itemListElements,
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Ana Sayfa', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'E-Dönüşüm', 'item' => route('edonusum.index')],
                ],
            ],
        ],
    ];
@endphp

@section('title', 'E-Dönüşüm, Mali Mühür & E-Fatura | Çorlu, Tekirdağ, İstanbul')
@section('meta_description', 'Çorlu, Tekirdağ, İstanbul ve Türkiye geneli GİB uyumlu E-Fatura, E-Arşiv, E-İrsaliye, E-Defter, Mali Mühür, E-İmza ve KEP çözümleri.')
@section('meta_keywords', 'e-dönüşüm, mali mühür, e-fatura, e-arşiv fatura, e-imza, kep, çorlu mali mühür, tekirdağ e-fatura, istanbul e-dönüşüm, gib uyumlu')

@push('structured_data')
    <script type="application/ld+json">{!! json_encode($eIndexSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')
    @php $company = \App\Data\Catalog::COMPANY; @endphp

    <section class="bg-gradient-to-b from-[#cbd5e0] to-surface-canvas pt-10 pb-14 sm:pt-16 sm:pb-20 border-b border-surface-border">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="max-w-3xl">
                <h1 class="display-hero text-ink">E-Dönüşüm Çözümleri</h1>
                <p class="mt-4 text-base sm:text-lg text-ink-secondary leading-relaxed">
                    GİB mevzuatına tam uyumlu E-Fatura, E-Arşiv, E-İrsaliye, E-Defter, Mali Mühür, KEP ve E-İmza hizmetlerini Çorlu, Tekirdağ, İstanbul ve tüm Türkiye'de ATIA yazılımlarıyla tek panelden yönetin.
                </p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="{{ route('demo') }}?urun=e-fatura" class="touch-target inline-flex items-center justify-center rounded-full bg-atia-600 px-6 py-3 text-sm font-semibold text-white hover:bg-atia-700 transition-colors">
                        E-Dönüşüm Başvurusu Yap
                    </a>
                    <a href="{{ $company['phone_href'] }}" class="touch-target inline-flex items-center justify-center rounded-full border border-surface-border bg-surface-card px-5 py-3 text-sm font-semibold text-ink hover:border-atia-500 transition-colors tabular-nums">
                        {{ $company['phone_display'] }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-14 sm:py-20 bg-surface-canvas">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($items as $item)
                    <a href="{{ route('edonusum.show', $item['slug']) }}" class="atia-card p-6 flex flex-col justify-between reveal">
                        <div>
                            <h2 class="text-lg font-bold text-ink">{{ $item['name'] }}</h2>
                            <p class="mt-2 text-sm font-medium text-atia-600">{{ $item['headline'] }}</p>
                            <p class="mt-2 text-sm text-ink-secondary leading-relaxed">{{ $item['summary'] }}</p>
                        </div>
                        <div class="mt-5 pt-4 border-t border-surface-border text-sm font-semibold text-atia-700">
                            Detayları Gör
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <x-faq-section :faqs="$eFaqs" title="E-Dönüşüm ve Mali Mühür Hakkında Sıkça Sorulanlar" section-class="bg-surface-soft border-t border-surface-border py-14 sm:py-16" />
@endsection

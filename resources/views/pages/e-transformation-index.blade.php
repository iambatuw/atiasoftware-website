@extends('layouts.app')

@section('title', 'E-Dönüşüm Çözümleri | ATİA Yazılım')
@section('meta_description', 'GİB uyumlu E-Fatura, E-Arşiv, E-İrsaliye, E-Defter, E-İmza, KEP ve E-Mutabakat çözümleri.')

@section('content')
    @php $company = \App\Data\Catalog::COMPANY; @endphp

    <section class="bg-gradient-to-b from-atia-100/70 to-surface-canvas pt-10 pb-14 sm:pt-16 sm:pb-20 border-b border-surface-border">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="max-w-3xl">
                <h1 class="display-hero text-ink">E-Dönüşüm Çözümleri</h1>
                <p class="mt-4 text-base sm:text-lg text-ink-secondary leading-relaxed">
                    GİB mevzuatına tam uyumlu E-Fatura, E-Arşiv, E-İrsaliye, E-Defter, KEP ve E-İmza hizmetlerini ATİA ticari yazılımlarıyla tek panelden yönetin.
                </p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="{{ route('demo') }}?urun=e-fatura" class="touch-target inline-flex items-center justify-center rounded-full bg-atia-600 px-6 py-3 text-sm font-semibold text-white hover:bg-atia-700 transition-colors">
                        E-Dönüşüm Başvurusu Yap
                    </a>
                    <a href="{{ $company['phone_href'] }}" class="touch-target inline-flex items-center justify-center rounded-full border border-surface-border bg-surface-card px-5 py-3 text-sm font-semibold text-ink hover:border-atia-400 transition-colors tabular-nums">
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
                            <p class="mt-2 text-sm font-medium text-atia-700">{{ $item['headline'] }}</p>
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
@endsection

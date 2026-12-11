@extends('layouts.app')

@section('title', 'Sayfa Bulunamadı | ATIA Yazılım')
@section('meta_robots', 'noindex, nofollow')

@section('content')
    <section class="py-20 sm:py-28 bg-surface-canvas">
        <div class="mx-auto max-w-4xl px-4 sm:px-6">
            <div class="atia-panel p-8 sm:p-12">
                <div class="text-sm font-bold text-atia-600 tabular-nums">404</div>
                <h1 class="display-section mt-2 text-ink">Aradığınız sayfa bulunamadı.</h1>
                <p class="mt-3 max-w-xl text-base text-ink-secondary leading-relaxed">
                    Bağlantı güncellenmiş veya kaldırılmış olabilir. Ana sayfaya dönerek ATIA ticari yazılımları ve E-Dönüşüm çözümlerini inceleyebilirsiniz.
                </p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="{{ route('home') }}" class="touch-target inline-flex items-center justify-center rounded-full bg-atia-600 px-7 py-3.5 text-sm font-semibold text-white hover:bg-atia-700 transition-colors">
                        Ana Sayfaya Dön
                    </a>
                    <a href="{{ route('page.iletisim') }}" class="touch-target inline-flex items-center justify-center rounded-full border border-surface-border bg-surface-canvas px-6 py-3.5 text-sm font-semibold text-ink hover:border-atia-500 transition-colors">
                        İletişime Geç
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

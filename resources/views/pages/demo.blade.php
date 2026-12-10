@extends('layouts.app')

@section('title', 'Ücretsiz Demo Talep Formu | ATİA Yazılım')
@section('meta_description', 'ATİA Ön Muhasebe, Hızlı Satış, Adisyon, Üretim, Teknik Servis, Tekstil veya E-Dönüşüm için canlı demo talep edin.')

@section('content')
    @php
        $company = \App\Data\Catalog::COMPANY;
        $requestedProduct = is_string(request('urun')) ? request('urun') : 'on-muhasebe';
        $selectedProduct = old('product', $requestedProduct);
    @endphp

    <section class="bg-gradient-to-b from-[#dde5ec] to-surface-canvas py-12 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                <div class="lg:col-span-5">
                    <h1 class="display-hero text-ink">Canlı Demo Talep Edin</h1>
                    <p class="mt-4 text-base text-ink-secondary leading-relaxed">
                        Formu doldurun, uzman ekibimiz işletmenizin çalışma düzenine uygun modülleri canlı bağlantı veya yerinde sunum ile göstersin.
                    </p>

                    <div class="mt-8">
                        <x-contact-panel title="Doğrudan İletişim" badge="Canlı Sunum" />
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <div class="atia-panel p-6 sm:p-8">
                        @if(session('demo_success'))
                            <div class="mb-6 rounded-xl border border-atia-500/40 bg-atia-100 p-4 text-sm font-medium text-ink" role="status">
                                {{ session('demo_success') }}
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

                        <form method="POST" action="{{ route('demo.submit') }}" class="space-y-5">
                            @csrf
                            <div class="hidden" aria-hidden="true">
                                <label for="demo_website_url">Web Sitesi</label>
                                <input type="text" id="demo_website_url" name="website_url" value="" tabindex="-1" autocomplete="off">
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="full_name" class="block text-sm font-semibold text-ink">Ad Soyad *</label>
                                    <input type="text" id="full_name" name="full_name" value="{{ old('full_name') }}" required
                                        class="mt-1.5 block w-full rounded-xl border border-surface-border bg-[#e2e6eb] px-4 py-3 text-sm text-ink placeholder:text-ink-secondary/85 focus:border-atia-600 focus:bg-surface-canvas focus:outline-none"
                                        placeholder="Örn. Ahmet Yılmaz">
                                </div>
                                <div>
                                    <label for="company" class="block text-sm font-semibold text-ink">Firma Adı</label>
                                    <input type="text" id="company" name="company" value="{{ old('company') }}"
                                        class="mt-1.5 block w-full rounded-xl border border-surface-border bg-[#e2e6eb] px-4 py-3 text-sm text-ink placeholder:text-ink-secondary/85 focus:border-atia-600 focus:bg-surface-canvas focus:outline-none"
                                        placeholder="Örn. Yılmaz Ticaret Ltd.">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="phone" class="block text-sm font-semibold text-ink">Telefon Numarası *</label>
                                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required
                                        class="mt-1.5 block w-full rounded-xl border border-surface-border bg-[#e2e6eb] px-4 py-3 text-sm text-ink placeholder:text-ink-secondary/85 focus:border-atia-600 focus:bg-surface-canvas focus:outline-none tabular-nums"
                                        placeholder="05XX XXX XX XX">
                                </div>
                                <div>
                                    <label for="email" class="block text-sm font-semibold text-ink">E-Posta</label>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                                        class="mt-1.5 block w-full rounded-xl border border-surface-border bg-[#e2e6eb] px-4 py-3 text-sm text-ink placeholder:text-ink-secondary/85 focus:border-atia-600 focus:bg-surface-canvas focus:outline-none"
                                        placeholder="adiniz@firma.com">
                                </div>
                            </div>

                            <div>
                                <label for="product" class="block text-sm font-semibold text-ink">İlgilendiğiniz Yazılım / Hizmet *</label>
                                <select id="product" name="product" required
                                    class="mt-1.5 block w-full rounded-xl border border-surface-border bg-[#e2e6eb] px-4 py-3 text-sm text-ink focus:border-atia-600 focus:bg-surface-canvas focus:outline-none">
                                    <optgroup label="Ticari Yazılımlar">
                                        @foreach($products as $p)
                                            <option value="{{ $p['slug'] }}" @selected($selectedProduct === $p['slug'])>{{ $p['name'] }}</option>
                                        @endforeach
                                    </optgroup>
                                    <optgroup label="E-Dönüşüm">
                                        @foreach($eTransformation as $e)
                                            <option value="{{ $e['slug'] }}" @selected($selectedProduct === $e['slug'])>{{ $e['name'] }}</option>
                                        @endforeach
                                    </optgroup>
                                    <optgroup label="Diğer Çözümler">
                                        @foreach(\App\Data\Catalog::solutions() as $s)
                                            <option value="{{ $s['slug'] }}" @selected($selectedProduct === $s['slug'])>{{ $s['name'] }}</option>
                                        @endforeach
                                    </optgroup>
                                </select>
                            </div>

                            <div>
                                <label for="notes" class="block text-sm font-semibold text-ink">Notunuz</label>
                                <textarea id="notes" name="notes" rows="4"
                                    class="mt-1.5 block w-full rounded-xl border border-surface-border bg-[#e2e6eb] px-4 py-3 text-sm text-ink placeholder:text-ink-secondary/85 focus:border-atia-600 focus:bg-surface-canvas focus:outline-none"
                                    placeholder="Kullanıcı sayısı, şube durumu veya özel ihtiyaçlarınızı kısaca paylaşabilirsiniz.">{{ old('notes') }}</textarea>
                            </div>

                            <button type="submit" class="touch-target w-full rounded-full bg-atia-600 px-6 py-3.5 text-base font-semibold text-white hover:bg-atia-700 active:scale-[0.99] transition-all cursor-pointer">
                                Demo Talebini Gönder
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

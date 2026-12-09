@extends('layouts.app')

@section('title', 'Ücretsiz Demo Talep Formu | ATİA Yazılım')
@section('meta_description', 'ATİA Ön Muhasebe, Hızlı Satış, Adisyon, Üretim, Teknik Servis, Tekstil veya E-Dönüşüm için canlı demo talep edin.')

@section('content')
    @php
        $company = \App\Data\Catalog::COMPANY;
        $selectedProduct = old('product', request('urun', 'on-muhasebe'));
    @endphp

    <section class="bg-gradient-to-b from-[#0C243E] to-surface-canvas py-12 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                <div class="lg:col-span-5">
                    <h1 class="display-hero text-ink">Canlı Demo Talep Edin</h1>
                    <p class="mt-4 text-base text-ink-secondary leading-relaxed">
                        Formu doldurun, uzman ekibimiz işletmenizin çalışma düzenine uygun modülleri canlı bağlantı veya yerinde sunum ile göstersin.
                    </p>

                    <div class="mt-8 rounded-2xl border border-surface-border bg-surface-card p-6 space-y-4">
                        <div>
                            <div class="text-xs font-semibold text-ink-secondary">Doğrudan Telefon</div>
                            <a href="{{ $company['phone_href'] }}" class="mt-1 inline-block text-xl font-bold text-atia-400 hover:text-atia-300 tabular-nums">
                                {{ $company['phone_display'] }}
                            </a>
                        </div>
                        <div class="border-t border-surface-border pt-4">
                            <div class="text-xs font-semibold text-ink-secondary">E-Posta</div>
                            <a href="mailto:{{ $company['email'] }}" class="mt-1 inline-block text-sm font-semibold text-ink hover:text-atia-300">
                                {{ $company['email'] }}
                            </a>
                        </div>
                        <div class="border-t border-surface-border pt-4">
                            <div class="text-xs font-semibold text-ink-secondary">Merkez Ofis</div>
                            <p class="mt-1 text-sm text-ink-secondary">{{ $company['address'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <div class="rounded-3xl border border-surface-border bg-surface-card p-6 sm:p-8 shadow-2xl shadow-black/40">
                        @if(session('demo_success'))
                            <div class="mb-6 rounded-xl border border-atia-400/50 bg-atia-100 p-4 text-sm font-medium text-ink" role="status">
                                {{ session('demo_success') }}
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="mb-6 rounded-xl border border-red-400/40 bg-red-950/60 p-4 text-sm text-red-200" role="alert">
                                <ul class="list-disc pl-5 space-y-1">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('demo.submit') }}" class="space-y-5">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="full_name" class="block text-sm font-semibold text-ink">Ad Soyad *</label>
                                    <input type="text" id="full_name" name="full_name" value="{{ old('full_name') }}" required
                                        class="mt-1.5 block w-full rounded-xl border border-surface-border bg-surface-canvas px-4 py-3 text-sm text-ink placeholder:text-ink-secondary/85 focus:border-atia-400 focus:outline-none"
                                        placeholder="Örn. Ahmet Yılmaz">
                                </div>
                                <div>
                                    <label for="company" class="block text-sm font-semibold text-ink">Firma Adı</label>
                                    <input type="text" id="company" name="company" value="{{ old('company') }}"
                                        class="mt-1.5 block w-full rounded-xl border border-surface-border bg-surface-canvas px-4 py-3 text-sm text-ink placeholder:text-ink-secondary/85 focus:border-atia-400 focus:outline-none"
                                        placeholder="Örn. Yılmaz Ticaret Ltd.">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="phone" class="block text-sm font-semibold text-ink">Telefon Numarası *</label>
                                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required
                                        class="mt-1.5 block w-full rounded-xl border border-surface-border bg-surface-canvas px-4 py-3 text-sm text-ink placeholder:text-ink-secondary/85 focus:border-atia-400 focus:outline-none tabular-nums"
                                        placeholder="05XX XXX XX XX">
                                </div>
                                <div>
                                    <label for="email" class="block text-sm font-semibold text-ink">E-Posta</label>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                                        class="mt-1.5 block w-full rounded-xl border border-surface-border bg-surface-canvas px-4 py-3 text-sm text-ink placeholder:text-ink-secondary/85 focus:border-atia-400 focus:outline-none"
                                        placeholder="adiniz@firma.com">
                                </div>
                            </div>

                            <div>
                                <label for="product" class="block text-sm font-semibold text-ink">İlgilendiğiniz Yazılım / Hizmet *</label>
                                <select id="product" name="product" required
                                    class="mt-1.5 block w-full rounded-xl border border-surface-border bg-surface-canvas px-4 py-3 text-sm text-ink focus:border-atia-400 focus:outline-none">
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
                                        <option value="donanim-satisi" @selected($selectedProduct === 'donanim-satisi')>Donanım Satışı</option>
                                        <option value="e-ticaret" @selected($selectedProduct === 'e-ticaret')>Platin Market E-Ticaret</option>
                                        <option value="bulut-yedekleme" @selected($selectedProduct === 'bulut-yedekleme')>Bulut Yedekleme</option>
                                        <option value="internet-guvenligi" @selected($selectedProduct === 'internet-guvenligi')>Mikrotik Ağ Güvenliği</option>
                                        <option value="paygo-odeme-sistemleri" @selected($selectedProduct === 'paygo-odeme-sistemleri')>Paygo Ödeme Sistemleri</option>
                                    </optgroup>
                                </select>
                            </div>

                            <div>
                                <label for="notes" class="block text-sm font-semibold text-ink">Notunuz</label>
                                <textarea id="notes" name="notes" rows="4"
                                    class="mt-1.5 block w-full rounded-xl border border-surface-border bg-surface-canvas px-4 py-3 text-sm text-ink placeholder:text-ink-secondary/85 focus:border-atia-400 focus:outline-none"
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

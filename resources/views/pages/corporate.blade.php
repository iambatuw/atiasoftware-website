@extends('layouts.app')

@section('title', $page['title'] . ' | ATİA Yazılım')
@section('meta_description', $page['subtitle'])

@section('content')
    @php
        $company = \App\Data\Catalog::COMPANY;
        $slug = $page['slug'];
    @endphp

    <section class="bg-gradient-to-b from-[#0C243E] to-surface-canvas pt-10 pb-12 sm:pt-16 sm:pb-16 border-b border-surface-border">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
            <nav class="mb-5 flex items-center gap-2 text-xs font-medium text-ink-secondary" aria-label="Sayfa Yolu">
                <a href="{{ route('home') }}" class="hover:text-atia-300 transition-colors">Ana Sayfa</a>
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
                    <div class="lg:col-span-7 space-y-5 text-base text-ink-secondary leading-relaxed">
                        <p>
                            <strong class="text-ink">ATİA Yazılım</strong>, 2003 yılından bu yana {{ $company['legal_name'] }} bünyesinde ticari yazılım, barkod otomasyonu, üretim takibi ve e-dönüşüm çözümleri geliştiren teknoloji firmasıdır.
                        </p>
                        <p>
                            Çorlu merkezli ekibimizle Türkiye genelindeki KOBİ'lere, perakende mağazalarına, restoranlara, teknik servislere ve tekstil üreticilerine saha gerçeklerine uygun, hızlı ve uzun ömürlü yazılımlar sunuyoruz.
                        </p>
                        <p>
                            Satış sonrası teknik destek, donanım kurulumu ve mevzuat güncellemelerinde işletmelerin tek muhatapla çözüm üretmesini hedefliyoruz.
                        </p>
                    </div>
                    <div class="lg:col-span-5">
                        <div class="rounded-2xl border border-surface-border bg-surface-card p-6 space-y-4">
                            <h2 class="text-lg font-bold text-ink">Kurumsal Bilgiler</h2>
                            <div class="text-sm space-y-2 text-ink-secondary">
                                <p><strong class="text-ink">Unvan:</strong> {{ $company['legal_name'] }}</p>
                                <p><strong class="text-ink">Adres:</strong> {{ $company['address'] }}</p>
                                <p class="tabular-nums"><strong class="text-ink">Telefon:</strong> <a href="{{ $company['phone_href'] }}" class="text-atia-400 font-semibold hover:text-atia-300">{{ $company['phone_display'] }}</a></p>
                                <p><strong class="text-ink">E-Posta:</strong> <a href="mailto:{{ $company['email'] }}" class="text-atia-400 font-semibold hover:text-atia-300">{{ $company['email'] }}</a></p>
                            </div>
                        </div>
                    </div>
                </div>

            @elseif($slug === 'atia-bayisi-olun')
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                    <div class="lg:col-span-6 space-y-4">
                        <h2 class="text-2xl font-bold text-ink">Bölgenizde ATİA Çözüm Ortağı Olun</h2>
                        <p class="text-base text-ink-secondary leading-relaxed">
                            Bilgisayar, barkod donanımı, yazarkasa POS veya muhasebe danışmanlığı alanında faaliyet gösteriyorsanız ATİA bayilik ağına katılarak müşterilerinize anahtar teslim ticari yazılım ve e-dönüşüm hizmeti sunabilirsiniz.
                        </p>
                        <ul class="space-y-3 pt-2 text-sm sm:text-base text-ink">
                            <li class="flex items-start gap-2.5">
                                <span class="mt-1.5 h-2 w-2 rounded-full bg-atia-400 shrink-0"></span>
                                <span>Yüksek bayi kar marjı ve yenileme gelir modeli</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="mt-1.5 h-2 w-2 rounded-full bg-atia-400 shrink-0"></span>
                                <span>Merkez teknik destek ve kurulum eğitimi</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="mt-1.5 h-2 w-2 rounded-full bg-atia-400 shrink-0"></span>
                                <span>E-Fatura, E-Arşiv ve donanım tedariğinde özel fiyatlandırma</span>
                            </li>
                        </ul>
                    </div>
                    <div class="lg:col-span-6">
                        <div class="rounded-2xl border border-surface-border bg-surface-card p-6 sm:p-8">
                            <h3 class="text-lg font-bold text-ink">Bayilik Başvurusu</h3>
                            <p class="mt-2 text-sm text-ink-secondary">Doğrudan <a href="{{ $company['phone_href'] }}" class="font-semibold text-atia-400 hover:text-atia-300 tabular-nums">{{ $company['phone_display'] }}</a> numaralı hattımızdan veya iletişim formumuzdan bayilik görüşmesi talep edebilirsiniz.</p>
                            <a href="{{ route('page.iletisim') }}" class="mt-5 touch-target inline-flex items-center justify-center rounded-full bg-atia-600 px-5 py-3 text-sm font-semibold text-white hover:bg-atia-700 transition-colors">
                                Başvuru Formuna Git
                            </a>
                        </div>
                    </div>
                </div>

            @elseif($slug === 'banka-hesaplarimiz')
                <div class="max-w-3xl space-y-6">
                    <div class="rounded-2xl border border-surface-border bg-surface-card p-6 sm:p-8">
                        <h2 class="text-lg font-bold text-ink">Resmi Hesap Sahibi Unvanı</h2>
                        <p class="mt-2 text-base font-semibold text-atia-400">{{ $company['legal_name'] }}</p>
                        <p class="mt-4 text-sm text-ink-secondary leading-relaxed">
                            Havale ve EFT işlemlerinizde açıklama kısmına firma unvanınızı ve fatura numaranızı yazmanızı rica ederiz. Güncel IBAN paylaşımı ve ödeme teyidi için <a href="{{ $company['phone_href'] }}" class="font-semibold text-ink tabular-nums">{{ $company['phone_display'] }}</a> veya <a href="mailto:{{ $company['email'] }}" class="font-semibold text-ink">{{ $company['email'] }}</a> üzerinden finans ekibimizle iletişime geçebilirsiniz.
                        </p>
                    </div>
                </div>

            @elseif($slug === 'aydinlatma-metni')
                <div class="max-w-3xl space-y-5 text-sm sm:text-base text-ink-secondary leading-relaxed">
                    <p>
                        <strong class="text-ink">{{ $company['legal_name'] }}</strong> ("ATİA Yazılım") olarak 6698 sayılı Kişisel Verilerin Korunması Kanunu ("KVKK") uyarınca kişisel verilerinizin güvenliğine önem veriyoruz.
                    </p>
                    <h2 class="text-lg font-bold text-ink pt-2">1. İşlenen Kişisel Veriler ve Amaç</h2>
                    <p>
                        Demo talep, iletişim ve destek formları aracılığıyla paylaştığınız ad-soyad, firma adı, telefon numarası ve e-posta adresi yalnızca talebinizin yanıtlanması, yazılım demo sunumunun planlanması ve sözleşme süreçlerinin yürütülmesi amacıyla işlenir.
                    </p>
                    <h2 class="text-lg font-bold text-ink pt-2">2. Veri Saklama ve Haklarınız</h2>
                    <p>
                        Kişisel verileriniz yasal zorunluluklar dışında üçüncü taraflarla paylaşılmaz. KVKK'nın 11. maddesi kapsamındaki bilgi talep etme, düzeltme veya silme başvurularınızı <a href="mailto:{{ $company['email'] }}" class="font-semibold text-atia-400 hover:text-atia-300">{{ $company['email'] }}</a> adresine iletebilirsiniz.
                    </p>
                </div>

            @elseif($slug === 'kariyer')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="atia-card p-6">
                        <h2 class="text-lg font-bold text-ink">Yazılım ve Teknik Destek Uzmanı</h2>
                        <p class="mt-2 text-sm text-ink-secondary">Ön muhasebe, SQL veri tabanı ve e-fatura süreçlerinde müşterilerimize telefon/uzak masaüstü desteği verecek ekip arkadaşları arıyoruz.</p>
                    </div>
                    <div class="atia-card p-6">
                        <h2 class="text-lg font-bold text-ink">Saha Satış ve Kurulum Uzmanı</h2>
                        <p class="mt-2 text-sm text-ink-secondary">Perakende, restoran ve üretim işletmelerine ürün demosu sunacak ve donanım kurulumlarını gerçekleştirecek adaylar.</p>
                    </div>
                </div>
                <div class="mt-8 rounded-2xl border border-surface-border bg-surface-soft p-6">
                    <p class="text-sm sm:text-base text-ink">
                        Özgeçmişinizi <a href="mailto:{{ $company['email'] }}" class="font-bold text-atia-400 hover:text-atia-300">{{ $company['email'] }}</a> adresine konu başlığında pozisyon belirterek gönderebilirsiniz.
                    </p>
                </div>

            @elseif($slug === 'dokumantasyon')
                <div class="max-w-3xl space-y-3">
                    @php
                        $faqs = [
                            ['q' => 'ATİA Ön Muhasebe verilerim E-Fatura ile nasıl eşleşir?', 'a' => 'Gelen ve giden faturalarınız vergi numarası ve stok koduna göre otomatik eşleştirilir. Tek onayla cari ve stok kartlarınıza işlenir.'],
                            ['q' => 'İnternet kesildiğinde Hızlı Satış kasam çalışmaya devam eder mi?', 'a' => 'Evet. Hızlı Satış modülü yerel veritabanıyla kesintisiz çalışır; internet geri geldiğinde satış hareketleri merkeze otomatik aktarılır.'],
                            ['q' => 'Çoklu şube veya depo takibi yapabilir miyim?', 'a' => 'Evet. Merkez ve şubeler arasındaki stok transferlerini, şube bazlı kasa ve ciro raporlarını tek panelden izleyebilirsiniz.'],
                            ['q' => 'Kurulum ve kullanıcı eğitimi nasıl sağlanıyor?', 'a' => 'Lisans aktivasyonu sonrasında uzak bağlantı veya yerinde kurulum ile veritabanı ayarlarınız yapılır ve ekibinize kullanım eğitimi verilir.'],
                        ];
                    @endphp
                    @foreach($faqs as $idx => $faq)
                        <div class="rounded-2xl border border-surface-border bg-surface-card overflow-hidden">
                            <button type="button" data-faq-btn="faq-{{ $idx }}" aria-expanded="false" class="touch-target flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-base font-semibold text-ink hover:bg-atia-100/60 cursor-pointer">
                                <span>{{ $faq['q'] }}</span>
                                <span data-faq-icon class="text-xl font-normal text-atia-400 transition-transform shrink-0">+</span>
                            </button>
                            <div id="faq-{{ $idx }}" class="hidden border-t border-surface-border px-5 py-4 text-sm text-ink-secondary leading-relaxed">
                                {{ $faq['a'] }}
                            </div>
                        </div>
                    @endforeach
                </div>

            @elseif($slug === 'indirmeler')
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    <div class="atia-card p-6 flex flex-col justify-between">
                        <div>
                            <h2 class="text-lg font-bold text-ink">Uzak Destek Bağlantı Aracı</h2>
                            <p class="mt-2 text-sm text-ink-secondary">Teknik destek ekibimizin bilgisayarınıza güvenli bağlantı kurabilmesi için kullandığımız uzak erişim istemcisi.</p>
                        </div>
                        <a href="{{ $company['phone_href'] }}" class="mt-5 touch-target inline-flex items-center justify-center rounded-xl bg-atia-100 px-4 py-2.5 text-sm font-semibold text-atia-300 hover:bg-atia-200 transition-colors">
                            Destek Hattı: {{ $company['phone_display'] }}
                        </a>
                    </div>
                    <div class="atia-card p-6 flex flex-col justify-between">
                        <div>
                            <h2 class="text-lg font-bold text-ink">ATİA Güncel Kurulum Paketi</h2>
                            <p class="mt-2 text-sm text-ink-secondary">Mevcut lisanslı kullanıcılarımız için güncel sürüm ve barkod/terazi sürücü paketi.</p>
                        </div>
                        <a href="{{ route('page.iletisim') }}" class="mt-5 touch-target inline-flex items-center justify-center rounded-xl border border-surface-border bg-surface-canvas px-4 py-2.5 text-sm font-semibold text-ink hover:bg-atia-100 transition-colors">
                            Lisans Güncelleme Talebi
                        </a>
                    </div>
                    <div class="atia-card p-6 flex flex-col justify-between">
                        <div>
                            <h2 class="text-lg font-bold text-ink">E-İmza & Mali Mühür Sürücüleri</h2>
                            <p class="mt-2 text-sm text-ink-secondary">USB token ve akıllı kart okuyucu kurulum adımları için teknik ekibimizden destek alabilirsiniz.</p>
                        </div>
                        <a href="{{ route('page.dokumantasyon') }}" class="mt-5 touch-target inline-flex items-center justify-center rounded-xl border border-surface-border bg-surface-canvas px-4 py-2.5 text-sm font-semibold text-ink hover:bg-atia-100 transition-colors">
                            Kurulum Rehberi
                        </a>
                    </div>
                </div>

            @elseif($slug === 'iletisim')
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                    <div class="lg:col-span-5 space-y-5">
                        <div class="rounded-2xl border border-surface-border bg-surface-card p-6 space-y-4">
                            <h2 class="text-lg font-bold text-ink">İletişim Kanalları</h2>
                            <div class="space-y-3 text-sm">
                                <div>
                                    <div class="text-xs font-semibold text-ink-secondary">Telefon</div>
                                    <a href="{{ $company['phone_href'] }}" class="mt-1 inline-block text-lg font-bold text-atia-400 hover:text-atia-300 tabular-nums">{{ $company['phone_display'] }}</a>
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-ink-secondary">E-Posta</div>
                                    <a href="mailto:{{ $company['email'] }}" class="mt-1 inline-block font-semibold text-ink hover:text-atia-300">{{ $company['email'] }}</a>
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-ink-secondary">Adres</div>
                                    <p class="mt-1 text-ink-secondary">{{ $company['address'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-7">
                        <div class="rounded-3xl border border-surface-border bg-surface-card p-6 sm:p-8 shadow-xl shadow-black/40">
                            @if(session('contact_success'))
                                <div class="mb-6 rounded-xl border border-atia-400/50 bg-atia-100 p-4 text-sm font-medium text-ink" role="status">
                                    {{ session('contact_success') }}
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

                            <form method="POST" action="{{ route('contact.submit') }}" class="space-y-4">
                                @csrf
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="c_name" class="block text-sm font-semibold text-ink">Ad Soyad *</label>
                                        <input type="text" id="c_name" name="full_name" value="{{ old('full_name') }}" required
                                            class="mt-1.5 block w-full rounded-xl border border-surface-border bg-surface-canvas px-4 py-3 text-sm text-ink placeholder:text-ink-secondary/85 focus:border-atia-400 focus:outline-none">
                                    </div>
                                    <div>
                                        <label for="c_phone" class="block text-sm font-semibold text-ink">Telefon *</label>
                                        <input type="tel" id="c_phone" name="phone" value="{{ old('phone') }}" required
                                            class="mt-1.5 block w-full rounded-xl border border-surface-border bg-surface-canvas px-4 py-3 text-sm text-ink placeholder:text-ink-secondary/85 focus:border-atia-400 focus:outline-none tabular-nums">
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="c_email" class="block text-sm font-semibold text-ink">E-Posta</label>
                                        <input type="email" id="c_email" name="email" value="{{ old('email') }}"
                                            class="mt-1.5 block w-full rounded-xl border border-surface-border bg-surface-canvas px-4 py-3 text-sm text-ink placeholder:text-ink-secondary/85 focus:border-atia-400 focus:outline-none">
                                    </div>
                                    <div>
                                        <label for="c_subject" class="block text-sm font-semibold text-ink">Konu *</label>
                                        <input type="text" id="c_subject" name="subject" value="{{ old('subject') }}" required
                                            class="mt-1.5 block w-full rounded-xl border border-surface-border bg-surface-canvas px-4 py-3 text-sm text-ink placeholder:text-ink-secondary/85 focus:border-atia-400 focus:outline-none"
                                            placeholder="Satış, destek, bayilik...">
                                    </div>
                                </div>
                                <div>
                                    <label for="c_message" class="block text-sm font-semibold text-ink">Mesajınız *</label>
                                    <textarea id="c_message" name="message" rows="4" required
                                        class="mt-1.5 block w-full rounded-xl border border-surface-border bg-surface-canvas px-4 py-3 text-sm text-ink placeholder:text-ink-secondary/85 focus:border-atia-400 focus:outline-none">{{ old('message') }}</textarea>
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

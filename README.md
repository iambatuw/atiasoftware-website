<div align="center">
  <img src="public/images/atia-logo.png" alt="ATİA Yazılım" height="56">
  <h1>ATİA Yazılım Kurumsal Web Uygulaması</h1>
  <p>Laravel 13, Tailwind CSS v4 ve GSAP tabanlı ticari yazılım, E-Dönüşüm ve kurumsal tanıtım platformu.</p>
</div>

---

## Genel Bakış

Bu depo, **ATİA Yazılım** kurumsal web sitesinin sıfırdan geliştirilen Laravel sürümünü içerir. Ticari yazılım modülleri, GİB uyumlu E-Dönüşüm hizmetleri, sektör çözümleri, demo talep akışı ve kurumsal bilgi sayfaları tek bir responsive mimaride sunulur.

### Kullanılan Teknolojiler

- **Arka Uç:** PHP 8.3+, Laravel 13 (`routes/web.php`, `PageController`, `Catalog`)
- **Ön Yüz & Stil:** Blade Bileşenleri, Tailwind CSS v4, Manrope Yerel Font Derlemesi (`Vite`)
- **Animasyon & Etkileşim:** GSAP (`gsap.matchMedia`, `gsap.timeline`, `ScrollTrigger`, `gsap.quickTo`)
- **Tasarım Sistemi:** Gece Mavisi (`#08192C`) ve Derin Lacivert (`#05111E`) göz yormayan koyu arayüz (`DESIGN.md`)
- **Test:** PHPUnit Feature Tests (`tests/Feature/WebsitePagesTest.php`)

---

## Sayfa ve Modül Yapısı

| Kategori | Rotalar | Açıklama |
| --- | --- | --- |
| **Ana Sayfa** | `/` | Ürün vitrini, 7 modüllü etkileşimli geçiş, vizyon alanı ve iş akışı |
| **Ticari Yazılımlar** | `/urunler/{slug}` ve doğrudan kısa yollar (`/on-muhasebe`, `/hizli-satis`, `/adisyon-takip`, `/uretim`, `/teknik-servis`, `/tekstil-yonetimi`) | Her ürün için süreç, modül kırılımı ve temel yetenek özeti |
| **E-Dönüşüm** | `/e-donusum`, `/e-donusum/{slug}` ve doğrudan kısa yollar (`/e-fatura`, `/mali-muhur`, `/e-arsiv-fatura`, `/e-irsaliye` vb.) | Mali Mühür dahil 16 GİB uyumlu dijital belge hizmeti |
| **Çözümler** | `/cozumler/{slug}` (`/donanim-satisi`, `/bulut-yedekleme`, `/internet-guvenligi`, `/pos-cozumleri`) | Donanım, yedekleme, ağ güvenliği ve Paygo / Hugin POS çözümleri |
| **Demo & İletişim** | `/demo` (`GET`/`POST`), `/iletisim` (`GET`/`POST`) | Doğrulamalı form gönderimi ve bildirim akışı |
| **Kurumsal & Destek** | `/hakkimizda`, `/atia-bayisi-olun`, `/banka-hesaplarimiz`, `/aydinlatma-metni`, `/kariyer`, `/dokumantasyon`, `/indirmeler` | 2026 güncel KVKK aydınlatma metni, SSS ve kurumsal sayfalar |

---

## Kurulum ve Çalıştırma

### Gereksinimler

- PHP 8.3 veya üzeri
- Composer 2+
- Node.js 20+ ve npm

### Yerel Kurulum Adımları

```sh
git clone https://github.com/iambatuw/atiasoftware-website.git
cd atiasoftware-website

composer install
npm install

copy .env.example .env
php artisan key:generate
```

### Geliştirme ve Üretim Derlemesi

```sh
# Ön yüz varlıklarını geliştirme modunda izle
npm run dev

# Yerel Laravel sunucusunu başlat
php artisan serve

# Üretim derlemesi al
npm run build
```

---

## Test ve Kalite Kontrol

```sh
# Tüm özellik testlerini çalıştır
php artisan test tests/Feature/WebsitePagesTest.php
```

- `tests/Feature/WebsitePagesTest.php` tüm ana rotaların HTTP 200 döndürdüğünü, güncel telefon numarasını (`+90 (282) 654 23 93`) içerdiğini ve `/demo` ile `/iletisim` formlarının doğrulama/kayıt adımlarını test eder.

---

## İletişim Bilgileri

- **Telefon:** `+90 (282) 654 23 93`
- **E-Posta:** `info@atiasoft.net`
- **Merkez Ofis:** Şeyh Sinan, Hacı Salih Sk. 8B, 59850 Çorlu/Tekirdağ

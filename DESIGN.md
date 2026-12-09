# ATİA Yazılım Tasarım Sistemi

## Görsel Kimlik ve Renk Paleti
- **Ana Zemin (Göz Almayan Açık Mavi-Buz):** `#DFECFA` ve `#E8F2FC` (sert `#FFFFFF` kullanımı yasaktır).
- **Yükseltilmiş Yüzey:** `#F4F8FD` (yumuşak mavi kırık inci tonu).
- **Marka Mavisi (Logo Kaynaklı):** `#1B85C4` (vurgu), `#136BA1` (birincil butonlar, WCAG AA ≥ 4.5:1 kontrast), `#0F5582` (etkileşimli koyu mavi).
- **Tipografi Mürekkebi:** `#0B1B2B` (ana metin), `#354A60` (ikincil metin).
- **Kenarlık:** `#C4DAF0`.

## Tipografi
- **Yazı Tipi:** `Manrope` (yerel Vite derlemesi üzerinden sunulur, Türkçe karakter tam destekli).
- **Başlıklar:** Akışkan `clamp()` ölçeği, `text-wrap: balance`, sıkı harf aralığı (`-0.025em` / `-0.03em`).
- **Sayısal Veriler:** `tabular-nums` (telefon numaraları, tutarlar, adetler).

## Kompozisyon ve Hareket Kuralları
1. **Kart Grid Yasağı:** Tekrarlayan 2'li veya 3'lü eşit kutu/kart dizilimleri kullanılmaz. Her bölüm farklı bir editoryal düzen (yatay kaydırmalı ürün şeridi, etkileşimli süreç sahnesi, asimetrik vitrin) kullanır.
2. **İç İçe Kart Yasağı:** Kutu içinde kenarlıklı kutu oluşturulmaz; hiyerarşi boşluk, tipografi ve ince çizgilerle kurulur.
3. **Animasyon:** `IntersectionObserver` tabanlı yumuşak kaydırma geçişleri, yatay şerit akışı, etkileşimli iş akışı adımları ve `prefers-reduced-motion` uyumu.
4. **Mobil Öncelik:** Yatay taşma yok, tüm dokunma hedefleri en az 44x44px, mobilde parmakla kaydırılabilir ürün şeridi ve tam ekran çekmece menü.

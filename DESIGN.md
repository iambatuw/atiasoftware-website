# ATİA Yazılım Tasarım Sistemi

## Renk Paleti (Göz Almayan İnci Beyazı ve Açık Mavi)
- **Ana Zemin:** `#F5F5F7` (göz almayan yumuşak inci beyazı).
- **İkincil Bölüm Zemini:** `#EAEFF5` (sakin açık gri-mavi).
- **Yükseltilmiş Sahne Yüzeyi:** `#FCFDFF` (saten kırık beyaz).
- **Marka Mavisi:** `#1B85C4` (ATİA logo mavisi), `#0F6299` (birincil aksiyon rengi, WCAG AA ≥ 5.5:1 kontrast).
- **Metin Mürekkebi:** `#1D1D1F` (ana başlık ve gövde), `#51565E` (ikincil açıklama).
- **Kenarlık:** `#DCE3EC`.

## Tipografi ve Okunabilirlik
- **Yazı Tipi:** `Manrope` (yerel Vite derlemesi üzerinden sunulur).
- **Başlıklar:** Akışkan `clamp()` ölçeği, `text-wrap: balance`, `-0.03em` harf aralığı.
- **Sayısal Veriler:** `tabular-nums`.

## Düzen ve Animasyon İlkeleri
1. **Tek Satır Üst Menü:** Çift katmanlı üst bar kullanılmaz; tek satırlı, 56px yüksekliğinde buzlu üst gezinme çubuğu kullanılır.
2. **Sahte Dashboard ve Kart Kalıbı Yasağı:** Tekrarlayan 2'li veya 3'lü kutu dizilimleri ya da sahte KPI tabloları kullanılmaz.
3. **GSAP Hareket Kurgusu:** İlk ekran açılış koreografisi, ScrollTrigger ile yapışkan (sticky) bölüm akışı, etkileşimli sahne geçişleri ve `prefers-reduced-motion` uyumu sağlanır.
4. **Mobil Uyumluluk:** Yatay taşma yok, en az 44x44px dokunma hedefleri ve tam ekran mobil çekmece menü.

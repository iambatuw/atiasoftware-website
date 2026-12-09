# ATİA Yazılım Tasarım Sistemi

## Renk Paleti (Gece Mavisi ve Derin Lacivert Koyu Tema)
- **Ana Zemin:** `#08192C` (göz yormayan derin gece mavisi).
- **İkincil Yüzeyler:** `#0D2238` ve `#0C2035` (tonal derinlik için çelik lacivert bölüm zeminleri).
- **Yükseltilmiş Kart ve Form Yüzeyi:** `#112A45` (çelik mavisi kartlar, açılır menüler ve etkileşim panelleri; sıfır beyaz parlama).
- **Kenarlık ve Ayraçlar:** `#1E4066` (koyu yüzeyler üzerinde ince çelik mavisi ayraç çizgileri).
- **Marka ve Açık Mavi Vurgular:** `#0D6DA8` (birincil aksiyon düğmesi), `#0A588A` (üzerine gelme rengi), `#4FB2EE` ve `#7CC4F8` (koyu zeminde yüksek kontrastlı açık mavi metin vurguları).
- **Derin Odak Sahnesi:** `#05111E` (vizyon ve kaydırma tabanlı slogan açılış alanı).
- **Metin Mürekkebi:** `#EBF3FC` (yumuşak buz beyazı ana metin), `#9DB6D1` (ikincil çelik gri-mavi metin).

## Tipografi
- **Yazı Tipi:** `Manrope` (yerel Vite derlemesi üzerinden sunulur).
- **Ölçek:** Tailwind tipografi basamakları (`text-xs` ila `text-6xl`), başlıklarda `text-wrap: balance`, gövdede `text-wrap: pretty`, rakamlarda `tabular-nums`.

## Kompozisyon ve Hareket
1. **Yüzen Cam Hap Gezinme Çubuğu:** Üst kenardan ayrılmış, `backdrop-filter: blur(18px)` efektli tek satır menü.
2. **Çok Katmanlı Hero Sahnesi:** Ana masaüstü arayüzü, sol altta POS terminali ve sağ altta mobil eşlikçi katmanıyla derinlikli ürün vitrini; hero alanında telefon numarası kalabalığı yer almaz.
3. **Kelime Bazlı Slogan Açılışı:** Derin lacivert vizyon bölümünde kaydırmaya bağlı kelime kelime aydınlanan slogan.
4. **Yapışkan İş Akışı:** Sabah satıştan akşam E-Fatura kapanışına kadar 3 adımlı etkileşimli süreç.

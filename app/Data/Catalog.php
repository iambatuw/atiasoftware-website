<?php

namespace App\Data;

class Catalog
{
    public const COMPANY = [
        'brand' => 'ATİA Yazılım',
        'legal_name' => 'Aksiyon Bilişim İletişim Özel Eğitim ve Mimarlık Hizmetleri San. Tic. Ltd. Şti.',
        'phone_display' => '+90 (212) 909 49 56',
        'phone_href' => 'tel:+902129094956',
        'email' => 'info@atiasoft.net',
        'address' => 'Hacı Salih Sk. No:6, 59850 Çorlu / Tekirdağ',
        'founded_year' => 2003,
    ];

    /**
     * Kuruluş yılından güncel yıla kadar dinamik telif hakkı yıl aralığını döndürür.
     */
    public static function copyrightYears(): string
    {
        $founded = (int) self::COMPANY['founded_year'];

        return $founded . ' - ' . max($founded, (int) now()->year);
    }

    /**
     * Ana yazılım ürünleri.
     */
    public static function products(): array
    {
        return [
            'on-muhasebe' => [
                'slug' => 'on-muhasebe',
                'name' => 'Ön Muhasebe',
                'headline' => 'Cari, stok, kasa ve faturayı tek ekranda yönetin.',
                'summary' => 'Ticari işletmelerin günlük finansal akışını hatasız takip etmesi için geliştirilen masaüstü ve bulut uyumlu ön muhasebe yazılımı.',
                'audience' => 'Toptan ve perakende satış yapan KOBİ\'ler, ticari işletmeler ve muhasebe ekipleri',
                'highlights' => [
                    'Sınırsız cari hesap, vade ve risk limiti takibi',
                    'Çoklu depo, barkod, seri/lot ve kritik stok uyarıları',
                    'Kasa, banka, çek ve senet hareketlerinin anlık mutabakatı',
                    'GİB uyumlu E-Fatura, E-Arşiv ve E-İrsaliye entegrasyonu',
                ],
                'modules' => [
                    [
                        'title' => 'Cari Hesap ve Vade Yönetimi',
                        'description' => 'Müşteri ve tedarikçi bakiyelerini, vadesi yaklaşan alacakları ve tahsilat geçmişini tek bakışta görün.',
                        'items' => ['Detaylı cari ekstre ve PDF/Excel paylaşımı', 'Otomatik vade farkı ve risk limiti uyarısı', 'Plasiyer bazlı tahsilat ve ciro raporları'],
                    ],
                    [
                        'title' => 'Stok, Depo ve Fiyatlandırma',
                        'description' => 'Farklı şube ve depolar arası transferleri yönetin, döviz bazlı veya kampanyalı fiyat listeleri tanımlayın.',
                        'items' => ['Barkodlu hızlı stok sayımı', 'Minimum stok seviyesi bildirimi', 'Çoklu birim (adet, koli, kg, metre) desteği'],
                    ],
                    [
                        'title' => 'Kasa, Banka ve Çek/Senet',
                        'description' => 'Nakit akışınızı gün sonu raporlarıyla kapatın; portföydeki ve bankadaki çeklerinizi vade sırasına göre izleyin.',
                        'items' => ['Çoklu döviz kasası (TL, USD, EUR)', 'Banka hesap hareketleri ve POS komisyon takibi', 'Çek/senet ciro, tahsil ve iade işlemleri'],
                    ],
                    [
                        'title' => 'Tek Tıkla E-Fatura ve E-Arşiv',
                        'description' => 'Kestiğiniz faturaları programdan çıkmadan GİB sistemine iletin, gelen faturaları otomatik stok ve cariye işleyin.',
                        'items' => ['Gelen faturadan tek tuşla alış faturası oluşturma', 'Otomatik E-Arşiv e-posta ve SMS gönderimi', 'Fatura tasarım şablonlarını özelleştirme'],
                    ],
                ],
                'preview' => [
                    'window_title' => 'ATİA Ön Muhasebe | Günlük Finans Özeti',
                    'kpis' => [
                        ['label' => 'Günlük Tahsilat', 'value' => '148.420,00 ₺'],
                        ['label' => 'Açık Alacak', 'value' => '312.900,00 ₺'],
                        ['label' => 'Kritik Stok', 'value' => '7 Kalem'],
                    ],
                    'rows' => [
                        ['code' => 'CAR-1042', 'title' => 'Marmara Yapı Market Ltd.', 'meta' => 'E-Fatura • Vade: 15 Gün', 'amount' => '+42.600,00 ₺'],
                        ['code' => 'CAR-1089', 'title' => 'Trakya Gıda Dağıtım A.Ş.', 'meta' => 'Havale Tahsilatı • Akbank', 'amount' => '+28.150,00 ₺'],
                        ['code' => 'STK-4410', 'title' => 'Alüminyum Profil 40x40', 'meta' => 'Ana Depo • 14 Adet Kaldı', 'amount' => 'Kritik Seviye'],
                    ],
                ],
            ],
            'hizli-satis' => [
                'slug' => 'hizli-satis',
                'name' => 'Hızlı Satış',
                'headline' => 'Kasa önünde sıra bekletmeyen barkodlu satış sistemi.',
                'summary' => 'Market, şarküteri, kırtasiye, yapı market ve perakende mağazalar için dokunmatik ekran, terazi ve yeni nesil ÖKC uyumlu satış çözümü.',
                'audience' => 'Marketler, büfeler, şarküteriler, mağazalar ve perakende zincirleri',
                'highlights' => [
                    'Dokunmatik ekran ve klavye kısayolları ile saniyeler içinde satış',
                    'Barkod okuyucu, barkodlu terazi ve yazarkasa POS entegrasyonu',
                    'Müşteri bekletme, parçalı ödeme (nakit + kart) ve veresiye takibi',
                    'İnternet kesilse bile kesintisiz offline satış ve otomatik senkronizasyon',
                ],
                'modules' => [
                    [
                        'title' => 'Dokunmatik Kasa Arayüzü',
                        'description' => 'Barkodsuz ürünler için görsel hızlı tuş grupları oluşturun, kasiyer eğitim süresini dakikalara indirin.',
                        'items' => ['Özelleştirilebilir kategori ve ürün tuşları', 'Aynı anda birden fazla sepet bekletme', 'Anlık fiyat gör ve indirim yetki kontrolü'],
                    ],
                    [
                        'title' => 'Terazi ve Donanım Uyumluluğu',
                        'description' => 'Onlineda ve offlineda barkodlu terazilerle haberleşir; fiş yazıcı, müşteri ekranı ve para çekmecesini doğrudan yönetir.',
                        'items' => ['CAS, Digi, Bizerba terazi protokolleri', 'Yeni nesil ÖKC / EFT-POS bağlantısı', 'Raf etiketi ve barkod tasarım aracı'],
                    ],
                    [
                        'title' => 'Gün Sonu ve Kasiyer Denetimi',
                        'description' => 'Vardiya bazlı kasa sayımı, iptal/iade logları ve şube bazlı anlık ciro takibi ile fireyi önleyin.',
                        'items' => ['Kasiyer yetki ve iskonto sınırları', 'Saatlik satış yoğunluğu analizi', 'Merkez ofisten çoklu şube izleme'],
                    ],
                ],
                'preview' => [
                    'window_title' => 'ATİA Hızlı Satış | Kasa 01 (Aktif)',
                    'kpis' => [
                        ['label' => 'Vardiya Cirosu', 'value' => '64.890,50 ₺'],
                        ['label' => 'Kesilen Fiş', 'value' => '218 Adet'],
                        ['label' => 'Ortalama Sepet', 'value' => '297,66 ₺'],
                    ],
                    'rows' => [
                        ['code' => '8690504011', 'title' => 'Organik Tam Yağlı Süt 1L (x4)', 'meta' => 'KDV %1 • Barkodlu', 'amount' => '178,00 ₺'],
                        ['code' => '2700145008', 'title' => 'Ezine İnek Peyniri (0,640 kg)', 'meta' => 'Terazi • Otomatik Gramaj', 'amount' => '243,20 ₺'],
                        ['code' => 'ÖDEME', 'title' => 'Parçalı Tahsilat (Nakit + Kredi Kartı)', 'meta' => 'ÖKC Onaylı • Fiş #0219', 'amount' => '421,20 ₺'],
                    ],
                ],
            ],
            'adisyon-takip' => [
                'slug' => 'adisyon-takip',
                'name' => 'Adisyon Takip',
                'headline' => 'Masa, mutfak ve paket servisi tek akışta birleştirin.',
                'summary' => 'Restoran, kafe, pastane ve bistro işletmeleri için masa düzeni, mutfak yazıcısı, QR menü ve kurye takibi sunan adisyon sistemi.',
                'audience' => 'Restoranlar, kafeler, fırınlar, pastaneler ve paket servis noktaları',
                'highlights' => [
                    'Kat ve bahçe krokisine göre görsel masa durumu',
                    'Garson mobil el terminali ve mutfak/bar yazıcı yönlendirmesi',
                    'Caller ID ile arayan müşteriyi tanıma ve paket servis fişi',
                    'Alman usulü hesap bölme, masa birleştirme ve aktarma',
                ],
                'modules' => [
                    [
                        'title' => 'Masa ve Salon Yönetimi',
                        'description' => 'Boş, dolu ve hesap bekleyen masaları renk kodlarıyla izleyin; tek dokunuşla masa taşıyın veya birleştirin.',
                        'items' => ['Kat, teras ve bahçe yerleşim editörü', 'Kısmi ödeme ve ürün bazlı hesap bölme', 'Kuver ve servis ücreti kuralları'],
                    ],
                    [
                        'title' => 'Mutfak ve Paket Servis Akışı',
                        'description' => 'İçecek siparişleri bara, sıcaklar mutfağa otomatik yönlendirilir; telefon çaldığında müşteri adresi ekrana gelir.',
                        'items' => ['Caller ID cihazı ile anında müşteri kaydı', 'Kurye zimmet ve günlük tahsilat hesabı', 'QR menü ile temassız menü görüntüleme'],
                    ],
                    [
                        'title' => 'Reçete ve Maliyet Düşümü',
                        'description' => 'Satılan her porsiyonun hammaddesini stoktan otomatik düşerek gerçek karlılığınızı hesaplayın.',
                        'items' => ['Porsiyon bazlı ürün reçeteleri', 'Günlük maliyet ve fire raporları', 'Popüler ve düşük karlı ürün analizi'],
                    ],
                ],
                'preview' => [
                    'window_title' => 'ATİA Adisyon | Bahçe & Salon',
                    'kpis' => [
                        ['label' => 'Açık Masa', 'value' => '14 / 24'],
                        ['label' => 'Aktif Paket', 'value' => '5 Sipariş'],
                        ['label' => 'Masa Cirosu', 'value' => '38.750,00 ₺'],
                    ],
                    'rows' => [
                        ['code' => 'MASA-B4', 'title' => 'Bahçe 4 • 4 Kişilik', 'meta' => 'Süre: 42 dk • Mutfak Hazır', 'amount' => '1.480,00 ₺'],
                        ['code' => 'MASA-S2', 'title' => 'Salon 2 • Hesap İstendi', 'meta' => 'Parçalı Ödeme Bekleniyor', 'amount' => '860,00 ₺'],
                        ['code' => 'PKT-091', 'title' => 'Atatürk Mah. (Caller ID)', 'meta' => 'Kurye: Ahmet Y. • Yolda', 'amount' => '540,00 ₺'],
                    ],
                ],
            ],
            'uretim' => [
                'slug' => 'uretim',
                'name' => 'Üretim',
                'headline' => 'Hammaddeden mamule her aşamayı maliyetle birlikte izleyin.',
                'summary' => 'Üretim yapan işletmeler için ürün ağacı (BOM), iş emri, fason takibi, fire analizi ve gerçek birim maliyet hesaplama modülü.',
                'audience' => 'İmalat atölyeleri, makine, gıda, plastik ve ambalaj üreticileri',
                'highlights' => [
                    'Çok seviyeli ürün reçetesi (BOM) ve alternatif hammadde tanımı',
                    'İş emri planlama, istasyon bazlı üretim ilerleyişi',
                    'Planlanan ve gerçekleşen hammadde/işçilik maliyet karşılaştırması',
                    'Minimum stok ve sipariş ihtiyacına göre otomatik satınalma önerisi',
                ],
                'modules' => [
                    [
                        'title' => 'Ürün Ağacı ve Reçete',
                        'description' => 'Yarı mamul ve mamul reçetelerini standartlaştırın; hammadde fiyat değişimlerinin ürün maliyetine etkisini anında görün.',
                        'items' => ['Çok kademeli yarı mamul yapısı', 'Standart fire oranları tanımlama', 'Döviz bazlı maliyet simülasyonu'],
                    ],
                    [
                        'title' => 'İş Emri ve Atölye Takibi',
                        'description' => 'Müşteri siparişinden tek tuşla üretim emri açın, hangi işin hangi tezgahta olduğunu anlık takip edin.',
                        'items' => ['Üretim aşama durumları', 'Fason çıkış ve fason dönüş takibi', 'Lot ve seri numarası ile geriye dönük izlenebilirlik'],
                    ],
                ],
                'preview' => [
                    'window_title' => 'ATİA Üretim | İş Emirleri',
                    'kpis' => [
                        ['label' => 'Aktif İş Emri', 'value' => '18 Adet'],
                        ['label' => 'Tamamlanan', 'value' => '%82'],
                        ['label' => 'Birim Maliyet Sapma', 'value' => '+%1,2'],
                    ],
                    'rows' => [
                        ['code' => 'IE-2045', 'title' => 'Endüstriyel Pano Tip-B (100 Adet)', 'meta' => 'Montaj Hattı • %75 Tamamlandı', 'amount' => '124.500 ₺'],
                        ['code' => 'IE-2048', 'title' => 'Paslanmaz Gövde Sac Kesim', 'meta' => 'Fason Lazer • Teslim Bekliyor', 'amount' => '38.200 ₺'],
                        ['code' => 'MRP-12', 'title' => 'Bakır Bara 20x5 Satınalma Talebi', 'meta' => 'Rezerv Stoğun Altında', 'amount' => '120 Kg'],
                    ],
                ],
            ],
            'teknik-servis' => [
                'slug' => 'teknik-servis',
                'name' => 'Teknik Servis',
                'headline' => 'Cihaz kabulünden teslimata kadar şeffaf servis süreci.',
                'summary' => 'Bilgisayar, telefon, beyaz eşya, kombi ve endüstriyel cihaz servisleri için arıza kayıt, parça değişimi, garanti ve SMS bilgilendirme yazılımı.',
                'audience' => 'Yetkili ve özel teknik servisler, bakım-onarım ekipleri',
                'highlights' => [
                    'Seri no / IMEI bazlı cihaz geçmişi ve garanti süresi kontrolü',
                    'Otomatik durum değişikliği SMS ve WhatsApp bildirimleri',
                    'Kullanılan yedek parça ve işçilik kalemlerinin tek tıkla faturalanması',
                    'Teknisyen performans ve arıza türü raporlaması',
                ],
                'modules' => [
                    [
                        'title' => 'Servis Kabul ve İşlem Takibi',
                        'description' => 'Cihazı barkodlu servis fişiyle teslim alın, teknisyene atayın ve tüm parça değişimlerini kayıt altına alın.',
                        'items' => ['Müşteri cihaz aksesuar ve hasar notu', 'Onay bekleyen fiyat teklifi yönetimi', 'Garanti içi / garanti dışı ayrımı'],
                    ],
                    [
                        'title' => 'Otomatik Müşteri Bilgilendirme',
                        'description' => 'Cihaz onarıma alındığında veya teslime hazır olduğunda müşteriye otomatik bilgilendirme mesajı gönderin.',
                        'items' => ['Hazır şablonlu SMS bildirimleri', 'Barkodlu servis etiketi yazdırma', 'Servis fişinden doğrudan fatura kesme'],
                    ],
                ],
                'preview' => [
                    'window_title' => 'ATİA Teknik Servis | Atölye Panosu',
                    'kpis' => [
                        ['label' => 'Servisteki Cihaz', 'value' => '31 Adet'],
                        ['label' => 'Onay Bekleyen', 'value' => '6 Teklif'],
                        ['label' => 'Teslime Hazır', 'value' => '9 Cihaz'],
                    ],
                    'rows' => [
                        ['code' => 'SRV-8812', 'title' => 'Endüstriyel Barkod Yazıcı ZT411', 'meta' => 'Teknisyen: Murat K. • Kafa Değişimi', 'amount' => 'Teslime Hazır'],
                        ['code' => 'SRV-8819', 'title' => 'Dokunmatik POS Terminali 15"', 'meta' => 'SSD & Anakart Kontrolü', 'amount' => 'Onay Bekliyor'],
                        ['code' => 'SRV-8824', 'title' => 'El Terminali Batarya Modülü', 'meta' => 'Garanti Kapsamında', 'amount' => 'İşlemde'],
                    ],
                ],
            ],
            'tekstil-yonetimi' => [
                'slug' => 'tekstil-yonetimi',
                'name' => 'Tekstil Yönetimi',
                'headline' => 'Renk, beden, asorti ve fason süreçleri tek sistemde.',
                'summary' => 'Tekstil üreticileri ve konfeksiyon firmaları için kesim, dikim, ütü-paket, fason atölye takibi ve renk/beden matrisli stok yönetimi.',
                'audience' => 'Konfeksiyon üreticileri, örme/dokuma atölyeleri ve toptan tekstil firmaları',
                'highlights' => [
                    'Renk, beden ve asorti kırılımlı ürün kartları ve sipariş matrisi',
                    'Kesimhane, dikim, baskı/nakış ve ütü-paket fason takibi',
                    'Kumaş topu, parti/lot ve metraj/kg çift birim yönetimi',
                    'Model bazlı maliyetlendirme ve çeki listesi (packing list) oluşturma',
                ],
                'modules' => [
                    [
                        'title' => 'Renk ve Beden Matrisi',
                        'description' => 'Tek bir model altında tüm renk ve beden dağılımlarını tablo üzerinden girin, sipariş ve sevkiyatları asortili yönetin.',
                        'items' => ['S-M-L-XL ve numara bazlı hızlı giriş', 'Asorti bozma ve paketleme kuralları', 'Koleksiyon ve sezon bazlı karlılık'],
                    ],
                    [
                        'title' => 'Fason Atölye ve Çeki Listesi',
                        'description' => 'Dış atölyelere gönderilen kesilmiş parçaların adet, fire ve hakedişlerini tam doğrulukla takip edin.',
                        'items' => ['Fason irsaliyesi ve atölye bakiye hesabı', 'Koli içi adet dağılımı ve barkodlu çeki listesi', 'Kumaş sarfiyat ve pastal verimlilik raporu'],
                    ],
                ],
                'preview' => [
                    'window_title' => 'ATİA Tekstil | Model & Fason Takibi',
                    'kpis' => [
                        ['label' => 'Aktif Model', 'value' => '24 Koleksiyon'],
                        ['label' => 'Fason Atölyede', 'value' => '4.800 Adet'],
                        ['label' => 'Sevk Hazır', 'value' => '1.920 Adet'],
                    ],
                    'rows' => [
                        ['code' => 'MDL-409', 'title' => 'Oversize Pamuklu Sweatshirt', 'meta' => '4 Renk • S/M/L/XL • Dikimde', 'amount' => '1.200 Adet'],
                        ['code' => 'FSN-118', 'title' => 'Yıldız Konfeksiyon Atölyesi', 'meta' => 'Fason Dikim Hakedişi', 'amount' => '46.500 ₺'],
                        ['code' => 'PKT-302', 'title' => 'İhracat Çeki Listesi #044', 'meta' => '32 Koli • Barkodlu Onaylı', 'amount' => 'Sevke Hazır'],
                    ],
                ],
            ],
        ];
    }

    /**
     * E-Dönüşüm hizmetleri.
     */
    public static function eTransformation(): array
    {
        return [
            'e-fatura' => [
                'slug' => 'e-fatura',
                'name' => 'E-Fatura',
                'headline' => 'GİB standartlarında hızlı ve güvenli elektronik faturalama.',
                'summary' => 'Kağıt, baskı ve kargo maliyetlerini ortadan kaldıran, ATİA Ön Muhasebe ile tam entegre çalışan E-Fatura çözümü.',
                'benefits' => ['Gelen ve giden faturaları tek panelden yönetme', 'Otomatik muhasebeleştirme ve cari eşleştirme', '10 yıl yasal geçerli güvenli arşivleme'],
            ],
            'e-arsiv-fatura' => [
                'slug' => 'e-arsiv-fatura',
                'name' => 'E-Arşiv Fatura',
                'headline' => 'E-Fatura mükellefi olmayan tüm alıcılara dijital fatura.',
                'summary' => 'Son tüketiciye ve E-Fatura kapsamı dışındaki işletmelere düzenlenen faturaları elektronik ortamda oluşturun ve iletin.',
                'benefits' => ['Tek tıkla e-posta ve SMS ile fatura paylaşımı', 'GİB portalına göre çok daha hızlı toplu fatura kesimi', 'İptal ve itiraz süreçlerinin kolay takibi'],
            ],
            'e-irsaliye' => [
                'slug' => 'e-irsaliye',
                'name' => 'E-İrsaliye',
                'headline' => 'Sevkiyatlarınızı elektronik ortamda anlık belgeleyin.',
                'summary' => 'Mal sevkiyatında düzenlenen kağıt irsaliyenin birebir hukuki karşılığı olan E-İrsaliye ile lojistik süreçlerinizi hızlandırın.',
                'benefits' => ['Sevkiyat anında QR kodlu çıktı ve dijital iletim', 'İrsaliyeden tek tuşla E-Fatura oluşturma', 'Kabul, ret ve kısmi teslimat yanıtları'],
            ],
            'e-defter' => [
                'slug' => 'e-defter',
                'name' => 'E-Defter',
                'headline' => 'Yevmiye ve Kebir defterlerinizi GİB formatında hazırlayın.',
                'summary' => 'Elektronik imza veya mali mühür ile berat dosyalarınızı zamanında oluşturun, ikincil saklama güvenliğiyle arşivleyin.',
                'benefits' => ['Otomatik şema ve şematron kontrolü', 'GİB berat yükleme ve onay takibi', 'Yedekli güvenli saklama altyapısı'],
            ],
            'e-mustahsil' => [
                'slug' => 'e-mustahsil',
                'name' => 'E-Müstahsil',
                'headline' => 'Çiftçi ve üreticiden alımlarda dijital makbuz.',
                'summary' => 'Gerçek usulde vergiye tabi olmayan çiftçilerden yapılan mal alımlarında E-Müstahsil Makbuzu düzenleyin.',
                'benefits' => ['Stopaj ve Bağ-Kur kesintilerinin otomatik hesaplanması', 'Stok ve cari hesaba anında yansıma', 'Yasal geçerli elektronik saklama'],
            ],
            'e-bilet' => [
                'slug' => 'e-bilet',
                'name' => 'E-Bilet',
                'headline' => 'Yolcu taşımacılığı ve etkinlikler için elektronik bilet.',
                'summary' => 'Kara, deniz, hava taşımacılığı ve etkinlik organizasyonlarında GİB uyumlu E-Bilet düzenleyin.',
                'benefits' => ['QR kodlu hızlı biniş ve giriş doğrulama', 'Otomatik günlük GİB raporlaması', 'Online satış kanallarıyla API uyumu'],
            ],
            'e-doviz' => [
                'slug' => 'e-doviz',
                'name' => 'E-Döviz',
                'headline' => 'Yetkili müesseseler için dijital döviz alım-satım belgesi.',
                'summary' => 'Döviz büroları ve yetkili kuruluşlar için DAB ve DSB belgelerini elektronik ortamda düzenleme ve saklama çözümü.',
                'benefits' => ['TCMB ve GİB mevzuatına tam uyum', 'Anlık kur bilgisi ve gişe entegrasyonu', 'Hızlı belge sorgulama ve arşivleme'],
            ],
            'e-smm' => [
                'slug' => 'e-smm',
                'name' => 'E-SMM',
                'headline' => 'Serbest meslek erbapları için elektronik makbuz.',
                'summary' => 'Avukat, mali müşavir, doktor, mimar ve danışmanlar için E-Serbest Meslek Makbuzu düzenleme platformu.',
                'benefits' => ['KDV ve stopaj oranlarının otomatik hesabı', 'Müvekkil/danışana otomatik PDF gönderimi', 'Aylık gelir ve kesinti özet raporları'],
            ],
            'e-mutabakat' => [
                'slug' => 'e-mutabakat',
                'name' => 'E-Mutabakat',
                'headline' => 'BA/BS ve cari bakiye mutabakatlarını dakikalar içinde kapatın.',
                'summary' => 'Telefon ve faks trafiğine son verin; toplu e-posta ve SMS ile müşterilerinizden tek tıkla mutabakat onayı alın.',
                'benefits' => ['Toplu BA, BS ve cari bakiye gönderimi', 'Mutabık değilim durumunda otomatik ekstre paylaşımı', 'Yanıtlanan ve bekleyen carilerin canlı takibi'],
            ],
            'kep' => [
                'slug' => 'kep',
                'name' => 'KEP (Kayıtlı Elektronik Posta)',
                'headline' => 'Resmi yazışmalarınız için hukuken geçerli dijital tebligat.',
                'summary' => 'Gönderim ve okunma zamanı delillendirilen KEP sistemi ile sözleşme, ihbar, mutabakat ve resmi bildirimlerinizi güvenle gönderin.',
                'benefits' => ['Hukuki delil niteliğinde zaman damgalı iletim', 'Fiziksel posta ve noter masraflarında tasarruf', 'Mobil ve web üzerinden kolay erişim'],
            ],
            'e-imza' => [
                'slug' => 'e-imza',
                'name' => 'E-İmza',
                'headline' => 'Islak imza ile aynı hukuki geçerliliğe sahip dijital imza.',
                'summary' => 'E-Devlet, MERSİS, UYAP, EKAP ve e-dönüşüm işlemleriniz için 1, 2 ve 3 yıllık nitelikli elektronik sertifika temini.',
                'benefits' => ['Aynı gün hızlı aktivasyon ve kurulum desteği', 'Tüm kamu portallarıyla %100 uyumluluk', 'USB token ve sürücü kurulum yardımı'],
            ],
            'e-bordro' => [
                'slug' => 'e-bordro',
                'name' => 'E-Bordro',
                'headline' => 'Personel maaş bordrolarını KEP ve SMS onayıyla iletin.',
                'summary' => 'Her ay yüzlerce sayfa bordro basıp imza toplamak yerine çalışanlarınıza yasal geçerli dijital bordro gönderin.',
                'benefits' => ['Personel bazlı şifreli veya KEP üzerinden teslimat', 'Okundu ve onaylandı kayıtlarının arşivlenmesi', 'İK departmanında ciddi zaman tasarrufu'],
            ],
            'e-belge-yonetim-sistemi-ebys' => [
                'slug' => 'e-belge-yonetim-sistemi-ebys',
                'name' => 'E-Belge Yönetim Sistemi (EBYS)',
                'headline' => 'Kurum içi yazışma, onay ve arşiv süreçlerini dijitalleştirin.',
                'summary' => 'Gelen-giden evrak kayıtları, paraf/imza hiyerarşisi ve doküman versiyonlamasını merkezi olarak yönetin.',
                'benefits' => ['E-İmza ile belge onay akışları', 'Yetki bazlı erişim ve tam metin arama', 'Fiziksel arşiv ihtiyacını sıfırlama'],
            ],
            'e-beyanname' => [
                'slug' => 'e-beyanname',
                'name' => 'E-Beyanname',
                'headline' => 'Vergi beyannamelerini düzenli ve hatasız hazırlayın.',
                'summary' => 'Muhasebe verilerinizle uyumlu şekilde beyanname hazırlık ve kontrol süreçlerinizi kolaylaştıran dijital çözüm.',
                'benefits' => ['Dönem bazlı beyanname takvim kontrolü', 'Hızlı veri aktarımı ve tutarlılık denetimi', 'Tahakkuk ve ödeme belgelerinin arşivlenmesi'],
            ],
            'personel-tesvik-sistemi' => [
                'slug' => 'personel-tesvik-sistemi',
                'name' => 'Personel Teşvik Sistemi',
                'headline' => 'SGK teşviklerinden eksiksiz yararlanın.',
                'summary' => 'İşletmenizin yararlanabileceği güncel SGK istihdam teşviklerini personel bazında analiz ederek maksimum prim indirimi sağlayın.',
                'benefits' => ['Personel bazlı en avantajlı teşvik kanunu önerisi', 'Geriye dönük teşvik kontrolü ve raporlama', 'Aylık otomatik SGK maliyet optimizasyonu'],
            ],
        ];
    }

    /**
     * Donanım, güvenlik ve tamamlayıcı çözümler.
     */
    public static function solutions(): array
    {
        return [
            'donanim-satisi' => [
                'slug' => 'donanim-satisi',
                'name' => 'Donanım Satışı',
                'headline' => 'Yazılımla tam uyumlu POS, barkod ve terazi donanımları.',
                'summary' => 'Dokunmatik POS bilgisayarları, barkod okuyucular, fiş/etiket yazıcılar, el terminalleri ve barkodlu terazilerde kurulum dahil anahtar teslim tedarik.',
                'features' => ['Endüstriyel dokunmatik POS terminalleri', '1D/2D kablolu ve kablosuz barkod okuyucular', 'Termal fiş ve barkod etiket yazıcılar', 'Kurulum, sürücü ayarı ve yerinde teknik destek'],
            ],
            'e-ticaret' => [
                'slug' => 'e-ticaret',
                'name' => 'Platin Market E-Ticaret',
                'headline' => 'Fiziki mağaza stoğunuzu online satışla eşzamanlı yönetin.',
                'summary' => 'ATİA Ön Muhasebe ve Stok altyapınızla entegre çalışan e-ticaret çözümü sayesinde ürün, fiyat ve siparişleri çift taraflı senkronize edin.',
                'features' => ['Otomatik stok ve fiyat güncellemesi', 'Gelen web siparişlerinin anında faturalanması', 'Pazaryeri ve kargo entegrasyon desteği', 'Mobil uyumlu modern mağaza vitrini'],
            ],
            'bulut-yedekleme' => [
                'slug' => 'bulut-yedekleme',
                'name' => 'Bulut Yedekleme',
                'headline' => 'Ticari verilerinizi fidye yazılımlarına ve arızalara karşı koruyun.',
                'summary' => 'Muhasebe veritabanlarınız ve kritik şirket dosyalarınız belirlediğiniz saatlerde şifrelenerek otomatik bulut sunucularına yedeklenir.',
                'features' => ['Otomatik zamanlanmış günlük yedekleme', 'Şifreli transfer ve versiyonlu geri dönüş', 'Disk arızası veya virüs durumunda hızlı kurtarma', '7/24 izlenen yedekleme sağlığı'],
            ],
            'internet-guvenligi' => [
                'slug' => 'internet-guvenligi',
                'name' => 'Mikrotik & Ağ Güvenliği',
                'headline' => 'Şirket ağınız için profesyonel firewall ve VPN yönetimi.',
                'summary' => 'Çoklu şube bağlantıları, misafir Wi-Fi yönetimi, 5651 loglama ve siber saldırılara karşı Mikrotik tabanlı ağ güvenliği kurulumları.',
                'features' => ['5651 sayılı kanuna uygun loglama', 'Şubeler arası güvenli site-to-site VPN', 'Bant genişliği ve uygulama filtreleme', 'Yedekli internet hattı (failover) kurulumu'],
            ],
            'paygo-odeme-sistemleri' => [
                'slug' => 'paygo-odeme-sistemleri',
                'name' => 'Paygo Ödeme Sistemleri',
                'headline' => 'Yeni nesil yazarkasa POS cihazlarıyla entegre tahsilat.',
                'summary' => 'ATİA Hızlı Satış ve Adisyon yazılımlarıyla doğrudan haberleşen Paygo ödeme terminalleri ile tutar hatası olmadan tahsilat yapın.',
                'features' => ['Kasadan POS\'a otomatik tutar gönderimi', 'Temassız, QR ve tüm banka kartları desteği', 'Tek cihazda yazarkasa + banka POS rahatlığı', 'Hızlı kurulum ve aktif saha desteği'],
            ],
        ];
    }

    /**
     * Kurumsal ve Destek sayfaları.
     */
    public static function corporatePages(): array
    {
        return [
            'hakkimizda' => [
                'slug' => 'hakkimizda',
                'title' => 'Hakkımızda',
                'subtitle' => '2003 yılından bu yana işletmelerin dijital omurgasını kuruyoruz.',
            ],
            'atia-bayisi-olun' => [
                'slug' => 'atia-bayisi-olun',
                'title' => 'ATİA Bayisi Olun',
                'subtitle' => 'Bölgenizde ticari yazılım ve e-dönüşüm çözümlerimizi sunarak işinizi büyütün.',
            ],
            'banka-hesaplarimiz' => [
                'slug' => 'banka-hesaplarimiz',
                'title' => 'Banka Hesaplarımız',
                'subtitle' => 'Resmi şirket unvanımız ve ödeme kanallarımız.',
            ],
            'aydinlatma-metni' => [
                'slug' => 'aydinlatma-metni',
                'title' => 'KVKK Aydınlatma Metni',
                'subtitle' => '6698 Sayılı Kişisel Verilerin Korunması Kanunu kapsamında bilgilendirme.',
            ],
            'kariyer' => [
                'slug' => 'kariyer',
                'title' => 'İnsan Kaynakları & Kariyer',
                'subtitle' => 'Yazılım geliştirme, teknik destek ve satış ekiplerimize katılın.',
            ],
            'dokumantasyon' => [
                'slug' => 'dokumantasyon',
                'title' => 'Dokümantasyon ve Yardım Merkezi',
                'subtitle' => 'Kurulum, e-fatura ayarları ve günlük kullanım rehberleri.',
            ],
            'indirmeler' => [
                'slug' => 'indirmeler',
                'title' => 'İndirmeler ve Uzak Destek',
                'subtitle' => 'ATİA güncel kurulum dosyaları ve uzak bağlantı araçları.',
            ],
            'iletisim' => [
                'slug' => 'iletisim',
                'title' => 'İletişim',
                'subtitle' => 'Sorularınız, teknik destek ve satış talepleriniz için bize ulaşın.',
            ],
        ];
    }
}

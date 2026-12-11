<?php

namespace App\Data;

class Catalog
{
    public const COMPANY = [
        'brand' => 'ATIA Yazılım',
        'legal_name' => 'Aksiyon Bilişim İletişim Özel Eğitim ve Mimarlık Hizmetleri San. Tic. Ltd. Şti.',
        'phone_display' => '+90 (212) 909 46 56',
        'phone_href' => 'tel:+902129094656',
        'email' => 'info@atiasoft.net',
        'address' => 'Şeyh Sinan, Hacı Salih Sk. 8B, 59850 Çorlu/Tekirdağ',
        'maps_place_name' => 'Aksiyon Bilişim',
        'maps_url' => 'https://www.google.com/maps/search/?api=1&query=Aksiyon+Bili%C5%9Fim+%C5%9Eeyh+Sinan+Hac%C4%B1+Salih+Sk.+8B+59850+%C3%87orlu+Tekirda%C4%9F',
        'geo' => [
            'lat' => '41.160841',
            'lng' => '27.800036',
        ],
        'founded_year' => 2003,
        'service_areas' => [
            'Çorlu',
            'Tekirdağ',
            'Çerkezköy',
            'Ergene',
            'Kapaklı',
            'Süleymanpaşa',
            'Silivri',
            'İstanbul',
            'Trakya',
            'Türkiye',
        ],
    ];

    /**
     * Ana sayfa için görünür SSS ve Schema.org FAQPage veri kaynağı.
     */
    public static function homeFaqs(): array
    {
        return [
            [
                'q' => 'ATIA Ön Muhasebe ve Hızlı Satış yazılımları hangi bölgelerde kurulum ve destek sunuyor?',
                'a' => 'ATIA Yazılım (Aksiyon Bilişim), Çorlu/Tekirdağ merkez ofisinden Çorlu, Tekirdağ, Çerkezköy, Ergene, Trakya ve İstanbul başta olmak üzere Türkiye genelindeki işletmelere yerinde kurulum ve anlık uzaktan teknik destek sunmaktadır.',
            ],
            [
                'q' => 'Mali Mühür, E-Fatura, E-Arşiv ve E-İmza süreçlerini tek yerden yönetebilir miyim?',
                'a' => 'Evet. Mali Mühür ve E-İmza başvuru-kurulum yönlendirmesinden GİB uyumlu E-Fatura, E-Arşiv, E-İrsaliye ve E-Defter entegrasyonuna kadar tüm süreç ATIA Ön Muhasebe içinde tek ekrandan yönetilir.',
            ],
            [
                'q' => 'İnternet kesildiğinde Hızlı Satış POS ve barkodlu terazi sistemi çalışmaya devam eder mi?',
                'a' => 'Evet. ATIA Hızlı Satış yerel veritabanı koruması sayesinde internet bağlantısı kesilse dahi kasa satışları, ÖKC haberleşmesi ve barkodlu terazi okumaları duraksamadan devam eder; bağlantı geldiğinde otomatik senkronize olur.',
            ],
            [
                'q' => 'Restoran adisyon, üretim, teknik servis veya tekstil yönetimi modülleri sonradan eklenebilir mi?',
                'a' => 'Evet. Modüler yapı sayesinde ön muhasebe ile başlayabilir; işiniz büyüdükçe Hızlı Satış, Adisyon Takip, Teknik Servis, Üretim/MRP veya Tekstil Yönetimi modüllerini mevcut verilerinizi kaybetmeden sisteme ekleyebilirsiniz.',
            ],
        ];
    }

    /**
     * Ürün veya çözüm sayfaları için bölgesel kapsama ve SEO sinyali üretir.
     */
    public static function productSeo(array $product): array
    {
        $map = [
            'on-muhasebe' => [
                'title' => 'Ön Muhasebe Programı — Çorlu, Tekirdağ, İstanbul | ATIA',
                'description' => 'Çorlu, Tekirdağ ve İstanbul başta olmak üzere Türkiye geneli KOBİ ve işletmeler için cari, stok, kasa, banka ve GİB E-Fatura uyumlu ATIA Ön Muhasebe.',
                'keywords' => 'ön muhasebe programı, çorlu ön muhasebe, tekirdağ ön muhasebe, istanbul ön muhasebe, cari stok takip, e-fatura uyumlu muhasebe, atia yazılım',
                'category' => 'BusinessApplication',
                'faqs' => [
                    ['q' => 'ATIA Ön Muhasebe Programı E-Fatura ve E-Arşiv ile uyumlu mu?', 'a' => 'Evet. Kestiğiniz satış faturalarını doğrudan GİB altyapısına E-Fatura veya E-Arşiv olarak iletir, gelen alış faturalarını otomatik stok ve cariye işler.'],
                    ['q' => 'Çorlu, Tekirdağ ve İstanbul\'da yerinde eğitim ve kurulum yapılıyor mu?', 'a' => 'Evet. Çorlu merkez ekibimizle Tekirdağ, Trakya ve İstanbul bölgesinde yerinde kurulum, Türkiye genelinde ise aynı gün uzaktan destek sağlıyoruz.'],
                ],
            ],
            'hizli-satis' => [
                'title' => 'Hızlı Satış & Barkod POS — Çorlu, Tekirdağ, İstanbul | ATIA',
                'description' => 'Market ve mağazalar için barkodlu terazi ve ÖKC uyumlu, çevrimdışı çalışan ATIA Hızlı Satış POS programı. Çorlu, Tekirdağ, İstanbul.',
                'keywords' => 'hızlı satış programı, barkodlu satış sistemi, çorlu barkod sistemi, tekirdağ hızlı satış, istanbul market otomasyonu, terazi ökc uyumlu pos',
                'category' => 'BusinessApplication',
                'faqs' => [
                    ['q' => 'CAS, Digi ve Bizerba barkodlu terazilerle tam uyumlu mu?', 'a' => 'Evet. Online ve offline barkodlu terazilere doğrudan fiyat/PLU gönderir, tartılan gramaj barkodunu kasada saniyeler içinde okur.'],
                    ['q' => 'Yazarkasa ÖKC, Paygo ve Hugin POS ile tutar gönderimi yapıyor mu?', 'a' => 'Evet. Kasa tutarı GMP3 protokolü üzerinden Paygo ve Hugin yeni nesil ÖKC POS terminallerine otomatik aktarılır; kasiyerin ikinci kez tutar girmesi gerekmez.'],
                ],
            ],
            'adisyon-takip' => [
                'title' => 'Restoran Adisyon ve Kafe Otomasyonu — Çorlu, Tekirdağ, İstanbul | ATIA',
                'description' => 'Restoran, kafe ve pastaneler için masa planı, mutfak yazıcısı, Caller ID paket servis ve QR menü destekli ATIA Adisyon Sistemi. Çorlu, Tekirdağ, İstanbul kurulum.',
                'keywords' => 'adisyon programı, restoran otomasyonu, kafe adisyon sistemi, çorlu adisyon programı, tekirdağ restoran yazılımı, caller id paket servis',
                'category' => 'BusinessApplication',
                'faqs' => [
                    ['q' => 'Caller ID cihazı ile arayan müşteri adresini otomatik getirir mi?', 'a' => 'Evet. Telefon çaldığında kayıtlı müşterinin adı, son siparişleri ve teslimat adresi adisyon ekranında otomatik açılır.'],
                    ['q' => 'Mutfak ve bar yazıcıları ayrı ayrı yönlendirilebilir mi?', 'a' => 'Evet. İçecek kalemleri bara, yemekler sıcak mutfağa eş zamanlı termal yazıcı çıktısı olarak gönderilir.'],
                ],
            ],
            'uretim' => [
                'title' => 'Üretim ve Maliyet Takip Programı (MRP) — Çorlu, Tekirdağ, İstanbul | ATIA',
                'description' => 'Çorlu, Çerkezköy, Tekirdağ ve İstanbul sanayi işletmeleri için ürün reçetesi (BOM), iş emri, fason ve birim maliyet takip yazılımı.',
                'keywords' => 'üretim takip programı, mrp yazılımı, çorlu üretim yazılımı, çerkezköy fabrika otomasyonu, ürün ağacı maliyetlendirme, fason takip',
                'category' => 'BusinessApplication',
                'faqs' => [
                    ['q' => 'Çok seviyeli ürün ağacı (BOM) ve fire oranı tanımlanabilir mi?', 'a' => 'Evet. Yarı mamul ve ana mamul reçetelerinizi fire oranlarıyla tanımlayıp planlanan ile gerçekleşen maliyeti kıyaslayabilirsiniz.'],
                    ['q' => 'Sipariş açıldığında hammadde ihtiyacını otomatik hesaplar mı?', 'a' => 'Evet. Mevcut depo stoğu ile iş emri ihtiyacını karşılaştırarak eksik hammaddeler için satınalma önerisi oluşturur.'],
                ],
            ],
            'teknik-servis' => [
                'title' => 'Teknik Servis Takip Programı — Çorlu, Tekirdağ, İstanbul | ATIA Yazılım',
                'description' => 'Bilgisayar, telefon, kombi ve endüstriyel servisler için IMEI/seri no takibi, otomatik SMS ve yedek parça faturalandırma yazılımı. Çorlu, Tekirdağ, İstanbul.',
                'keywords' => 'teknik servis programı, servis takip yazılımı, çorlu teknik servis otomasyonu, imei seri no takip, arıza kayıt programı',
                'category' => 'BusinessApplication',
                'faqs' => [
                    ['q' => 'Cihaz tamir durumu değiştiğinde müşteriye otomatik SMS gider mi?', 'a' => 'Evet. Kabul, onay bekliyor ve teslime hazır aşamalarında müşteriye otomatik bilgilendirme SMS mesajı gönderilebilir.'],
                    ['q' => 'Servis fişinde kullanılan yedek parçalar doğrudan faturaya dönüşür mü?', 'a' => 'Evet. Tek tıkla servis formunu satış faturasına veya E-Arşiv / E-Fatura belgesine dönüştürebilirsiniz.'],
                ],
            ],
            'tekstil-yonetimi' => [
                'title' => 'Tekstil ve Konfeksiyon Yönetim Programı — Çorlu, Tekirdağ, İstanbul | ATIA',
                'description' => 'Tekirdağ, Çorlu, Ergene, Çerkezköy ve İstanbul tekstil üreticileri için renk-beden matrisi, fason atölye hakedişi ve barkodlu çeki listesi yazılımı.',
                'keywords' => 'tekstil yönetim programı, konfeksiyon yazılımı, fason atölye takibi, çorlu tekstil yazılımı, ergene konfeksiyon programı, renk beden asorti',
                'category' => 'BusinessApplication',
                'faqs' => [
                    ['q' => 'Renk, beden ve asorti kırılımları tek tablodan girilebilir mi?', 'a' => 'Evet. S-M-L-XL ve numara kırılımlı siparişleri matris ekranından saniyeler içinde stok ve üretime aktarabilirsiniz.'],
                    ['q' => 'Fason atölye hakedişleri ve kesim-dikim fireleri izlenebilir mi?', 'a' => 'Evet. Dış atölyelere çıkan her parti adet ve kumaş topu bazında izlenir; dönüş adetlerine göre hakediş hesaplanır.'],
                ],
            ],
        ];

        return $map[$product['slug']] ?? [
            'title' => $product['name'] . ' Programı — Çorlu, Tekirdağ, İstanbul | ATIA Yazılım',
            'description' => $product['summary'],
            'keywords' => mb_strtolower($product['name']) . ', atia yazılım, çorlu, tekirdağ, istanbul',
            'category' => 'BusinessApplication',
            'faqs' => [],
        ];
    }

    /**
     * E-Dönüşüm detay sayfaları için SEO başlık, açıklama ve SSS verisi döndürür.
     */
    public static function eTransformationSeo(array $item): array
    {
        $slug = $item['slug'];
        if ($slug === 'mali-muhur') {
            return [
                'title' => 'Mali Mühür Başvuru ve Kurulum | Çorlu, Tekirdağ, İstanbul — ATIA',
                'description' => 'Çorlu, Tekirdağ ve İstanbul firmaları için TÜBİTAK Kamu SM uyumlu Mali Mühür başvurusu, kart okuyucu kurulumu ve GİB E-Fatura aktivasyonu.',
                'keywords' => 'mali mühür, mali mühür başvurusu, çorlu mali mühür, tekirdağ mali mühür, istanbul mali mühür kurulumu, tübitak kamu sm mali mühür, e-fatura mali mühür',
                'faqs' => [
                    ['q' => 'Mali Mühür nedir ve kimler almak zorundadır?', 'a' => 'Mali Mühür, tüzel kişilerin (Limited, Anonim şirketler vb.) E-Fatura, E-İrsaliye ve E-Defter belgelerini yasal olarak imzalayıp onaylaması için TÜBİTAK Kamu SM tarafından üretilen kurumsal elektronik kaşedir.'],
                    ['q' => 'Çorlu, Tekirdağ ve İstanbul\'daki firmalar için Mali Mühür kurulum desteği veriyor musunuz?', 'a' => 'Evet. Başvuru aşamasından USB kart okuyucu sürücü kurulumuna, PIN oluşturma ve GİB E-Fatura / ATIA Ön Muhasebe aktivasyonuna kadar uçtan uca teknik destek sağlıyoruz.'],
                ],
            ];
        }

        return [
            'title' => $item['name'] . ' Çözümü — Çorlu, Tekirdağ, İstanbul | ATIA E-Dönüşüm',
            'description' => $item['summary'] . ' Çorlu, Tekirdağ, İstanbul ve Türkiye geneli GİB uyumlu kurulum ve aktivasyon desteği.',
            'keywords' => mb_strtolower($item['name']) . ', çorlu ' . mb_strtolower($item['name']) . ', tekirdağ ' . mb_strtolower($item['name']) . ', istanbul e-dönüşüm, gib uyumlu, atia yazılım',
            'faqs' => [
                [
                    'q' => $item['name'] . ' ATIA Ön Muhasebe ile entegre çalışıyor mu?',
                    'a' => 'Evet. ' . $item['name'] . ' süreçleriniz ATIA ticari yazılımları içinde tek panelden yönetilir; ayrıca muhasebe ve cari kartlarınızla tam senkronize olur.',
                ],
                [
                    'q' => 'Kurulum ve geçiş işlemleri ne kadar sürer?',
                    'a' => 'Mali Mühür veya E-İmza hazırlığı tamamlandıktan sonra aynı gün içinde GİB aktivasyonu ve canlı kullanım eğitimi tamamlanır.',
                ],
            ],
        ];
    }

    /**
     * Çözüm sayfaları için SEO ve SSS verisi döndürür.
     */
    public static function solutionSeo(array $solution): array
    {
        if ($solution['slug'] === 'pos-cozumleri') {
            return [
                'title' => 'POS Çözümleri (Paygo & Hugin ÖKC) — Çorlu, Tekirdağ, İstanbul | ATIA',
                'description' => 'Paygo ve Hugin yeni nesil yazarkasa POS cihazlarıyla tam entegre tahsilat. Çorlu, Tekirdağ ve İstanbul geneli GMP3 kurulum ve saha desteği.',
                'keywords' => 'pos çözümleri, paygo pos, hugin yazarkasa pos, yeni nesil ökc entegrasyonu, çorlu paygo, tekirdağ hugin, istanbul pos sistemleri, atia yazılım',
                'faqs' => [
                    [
                        'q' => 'Paygo ve Hugin yazarkasa POS cihazları ATIA Hızlı Satış ile tam uyumlu mu?',
                        'a' => 'Evet. ATIA Hızlı Satış ve Adisyon yazılımları hem Paygo hem de Hugin (T300, FT400, VX675 uyumlu yeni nesil ÖKC modelleri) cihazlarıyla kablolu, seri ve TCP/IP GMP3 bağlantısı üzerinden sorunsuz haberleşir.',
                    ],
                    [
                        'q' => 'Çorlu, Tekirdağ ve İstanbul\'da Paygo veya Hugin POS kurulumu yapıyor musunuz?',
                        'a' => 'Evet. Cihaz temininden GMP3 eşleştirmesine, departman/KDV tanımlamalarından kasa başı testine kadar Çorlu merkez ekibimizle yerinde ve uzaktan kurulum sağlıyoruz.',
                    ],
                ],
            ];
        }

        return [
            'title' => $solution['name'] . ' — Çorlu, Tekirdağ, İstanbul | ATIA',
            'description' => $solution['headline'] . ' Çorlu, Tekirdağ ve İstanbul başta olmak üzere Türkiye geneli kurulum ve teknik destek.',
            'keywords' => mb_strtolower($solution['name']) . ', çorlu ' . mb_strtolower($solution['name']) . ', tekirdağ, istanbul, atia yazılım',
            'faqs' => [
                [
                    'q' => $solution['name'] . ' için kurulum ve satış sonrası destek veriyor musunuz?',
                    'a' => 'Evet. Çorlu, Tekirdağ, Çerkezköy, Ergene ve İstanbul çevresinde yerinde kurulum, Türkiye genelinde ise kesintisiz uzaktan teknik destek sağlıyoruz.',
                ],
                [
                    'q' => 'Mevcut ATIA yazılımlarıyla tam uyumlu çalışır mı?',
                    'a' => 'Evet. Sunduğumuz tüm donanım, yedekleme, güvenlik duvarı, Paygo ve Hugin POS sistemleri ATIA yazılımlarıyla birebir test edilmiş olarak teslim edilir.',
                ],
            ],
        ];
    }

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
                    'window_title' => 'ATIA Ön Muhasebe | Günlük Finans Özeti',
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
                'editions' => [
                    'masaustu' => [
                        'tab' => 'Masaüstü Uygulama (İnternetsiz)',
                        'badge' => 'İnternetsiz Yerel Çalışma',
                        'title' => 'İnternet kesilse bile durmayan masaüstü ön muhasebe',
                        'description' => 'Bilgisayarınıza veya yerel ağınıza kurulan masaüstü uygulaması; internet bağlantısına ihtiyaç duymadan yüksek hızda çalışır. Cari, kasa, banka, çek/senet, stok, satın alma, hızlı satış ve adım adım Başlangıç Rehberi tek ekranda sunulur.',
                        'image' => 'images/on-muhasebe-masaustu.jpg',
                        'alt' => 'ATIA Ön Muhasebe Masaüstü Uygulama Ekranı — Başlangıç Rehberi ve Çoklu Sekme',
                        'highlights' => [
                            'İnternet olmadan da kesintisiz fatura, irsaliye ve tahsilat girişi',
                            'Cari kart açılışı, stok kartı, fatura ve alacak yaşlandırma adımları tek panelde',
                            'Ctrl+K hızlı menü arama ve çoklu sekme ile seri klavye kullanımı',
                            'Barkod okuyucu, terazi ve yazarkasa POS donanımlarıyla doğrudan yerel bağlantı',
                        ],
                    ],
                    'web' => [
                        'tab' => 'Web Sürümü (İnternetli)',
                        'badge' => 'İnternet Üzerinden Her Yerden Erişim',
                        'title' => 'Tarayıcıdan şubesiz ve kurulumsuz bulut ön muhasebe',
                        'description' => 'İnternet bağlantısı olan bilgisayar, tablet veya telefondan ek kurulum gerektirmeden doğrudan giriş yapın. Multi-şirket değiştirme, iş listesi, e-Belge, kasa-banka, teknik servis ve üretim süreçlerini ofis dışından anlık yönetin.',
                        'image' => 'images/on-muhasebe-web.jpg',
                        'alt' => 'ATIA Ön Muhasebe Web Sürümü — Çalışma Alanı ve Etkileşimli Eğitim Akışı',
                        'highlights' => [
                            'Ofis dışından, evden veya şubelerden internet üzerinden 7/24 güvenli erişim',
                            'Ek program kurulumu olmadan güncel tarayıcılarla anında kullanım',
                            'Cari, stok, depo, satış belgeleri, e-Belge ve raporların tek çalışma alanında yönetimi',
                            'Yeni personel için 7 adımlı etkileşimli "Nasıl kullanılır?" eğitim rehberi',
                        ],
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
                    'window_title' => 'ATIA Hızlı Satış | Kasa 01 (Aktif)',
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
                    'window_title' => 'ATIA Adisyon | Bahçe & Salon',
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
                    'window_title' => 'ATIA Üretim | İş Emirleri',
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
                    'window_title' => 'ATIA Teknik Servis | Atölye Panosu',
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
                    'window_title' => 'ATIA Tekstil | Model & Fason Takibi',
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
                'summary' => 'Kağıt, baskı ve kargo maliyetlerini ortadan kaldıran, ATIA Ön Muhasebe ile tam entegre çalışan E-Fatura çözümü.',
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
            'mali-muhur' => [
                'slug' => 'mali-muhur',
                'name' => 'Mali Mühür',
                'headline' => 'Şirketinizin E-Fatura ve E-Defter işlemlerinde resmi dijital kaşesi.',
                'summary' => 'Limited ve Anonim şirketler için TÜBİTAK Kamu SM uyumlu Mali Mühür başvuru danışmanlığı, USB kart okuyucu sürücü kurulumu ve GİB E-Fatura aktivasyonu.',
                'benefits' => ['Mali Mühür başvuru ve PIN oluşturma sürecinde rehberlik', 'USB akıllı kart sürücüleri ve Java/AKİS kurulum desteği', 'GİB E-Fatura, E-Arşiv ve E-Defter portallarına sorunsuz aktivasyon'],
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
            'pos-cozumleri' => [
                'slug' => 'pos-cozumleri',
                'name' => 'POS Çözümleri',
                'headline' => 'Paygo ve Hugin yeni nesil yazarkasa POS cihazlarıyla tam entegre tahsilat.',
                'summary' => 'ATIA Hızlı Satış ve Adisyon yazılımlarıyla doğrudan haberleşen Paygo ve Hugin yeni nesil ÖKC POS sistemleriyle tutar hatası olmadan tahsilat yapın.',
                'features' => [
                    'Kasadan Paygo ve Hugin POS\'a otomatik tutar gönderimi',
                    'GMP3, TCP/IP ve seri port üzerinden kesintisiz kasa haberleşmesi',
                    'Temassız, QR, yemek kartı ve tüm banka kartlarıyla hızlı ödeme',
                    'Çorlu, Tekirdağ, İstanbul ve Türkiye geneli kurulum ve saha desteği',
                ],
                'systems' => [
                    [
                        'brand' => 'Paygo Ödeme Sistemleri',
                        'badge' => 'Yeni Nesil ÖKC POS',
                        'summary' => 'ATIA Hızlı Satış ve Adisyon yazılımlarından tutarı otomatik alan, hızlı fiş çıkışı ve güçlü saha dayanıklılığı sunan ödeme terminalleri.',
                        'points' => [
                            'Tek dokunuşla kasadan tutar ve KDV departmanı aktarımı',
                            'Tüm banka uygulamaları, temassız ve QR ödeme uyumu',
                            'Sıfır elle tuşlama hatasıyla yüksek kasa hızı',
                        ],
                    ],
                    [
                        'brand' => 'Hugin Yazarkasa POS',
                        'badge' => 'GMP3 Tam Uyum',
                        'summary' => 'Market, şarküteri, restoran ve mağazalar için Hugin T300, FT400 ve yeni nesil ÖKC modelleriyle doğrudan kasa entegrasyonu.',
                        'points' => [
                            'ATIA barkodlu satış ve adisyon fişleriyle çift yönlü eşleşme',
                            'Otomatik e-arşiv/e-fatura bilgi fişi ve Z raporu takibi',
                            'Kurulum, GMP3 port ayarı ve uzman teknik servis desteği',
                        ],
                    ],
                ],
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
                'title' => 'ATIA Bayisi Olun',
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
                'subtitle' => 'ATIA güncel kurulum dosyaları ve uzak bağlantı araçları.',
            ],
            'iletisim' => [
                'slug' => 'iletisim',
                'title' => 'İletişim',
                'subtitle' => 'Sorularınız, teknik destek ve satış talepleriniz için bize ulaşın.',
            ],
        ];
    }

    /**
     * Telefon alan kodu seçici için ülke listesi.
     *
     * @return array<string, array{iso:string, name:string, dial:string, placeholder:string, min:int, max:int}>
     */
    public static function phoneCountries(): array
    {
        return [
            'TR' => ['iso' => 'TR', 'name' => 'Türkiye', 'dial' => '+90', 'placeholder' => '5XX XXX XX XX', 'min' => 10, 'max' => 10],
            'CY' => ['iso' => 'CY', 'name' => 'KKTC', 'dial' => '+90', 'placeholder' => '5XX XXX XX XX', 'min' => 10, 'max' => 10],
            'AZ' => ['iso' => 'AZ', 'name' => 'Azerbaycan', 'dial' => '+994', 'placeholder' => '50 XXX XX XX', 'min' => 9, 'max' => 9],
            'DE' => ['iso' => 'DE', 'name' => 'Almanya', 'dial' => '+49', 'placeholder' => '1512 3456789', 'min' => 7, 'max' => 12],
            'GB' => ['iso' => 'GB', 'name' => 'Birleşik Krallık', 'dial' => '+44', 'placeholder' => '7700 900123', 'min' => 9, 'max' => 11],
            'US' => ['iso' => 'US', 'name' => 'ABD', 'dial' => '+1', 'placeholder' => '555 234 5678', 'min' => 10, 'max' => 10],
            'NL' => ['iso' => 'NL', 'name' => 'Hollanda', 'dial' => '+31', 'placeholder' => '6 12345678', 'min' => 8, 'max' => 10],
            'FR' => ['iso' => 'FR', 'name' => 'Fransa', 'dial' => '+33', 'placeholder' => '6 12 34 56 78', 'min' => 9, 'max' => 9],
            'BE' => ['iso' => 'BE', 'name' => 'Belçika', 'dial' => '+32', 'placeholder' => '470 12 34 56', 'min' => 8, 'max' => 10],
            'AT' => ['iso' => 'AT', 'name' => 'Avusturya', 'dial' => '+43', 'placeholder' => '664 1234567', 'min' => 7, 'max' => 12],
            'CH' => ['iso' => 'CH', 'name' => 'İsviçre', 'dial' => '+41', 'placeholder' => '79 123 45 67', 'min' => 9, 'max' => 10],
            'BG' => ['iso' => 'BG', 'name' => 'Bulgaristan', 'dial' => '+359', 'placeholder' => '88 123 4567', 'min' => 8, 'max' => 10],
            'GR' => ['iso' => 'GR', 'name' => 'Yunanistan', 'dial' => '+30', 'placeholder' => '691 234 5678', 'min' => 10, 'max' => 10],
            'RO' => ['iso' => 'RO', 'name' => 'Romanya', 'dial' => '+40', 'placeholder' => '712 345 678', 'min' => 9, 'max' => 10],
            'AE' => ['iso' => 'AE', 'name' => 'BAE', 'dial' => '+971', 'placeholder' => '50 123 4567', 'min' => 9, 'max' => 9],
            'SA' => ['iso' => 'SA', 'name' => 'Suudi Arabistan', 'dial' => '+966', 'placeholder' => '50 123 4567', 'min' => 9, 'max' => 9],
            'RU' => ['iso' => 'RU', 'name' => 'Rusya', 'dial' => '+7', 'placeholder' => '912 345 67 89', 'min' => 10, 'max' => 10],
            'UA' => ['iso' => 'UA', 'name' => 'Ukrayna', 'dial' => '+380', 'placeholder' => '50 123 45 67', 'min' => 9, 'max' => 9],
            'IT' => ['iso' => 'IT', 'name' => 'İtalya', 'dial' => '+39', 'placeholder' => '312 345 6789', 'min' => 8, 'max' => 11],
            'ES' => ['iso' => 'ES', 'name' => 'İspanya', 'dial' => '+34', 'placeholder' => '612 34 56 78', 'min' => 9, 'max' => 9],
            'PL' => ['iso' => 'PL', 'name' => 'Polonya', 'dial' => '+48', 'placeholder' => '512 345 678', 'min' => 9, 'max' => 9],
            'SE' => ['iso' => 'SE', 'name' => 'İsveç', 'dial' => '+46', 'placeholder' => '70 123 45 67', 'min' => 7, 'max' => 10],
            'NO' => ['iso' => 'NO', 'name' => 'Norveç', 'dial' => '+47', 'placeholder' => '412 34 567', 'min' => 8, 'max' => 8],
            'DK' => ['iso' => 'DK', 'name' => 'Danimarka', 'dial' => '+45', 'placeholder' => '20 12 34 56', 'min' => 8, 'max' => 8],
            'CA' => ['iso' => 'CA', 'name' => 'Kanada', 'dial' => '+1', 'placeholder' => '416 555 0199', 'min' => 10, 'max' => 10],
            'AU' => ['iso' => 'AU', 'name' => 'Avustralya', 'dial' => '+61', 'placeholder' => '412 345 678', 'min' => 9, 'max' => 9],
            'JP' => ['iso' => 'JP', 'name' => 'Japonya', 'dial' => '+81', 'placeholder' => '90 1234 5678', 'min' => 9, 'max' => 11],
            'CN' => ['iso' => 'CN', 'name' => 'Çin', 'dial' => '+86', 'placeholder' => '138 0013 8000', 'min' => 10, 'max' => 11],
            'KR' => ['iso' => 'KR', 'name' => 'Güney Kore', 'dial' => '+82', 'placeholder' => '10 1234 5678', 'min' => 9, 'max' => 11],
        ];
    }

    /**
     * Ülke ISO kodu için çevrimdışı çalışan net SVG bayrak üretir.
     */
    public static function countryFlagSvg(string $iso): string
    {
        $shapes = match (strtoupper($iso)) {
            'TR' => '<rect width="20" height="14" fill="#E30A17"/><circle cx="8.2" cy="7" r="3.4" fill="#FFF"/><circle cx="9.2" cy="7" r="2.7" fill="#E30A17"/><polygon points="12.2,7 13.7,6.5 13.2,8 14.3,9 12.7,8.7 12.2,10.2 11.7,8.7 10.1,9 11.2,8 10.7,6.5" fill="#FFF" transform="rotate(-18 12.2 7) scale(0.75) translate(4,2.2)"/>',
            'CY' => '<rect width="20" height="14" fill="#FFF"/><rect y="1.4" width="20" height="1.6" fill="#E30A17"/><rect y="11" width="20" height="1.6" fill="#E30A17"/><circle cx="8.6" cy="7" r="2.7" fill="#E30A17"/><circle cx="9.4" cy="7" r="2.15" fill="#FFF"/><polygon points="12.2,7 13.7,6.5 13.2,8 14.3,9 12.7,8.7 12.2,10.2 11.7,8.7 10.1,9 11.2,8 10.7,6.5" fill="#E30A17" transform="rotate(-18 12.2 7) scale(0.65) translate(5.8,3.6)"/>',
            'AZ' => '<rect width="20" height="4.67" fill="#00B5E2"/><rect y="4.67" width="20" height="4.67" fill="#EF3340"/><rect y="9.33" width="20" height="4.67" fill="#509E2F"/><circle cx="9.4" cy="7" r="1.8" fill="#FFF"/><circle cx="9.9" cy="7" r="1.4" fill="#EF3340"/><circle cx="11.5" cy="7" r="0.65" fill="#FFF"/>',
            'DE' => '<rect width="20" height="4.67" fill="#111827"/><rect y="4.67" width="20" height="4.67" fill="#DD0000"/><rect y="9.33" width="20" height="4.67" fill="#FFCE00"/>',
            'GB' => '<rect width="20" height="14" fill="#012169"/><path d="M0,0 L20,14 M20,0 L0,14" stroke="#FFF" stroke-width="2.6"/><path d="M0,0 L20,14 M20,0 L0,14" stroke="#C8102E" stroke-width="1.3"/><path d="M10,0 V14 M0,7 H20" stroke="#FFF" stroke-width="4"/><path d="M10,0 V14 M0,7 H20" stroke="#C8102E" stroke-width="2.2"/>',
            'US' => '<rect width="20" height="14" fill="#FFF"/><path d="M0,1 H20 M0,3 H20 M0,5 H20 M0,7 H20 M0,9 H20 M0,11 H20 M0,13 H20" stroke="#B22234" stroke-width="1"/><rect width="9" height="7.5" fill="#3C3B6E"/>',
            'NL' => '<rect width="20" height="4.67" fill="#AE1C28"/><rect y="4.67" width="20" height="4.67" fill="#FFF"/><rect y="9.33" width="20" height="4.67" fill="#21468B"/>',
            'FR' => '<rect width="6.67" height="14" fill="#0055A4"/><rect x="6.67" width="6.67" height="14" fill="#FFF"/><rect x="13.33" width="6.67" height="14" fill="#EF4135"/>',
            'BE' => '<rect width="6.67" height="14" fill="#111827"/><rect x="6.67" width="6.67" height="14" fill="#FAE042"/><rect x="13.33" width="6.67" height="14" fill="#ED2939"/>',
            'AT' => '<rect width="20" height="4.67" fill="#ED2939"/><rect y="4.67" width="20" height="4.67" fill="#FFF"/><rect y="9.33" width="20" height="4.67" fill="#ED2939"/>',
            'CH' => '<rect width="20" height="14" fill="#D52B1E"/><rect x="8.3" y="3" width="3.4" height="8" fill="#FFF"/><rect x="6" y="5.3" width="8" height="3.4" fill="#FFF"/>',
            'BG' => '<rect width="20" height="4.67" fill="#FFF"/><rect y="4.67" width="20" height="4.67" fill="#00966E"/><rect y="9.33" width="20" height="4.67" fill="#D62612"/>',
            'GR' => '<rect width="20" height="14" fill="#0D5EAF"/><path d="M0,2.3 H20 M0,5.4 H20 M0,8.6 H20 M0,11.7 H20" stroke="#FFF" stroke-width="1.5"/><rect width="8" height="7.5" fill="#0D5EAF"/><path d="M4,0 V7.5 M0,3.75 H8" stroke="#FFF" stroke-width="1.6"/>',
            'RO' => '<rect width="6.67" height="14" fill="#002B7F"/><rect x="6.67" width="6.67" height="14" fill="#FCD116"/><rect x="13.33" width="6.67" height="14" fill="#CE1126"/>',
            'AE' => '<rect x="5" width="15" height="4.67" fill="#00732F"/><rect x="5" y="4.67" width="15" height="4.67" fill="#FFF"/><rect x="5" y="9.33" width="15" height="4.67" fill="#111827"/><rect width="5.5" height="14" fill="#FF0000"/>',
            'SA' => '<rect width="20" height="14" fill="#006C35"/><rect x="4.5" y="5.2" width="11" height="1.6" rx="0.8" fill="#FFF"/><rect x="5" y="8.4" width="10" height="1" fill="#FFF"/>',
            'RU' => '<rect width="20" height="4.67" fill="#FFF"/><rect y="4.67" width="20" height="4.67" fill="#0039A6"/><rect y="9.33" width="20" height="4.67" fill="#D52B1E"/>',
            'UA' => '<rect width="20" height="7" fill="#0057B7"/><rect y="7" width="20" height="7" fill="#FFD700"/>',
            'IT' => '<rect width="6.67" height="14" fill="#009246"/><rect x="6.67" width="6.67" height="14" fill="#FFF"/><rect x="13.33" width="6.67" height="14" fill="#CE2B37"/>',
            'ES' => '<rect width="20" height="3.5" fill="#AA151B"/><rect y="3.5" width="20" height="7" fill="#F1BF00"/><rect y="10.5" width="20" height="3.5" fill="#AA151B"/>',
            'PL' => '<rect width="20" height="7" fill="#FFF"/><rect y="7" width="20" height="7" fill="#DC143C"/>',
            'SE' => '<rect width="20" height="14" fill="#006AA7"/><path d="M7,0 V14 M0,7 H20" stroke="#FECC00" stroke-width="2.6"/>',
            'NO' => '<rect width="20" height="14" fill="#BA0C2F"/><path d="M7,0 V14 M0,7 H20" stroke="#FFF" stroke-width="3.4"/><path d="M7,0 V14 M0,7 H20" stroke="#00205B" stroke-width="1.8"/>',
            'DK' => '<rect width="20" height="14" fill="#C60C30"/><path d="M7,0 V14 M0,7 H20" stroke="#FFF" stroke-width="2.4"/>',
            'CA' => '<rect width="5" height="14" fill="#FF0000"/><rect x="5" width="10" height="14" fill="#FFF"/><rect x="15" width="5" height="14" fill="#FF0000"/><circle cx="10" cy="7" r="2.1" fill="#FF0000"/>',
            'AU' => '<rect width="20" height="14" fill="#00008B"/><rect width="8" height="6" fill="#012169"/><path d="M0,0 L8,6 M8,0 L0,6" stroke="#FFF" stroke-width="1"/><path d="M4,0 V6 M0,3 H8" stroke="#C8102E" stroke-width="1.1"/><circle cx="14.5" cy="4.5" r="0.9" fill="#FFF"/><circle cx="14.5" cy="9.8" r="1.1" fill="#FFF"/>',
            'JP' => '<rect width="20" height="14" fill="#FFF"/><circle cx="10" cy="7" r="3.6" fill="#BC002D"/>',
            'CN' => '<rect width="20" height="14" fill="#DE2910"/><circle cx="4.4" cy="4.2" r="1.6" fill="#FFDE00"/><circle cx="7.4" cy="2.6" r="0.5" fill="#FFDE00"/><circle cx="8.2" cy="4.4" r="0.5" fill="#FFDE00"/><circle cx="7.4" cy="6.2" r="0.5" fill="#FFDE00"/>',
            'KR' => '<rect width="20" height="14" fill="#FFF"/><circle cx="10" cy="7" r="3.2" fill="#CD2E3A"/><path d="M6.8,7 A3.2,3.2 0 0,0 13.2,7 Z" fill="#0047A0"/>',
            default => '<rect width="20" height="14" fill="#CBD5E1"/>',
        };

        return '<svg viewBox="0 0 20 14" width="20" height="14" class="shrink-0 rounded-[2px] ring-1 ring-black/10" aria-hidden="true">' . $shapes . '</svg>';
    }
}

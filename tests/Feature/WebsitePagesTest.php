<?php

namespace Tests\Feature;

use App\Mail\LeadSubmittedMail;
use App\Models\ContactMessage;
use App\Models\DemoRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class WebsitePagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_primary_pages_load_successfully_with_security_headers_and_updated_phone(): void
    {
        $urls = [
            '/',
            '/on-muhasebe',
            '/urunler/on-muhasebe',
            '/hizli-satis',
            '/adisyon-takip',
            '/uretim',
            '/teknik-servis',
            '/tekstil-yonetimi',
            '/e-donusum',
            '/e-fatura',
            '/e-arsiv-fatura',
            '/donanim-satisi',
            '/bulut-yedekleme',
            '/demo',
            '/hakkimizda',
            '/atia-bayisi-olun',
            '/banka-hesaplarimiz',
            '/aydinlatma-metni',
            '/kariyer',
            '/dokumantasyon',
            '/indirmeler',
            '/iletisim',
        ];

        foreach ($urls as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
            $response->assertSee('+90 (212) 909 46 56');
            $response->assertSee('tel:+902129094656', false);
            $response->assertSee('+90-212-909-4656', false);
            $response->assertHeader('X-Frame-Options', 'DENY');
            $response->assertHeader('X-Content-Type-Options', 'nosniff');
            $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
            $response->assertHeader('Content-Security-Policy');
        }
    }

    public function test_demo_form_persists_to_database_queues_mail_and_rejects_invalid_products(): void
    {
        Mail::fake();

        $invalidResponse = $this->post('/demo', [
            'full_name' => 'Test Kullanıcı',
            'phone' => '0555 123 45 67',
            'product' => 'gecersiz-modul',
        ]);
        $invalidResponse->assertSessionHasErrors('product');

        $response = $this->post('/demo', [
            'full_name' => 'Test Kullanıcı',
            'company' => 'Test A.Ş.',
            'phone' => '0555 123 45 67',
            'email' => 'test@example.com',
            'product' => 'on-muhasebe',
            'notes' => 'Ön muhasebe ve e-fatura demosu talep ediyorum.',
        ]);

        $response->assertSessionHas('demo_success');
        $this->assertDatabaseHas('demo_requests', [
            'full_name' => 'Test Kullanıcı',
            'phone' => '0555 123 45 67',
            'product' => 'on-muhasebe',
        ]);
        Mail::assertQueued(LeadSubmittedMail::class);
    }

    public function test_contact_form_persists_to_database_and_rejects_honeypot_bots(): void
    {
        Mail::fake();

        $botResponse = $this->post('/iletisim', [
            'website_url' => 'https://spam.example.com',
            'full_name' => 'Bot Kullanıcı',
            'phone' => '0555 000 00 00',
            'subject' => 'Spam',
            'message' => 'Otomatik reklam mesajı denemesi yapılıyor.',
        ]);
        $botResponse->assertSessionHasErrors('website_url');

        $response = $this->post('/iletisim', [
            'full_name' => 'Test Kullanıcı',
            'phone' => '0555 123 45 67',
            'email' => 'test@example.com',
            'subject' => 'Bilgi Talebi',
            'message' => 'Hızlı satış sistemi hakkında fiyat teklifi almak istiyorum.',
        ]);

        $response->assertSessionHas('contact_success');
        $this->assertDatabaseHas('contact_messages', [
            'full_name' => 'Test Kullanıcı',
            'subject' => 'Bilgi Talebi',
        ]);
        Mail::assertQueued(LeadSubmittedMail::class);
    }

    public function test_form_endpoints_enforce_rate_limiting(): void
    {
        Mail::fake();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/demo', [
                'full_name' => 'Test Kullanıcı ' . $i,
                'phone' => '0555 123 45 67',
                'product' => 'on-muhasebe',
            ])->assertRedirect();
        }

        $this->post('/demo', [
            'full_name' => 'Test Kullanıcı 6',
            'phone' => '0555 123 45 67',
            'product' => 'on-muhasebe',
        ])->assertStatus(429);
    }

    public function test_seo_canonical_tags_and_sitemap_xml_work_properly(): void
    {
        $legacyProduct = $this->get('/on-muhasebe');
        $legacyProduct->assertStatus(200);
        $legacyProduct->assertSee('rel="canonical" href="' . route('product.show', 'on-muhasebe') . '"', false);

        $legacyEInvoice = $this->get('/e-fatura');
        $legacyEInvoice->assertStatus(200);
        $legacyEInvoice->assertSee('rel="canonical" href="' . route('edonusum.show', 'e-fatura') . '"', false);

        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertStatus(200);
        $sitemap->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $sitemap->assertSee(route('home'), false);
        $sitemap->assertSee(route('product.show', 'on-muhasebe'), false);
        $sitemap->assertSee(route('page.aydinlatma-metni'), false);
    }

    public function test_kvkk_prune_command_removes_expired_leads(): void
    {
        $oldDemo = DemoRequest::create([
            'full_name' => 'Eski Kayıt',
            'phone' => '0555 111 22 33',
            'product' => 'on-muhasebe',
        ]);
        $oldDemo->forceFill(['created_at' => now()->subDays(400)])->save();

        $oldContact = ContactMessage::create([
            'full_name' => 'Eski Mesaj',
            'phone' => '0555 111 22 33',
            'subject' => 'Eski Konu',
            'message' => 'Bir yıldan eski kayıt test mesajıdır.',
        ]);
        $oldContact->forceFill(['created_at' => now()->subDays(400)])->save();

        DemoRequest::create([
            'full_name' => 'Güncel Kayıt',
            'phone' => '0555 444 55 66',
            'product' => 'hizli-satis',
        ]);

        $this->artisan('atia:prune-leads', ['--days' => 365])->assertExitCode(0);

        $this->assertDatabaseMissing('demo_requests', ['full_name' => 'Eski Kayıt']);
        $this->assertDatabaseMissing('contact_messages', ['full_name' => 'Eski Mesaj']);
        $this->assertDatabaseHas('demo_requests', ['full_name' => 'Güncel Kayıt']);
    }

    public function test_footer_copyright_year_updates_automatically_in_future_years(): void
    {
        $this->travelTo(now()->setYear(2027));

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('© 2003 - 2027 ATIA Yazılım. Tüm hakları saklıdır.');
    }

    public function test_removed_platin_market_routes_return_not_found(): void
    {
        $this->get('/e-ticaret')->assertStatus(404);
        $this->get('/cozumler/e-ticaret')->assertStatus(404);
    }

    public function test_updated_address_google_maps_and_local_business_seo_tags_render(): void
    {
        $response = $this->get('/iletisim');
        $response->assertStatus(200);
        $response->assertSee('Şeyh Sinan, Hacı Salih Sk. 8B, 59850 Çorlu/Tekirdağ');
        $response->assertSee('https://www.google.com/maps/search/?api=1&query=', false);
        $response->assertSee('application/ld+json', false);
        $response->assertSee('atia-og.png', false);
        $response->assertSee('TR-59', false);
    }

    public function test_security_hardening_blocks_array_injection_invalid_phone_and_malformed_slugs(): void
    {
        $this->get('/demo?urun[]=gecersiz')->assertStatus(200);
        $this->get('/urunler/bad_slug!')->assertStatus(404);

        $badPost = $this->post('/demo', [
            'full_name' => ['array_injection'],
            'phone' => 'abc-not-a-phone',
            'product' => 'on-muhasebe',
        ]);
        $badPost->assertSessionHasErrors(['full_name', 'phone']);
    }

    public function test_sensitive_form_routes_disable_browser_cache_and_custom_404_renders(): void
    {
        foreach (['/demo', '/iletisim'] as $path) {
            $res = $this->get($path);
            $res->assertStatus(200);
            $cacheControl = (string) $res->headers->get('Cache-Control');
            $this->assertStringContainsString('no-store', $cacheControl);
            $this->assertStringContainsString('no-cache', $cacheControl);
            $this->assertStringContainsString('private', $cacheControl);
        }

        $notFound = $this->get('/olmayan-sayfa-yolu');
        $notFound->assertStatus(404);
        $notFound->assertSee('Aradığınız sayfa bulunamadı.');
        $notFound->assertSee('noindex, nofollow', false);
    }

    public function test_comprehensive_seo_geo_mali_muhur_robots_and_llms_files_are_configured(): void
    {
        $robots = $this->get('/robots.txt');
        $robots->assertStatus(200);
        $this->assertStringContainsString('text/plain', (string) $robots->headers->get('Content-Type'));
        $robots->assertSee('Sitemap: ' . route('sitemap'), false);
        $robots->assertSee('GPTBot');
        $robots->assertSee('PerplexityBot');
        $robots->assertSee('ClaudeBot');

        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertStatus(200);
        $sitemap->assertSee(route('edonusum.show', 'mali-muhur'), false);
        $sitemap->assertSee('<priority>1.0</priority>', false);
        $sitemap->assertSee('<lastmod>', false);

        $maliMuhur = $this->get('/mali-muhur');
        $maliMuhur->assertStatus(200);
        $maliMuhur->assertSee('rel="canonical" href="' . route('edonusum.show', 'mali-muhur') . '"', false);
        $maliMuhur->assertSee('FAQPage');
        $maliMuhur->assertSee('BreadcrumbList');
        $maliMuhur->assertSee('Çorlu');

        $onMuhasebe = $this->get('/urunler/on-muhasebe');
        $onMuhasebe->assertStatus(200);
        $onMuhasebe->assertSee('SoftwareApplication');
        $onMuhasebe->assertSee('hreflang="tr-TR"', false);
        $onMuhasebe->assertSee('llms.txt', false);
        $onMuhasebe->assertSee('Masaüstü Uygulama (İnternetsiz)');
        $onMuhasebe->assertSee('Web Sürümü (İnternetli)');
        $onMuhasebe->assertSee('on-muhasebe-masaustu.jpg', false);
        $onMuhasebe->assertSee('on-muhasebe-web.jpg', false);

        $this->assertFileExists(public_path('llms.txt'));
        $this->assertFileExists(public_path('llms-full.txt'));
        $llmsContent = (string) file_get_contents(public_path('llms.txt'));
        $this->assertStringContainsString('Mali Mühür', $llmsContent);
        $this->assertStringContainsString('Çorlu', $llmsContent);
        $this->assertStringContainsString('+90 (212) 909 46 56', $llmsContent);

        $pos = $this->get('/cozumler/pos-cozumleri');
        $pos->assertStatus(200);
        $pos->assertSee('POS Çözümleri');
        $pos->assertSee('Paygo Ödeme Sistemleri');
        $pos->assertSee('Hugin Yazarkasa POS');
        $pos->assertSee('FAQPage');

        $this->get('/pos-cozumleri')->assertStatus(200);
        $this->get('/cozumler/paygo-odeme-sistemleri')->assertStatus(301)->assertRedirect('/cozumler/pos-cozumleri');
        $this->get('/paygo-odeme-sistemleri')->assertStatus(301)->assertRedirect('/cozumler/pos-cozumleri');
        $this->get('/hugin')->assertStatus(301)->assertRedirect('/cozumler/pos-cozumleri');
    }
}

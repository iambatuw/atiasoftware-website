<?php

namespace Tests\Feature;

use Tests\TestCase;

class WebsitePagesTest extends TestCase
{
    public function test_all_primary_pages_load_successfully_with_updated_phone(): void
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
            $response->assertSee('+90 (212) 909 49 56');
        }
    }

    public function test_demo_form_validates_and_submits(): void
    {
        $response = $this->post('/demo', [
            'full_name' => 'Test Kullanıcı',
            'company' => 'Test A.Ş.',
            'phone' => '0555 123 45 67',
            'email' => 'test@example.com',
            'product' => 'on-muhasebe',
            'notes' => 'Ön muhasebe ve e-fatura demosu talep ediyorum.',
        ]);

        $response->assertSessionHas('demo_success');
    }

    public function test_contact_form_validates_and_submits(): void
    {
        $response = $this->post('/iletisim', [
            'full_name' => 'Test Kullanıcı',
            'phone' => '0555 123 45 67',
            'email' => 'test@example.com',
            'subject' => 'Bilgi Talebi',
            'message' => 'Hızlı satış sistemi hakkında fiyat teklifi almak istiyorum.',
        ]);

        $response->assertSessionHas('contact_success');
    }

    public function test_footer_copyright_year_updates_automatically_in_future_years(): void
    {
        $this->travelTo(now()->setYear(2027));

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('© 2003 - 2027 ATİA Yazılım. Tüm hakları saklıdır.');
    }

    public function test_removed_platin_market_routes_return_not_found(): void
    {
        $this->get('/e-ticaret')->assertStatus(404);
        $this->get('/cozumler/e-ticaret')->assertStatus(404);
    }
}

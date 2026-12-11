<?php

namespace App\Http\Controllers;

use App\Data\Catalog;
use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\StoreDemoRequest;
use App\Mail\LeadSubmittedMail;
use App\Models\ContactMessage;
use App\Models\DemoRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'products' => Catalog::products(),
            'eTransformation' => Catalog::eTransformation(),
            'solutions' => Catalog::solutions(),
            'canonicalUrl' => route('home'),
        ]);
    }

    public function product(string $slug): View
    {
        $products = Catalog::products();
        abort_unless(isset($products[$slug]), 404);

        return view('pages.product', [
            'product' => $products[$slug],
            'allProducts' => $products,
            'canonicalUrl' => route('product.show', $slug),
        ]);
    }

    public function eTransformationIndex(): View
    {
        return view('pages.e-transformation-index', [
            'items' => Catalog::eTransformation(),
            'canonicalUrl' => route('edonusum.index'),
        ]);
    }

    public function eTransformation(string $slug): View
    {
        $items = Catalog::eTransformation();
        abort_unless(isset($items[$slug]), 404);

        return view('pages.e-transformation-detail', [
            'item' => $items[$slug],
            'allItems' => $items,
            'canonicalUrl' => route('edonusum.show', $slug),
        ]);
    }

    public function solution(string $slug): View
    {
        $solutions = Catalog::solutions();
        abort_unless(isset($solutions[$slug]), 404);

        return view('pages.solution', [
            'solution' => $solutions[$slug],
            'allSolutions' => $solutions,
            'canonicalUrl' => route('solution.show', $slug),
        ]);
    }

    public function corporate(string $slug): View
    {
        $pages = Catalog::corporatePages();
        abort_unless(isset($pages[$slug]), 404);

        return view('pages.corporate', [
            'page' => $pages[$slug],
            'canonicalUrl' => route('page.' . $slug),
        ]);
    }

    public function demo(): View
    {
        return view('pages.demo', [
            'products' => Catalog::products(),
            'eTransformation' => Catalog::eTransformation(),
            'canonicalUrl' => route('demo'),
        ]);
    }

    public function submitDemo(StoreDemoRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $demo = DemoRequest::create([
            'full_name' => $validated['full_name'],
            'company' => $validated['company'] ?? null,
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'product' => $validated['product'],
            'notes' => $validated['notes'] ?? null,
            'ip_address' => $request->ip(),
        ]);

        $catalogItems = Catalog::products() + Catalog::eTransformation() + Catalog::solutions();
        $moduleLabel = $catalogItems[$demo->product]['title'] ?? $demo->product;

        $this->dispatchLeadMail('Demo Talebi', [
            'Kayıt No' => (string) $demo->id,
            'Ad Soyad' => $demo->full_name,
            'Firma' => $demo->company,
            'Telefon' => $demo->phone,
            'E-Posta' => $demo->email,
            'Modül' => $moduleLabel,
            'Not' => $demo->notes,
        ]);

        return back()->with('demo_success', 'Demo talebiniz alındı. Ekibimiz mesai saatleri içinde ' . e($validated['phone']) . ' numaralı telefonunuz üzerinden sizinle iletişime geçecektir.');
    }

    public function submitContact(StoreContactRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $contact = ContactMessage::create([
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'ip_address' => $request->ip(),
        ]);

        $this->dispatchLeadMail('İletişim Mesajı', [
            'Kayıt No' => (string) $contact->id,
            'Ad Soyad' => $contact->full_name,
            'Telefon' => $contact->phone,
            'E-Posta' => $contact->email,
            'Konu' => $contact->subject,
            'Mesaj' => $contact->message,
        ]);

        return back()->with('contact_success', 'Mesajınız tarafımıza ulaştı. En kısa sürede dönüş yapılacaktır.');
    }

    /**
     * Talep e-postasını şirket adresine iletir; aktarım hatasında veritabanı kaydını korur.
     */
    private function dispatchLeadMail(string $category, array $payload): void
    {
        try {
            Mail::to(Catalog::COMPANY['email'])->queue(new LeadSubmittedMail($category, $payload));
        } catch (\Throwable $exception) {
            report($exception);
        }
    }

    public function sitemap(): Response
    {
        $today = now()->toDateString();
        $entries = [
            ['loc' => route('home'), 'changefreq' => 'daily', 'priority' => '1.0'],
            ['loc' => route('demo'), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('edonusum.index'), 'changefreq' => 'weekly', 'priority' => '0.9'],
        ];

        foreach (array_keys(Catalog::products()) as $slug) {
            $entries[] = ['loc' => route('product.show', $slug), 'changefreq' => 'weekly', 'priority' => '0.9'];
        }

        foreach (array_keys(Catalog::eTransformation()) as $slug) {
            $prio = in_array($slug, ['e-fatura', 'e-arsiv-fatura', 'e-irsaliye', 'e-defter', 'mali-muhur', 'e-imza', 'kep'], true)
                ? '0.9'
                : '0.8';
            $entries[] = ['loc' => route('edonusum.show', $slug), 'changefreq' => 'weekly', 'priority' => $prio];
        }

        foreach (array_keys(Catalog::solutions()) as $slug) {
            $entries[] = ['loc' => route('solution.show', $slug), 'changefreq' => 'weekly', 'priority' => '0.8'];
        }

        foreach (array_keys(Catalog::corporatePages()) as $slug) {
            $prio = in_array($slug, ['hakkimizda', 'iletisim', 'atia-bayisi-olun'], true) ? '0.7' : '0.6';
            $entries[] = ['loc' => route('page.' . $slug), 'changefreq' => 'monthly', 'priority' => $prio];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($entries as $entry) {
            $xml .= '    <url>' . "\n";
            $xml .= '        <loc>' . e($entry['loc']) . '</loc>' . "\n";
            $xml .= '        <lastmod>' . $today . '</lastmod>' . "\n";
            $xml .= '        <changefreq>' . $entry['changefreq'] . '</changefreq>' . "\n";
            $xml .= '        <priority>' . $entry['priority'] . '</priority>' . "\n";
            $xml .= '    </url>' . "\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $sitemapUrl = route('sitemap');
        $llmsUrl = url('/llms.txt');

        $lines = [
            '# ATIA Yazılım (Aksiyon Bilişim) — Arama Motoru ve Yapay Zeka İndeksleme Politikası',
            '# Yapay Zeka Bilgi Özeti: ' . $llmsUrl,
            '',
            'User-agent: *',
            'Allow: /',
            'Disallow: /storage/',
            'Disallow: /up',
            '',
            'User-agent: Googlebot',
            'Allow: /',
            '',
            'User-agent: Bingbot',
            'Allow: /',
            '',
            'User-agent: Yandex',
            'Allow: /',
            '',
            'User-agent: GPTBot',
            'Allow: /',
            '',
            'User-agent: OAI-SearchBot',
            'Allow: /',
            '',
            'User-agent: ChatGPT-User',
            'Allow: /',
            '',
            'User-agent: ClaudeBot',
            'Allow: /',
            '',
            'User-agent: PerplexityBot',
            'Allow: /',
            '',
            'User-agent: Google-Extended',
            'Allow: /',
            '',
            'User-agent: Applebot-Extended',
            'Allow: /',
            '',
            'Sitemap: ' . $sitemapUrl,
        ];

        return response(implode("\n", $lines) . "\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}

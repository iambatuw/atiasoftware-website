<?php

namespace App\Http\Controllers;

use App\Data\Catalog;
use App\Mail\LeadSubmittedMail;
use App\Models\ContactMessage;
use App\Models\DemoRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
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

    public function submitDemo(Request $request): RedirectResponse
    {
        $allowedProducts = array_merge(
            array_keys(Catalog::products()),
            array_keys(Catalog::eTransformation()),
            array_keys(Catalog::solutions()),
        );

        $validated = $request->validate([
            'website_url' => ['nullable', 'max:0'],
            'full_name' => ['required', 'string', 'min:2', 'max:120'],
            'company' => ['nullable', 'string', 'max:160'],
            'phone' => ['required', 'string', 'min:7', 'max:32'],
            'email' => ['nullable', 'email', 'max:160'],
            'product' => ['required', 'string', Rule::in($allowedProducts)],
            'notes' => ['nullable', 'string', 'max:1500'],
        ], [
            'website_url.max' => 'Form doğrulaması geçersiz görünüyor.',
            'full_name.required' => 'Lütfen adınızı ve soyadınızı yazın.',
            'phone.required' => 'Sizi arayabilmemiz için telefon numaranızı girin.',
            'email.email' => 'Geçerli bir e-posta adresi girin.',
            'product.required' => 'İlgilendiğiniz yazılım veya hizmeti seçin.',
            'product.in' => 'Seçilen ürün veya hizmet geçerli katalogda bulunmuyor.',
        ]);

        $demo = DemoRequest::create([
            'full_name' => $validated['full_name'],
            'company' => $validated['company'] ?? null,
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'product' => $validated['product'],
            'notes' => $validated['notes'] ?? null,
            'ip_address' => $request->ip(),
        ]);

        Mail::to(Catalog::COMPANY['email'])->queue(new LeadSubmittedMail('Demo Talebi', [
            'Kayıt No' => (string) $demo->id,
            'Ad Soyad' => $demo->full_name,
            'Firma' => $demo->company,
            'Telefon' => $demo->phone,
            'E-Posta' => $demo->email,
            'Modül' => $demo->product,
            'Not' => $demo->notes,
        ]));

        return back()->with('demo_success', 'Demo talebiniz alındı. Ekibimiz mesai saatleri içinde ' . e($validated['phone']) . ' numarasından sizinle iletişime geçecektir.');
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'website_url' => ['nullable', 'max:0'],
            'full_name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'min:7', 'max:32'],
            'email' => ['nullable', 'email', 'max:160'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'website_url.max' => 'Form doğrulaması geçersiz görünüyor.',
            'full_name.required' => 'Lütfen adınızı ve soyadınızı yazın.',
            'phone.required' => 'Telefon numaranızı girin.',
            'subject.required' => 'Lütfen konu başlığını belirtin.',
            'message.required' => 'Mesajınızı yazın.',
            'message.min' => 'Mesajınız en az 10 karakter olmalıdır.',
        ]);

        $contact = ContactMessage::create([
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'ip_address' => $request->ip(),
        ]);

        Mail::to(Catalog::COMPANY['email'])->queue(new LeadSubmittedMail('İletişim Mesajı', [
            'Kayıt No' => (string) $contact->id,
            'Ad Soyad' => $contact->full_name,
            'Telefon' => $contact->phone,
            'E-Posta' => $contact->email,
            'Konu' => $contact->subject,
            'Mesaj' => $contact->message,
        ]));

        return back()->with('contact_success', 'Mesajınız tarafımıza ulaştı. En kısa sürede dönüş yapılacaktır.');
    }

    public function sitemap(): Response
    {
        $urls = [
            route('home'),
            route('demo'),
            route('edonusum.index'),
        ];

        foreach (array_keys(Catalog::products()) as $slug) {
            $urls[] = route('product.show', $slug);
        }

        foreach (array_keys(Catalog::eTransformation()) as $slug) {
            $urls[] = route('edonusum.show', $slug);
        }

        foreach (array_keys(Catalog::solutions()) as $slug) {
            $urls[] = route('solution.show', $slug);
        }

        foreach (array_keys(Catalog::corporatePages()) as $slug) {
            $urls[] = route('page.' . $slug);
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $url) {
            $xml .= '    <url><loc>' . e($url) . '</loc><changefreq>weekly</changefreq></url>' . "\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}

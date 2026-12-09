<?php

namespace App\Http\Controllers;

use App\Data\Catalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'products' => Catalog::products(),
            'eTransformation' => Catalog::eTransformation(),
            'solutions' => Catalog::solutions(),
        ]);
    }

    public function product(string $slug): View
    {
        $products = Catalog::products();
        abort_unless(isset($products[$slug]), 404);

        return view('pages.product', [
            'product' => $products[$slug],
            'allProducts' => $products,
        ]);
    }

    public function eTransformationIndex(): View
    {
        return view('pages.e-transformation-index', [
            'items' => Catalog::eTransformation(),
        ]);
    }

    public function eTransformation(string $slug): View
    {
        $items = Catalog::eTransformation();
        abort_unless(isset($items[$slug]), 404);

        return view('pages.e-transformation-detail', [
            'item' => $items[$slug],
            'allItems' => $items,
        ]);
    }

    public function solution(string $slug): View
    {
        $solutions = Catalog::solutions();
        abort_unless(isset($solutions[$slug]), 404);

        return view('pages.solution', [
            'solution' => $solutions[$slug],
            'allSolutions' => $solutions,
        ]);
    }

    public function corporate(string $slug): View
    {
        $pages = Catalog::corporatePages();
        abort_unless(isset($pages[$slug]), 404);

        return view('pages.corporate', [
            'page' => $pages[$slug],
        ]);
    }

    public function demo(): View
    {
        return view('pages.demo', [
            'products' => Catalog::products(),
            'eTransformation' => Catalog::eTransformation(),
        ]);
    }

    public function submitDemo(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'min:2', 'max:120'],
            'company' => ['nullable', 'string', 'max:160'],
            'phone' => ['required', 'string', 'min:7', 'max:32'],
            'email' => ['nullable', 'email', 'max:160'],
            'product' => ['required', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1500'],
        ], [
            'full_name.required' => 'Lütfen adınızı ve soyadınızı yazın.',
            'phone.required' => 'Sizi arayabilmemiz için telefon numaranızı girin.',
            'email.email' => 'Geçerli bir e-posta adresi girin.',
            'product.required' => 'İlgilendiğiniz yazılım veya hizmeti seçin.',
        ]);

        $record = array_merge($validated, [
            'type' => 'demo_request',
            'submitted_at' => now()->toIso8601String(),
        ]);

        Storage::disk('local')->append('demo_requests.jsonl', json_encode($record, JSON_UNESCAPED_UNICODE));

        return back()->with('demo_success', 'Demo talebiniz alındı. Ekibimiz mesai saatleri içinde ' . $validated['phone'] . ' numarasından sizinle iletişime geçecektir.');
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'min:7', 'max:32'],
            'email' => ['nullable', 'email', 'max:160'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'full_name.required' => 'Lütfen adınızı ve soyadınızı yazın.',
            'phone.required' => 'Telefon numaranızı girin.',
            'subject.required' => 'Lütfen konu başlığını belirtin.',
            'message.required' => 'Mesajınızı yazın.',
            'message.min' => 'Mesajınız en az 10 karakter olmalıdır.',
        ]);

        $record = array_merge($validated, [
            'type' => 'contact_message',
            'submitted_at' => now()->toIso8601String(),
        ]);

        Storage::disk('local')->append('contact_messages.jsonl', json_encode($record, JSON_UNESCAPED_UNICODE));

        return back()->with('contact_success', 'Mesajınız tarafımıza ulaştı. En kısa sürede dönüş yapılacaktır.');
    }
}

<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

// Ürünler (both /urunler/{slug} and direct clean URLs matching atiasoft.net)
Route::get('/urunler/{slug}', [PageController::class, 'product'])
    ->where('slug', '[a-z0-9-]+')
    ->name('product.show');
foreach (['on-muhasebe', 'hizli-satis', 'adisyon-takip', 'uretim', 'teknik-servis', 'tekstil-yonetimi'] as $productSlug) {
    Route::get('/' . $productSlug, fn () => app(PageController::class)->product($productSlug))->name('legacy.' . $productSlug);
}

// E-Dönüşüm
Route::get('/e-donusum', [PageController::class, 'eTransformationIndex'])->name('edonusum.index');
Route::get('/e-donusum/{slug}', [PageController::class, 'eTransformation'])
    ->where('slug', '[a-z0-9-]+')
    ->name('edonusum.show');
foreach ([
    'e-fatura', 'e-arsiv-fatura', 'e-irsaliye', 'e-defter', 'e-mustahsil',
    'e-bilet', 'e-doviz', 'e-smm', 'e-mutabakat', 'kep', 'e-imza', 'mali-muhur',
    'e-bordro', 'e-belge-yonetim-sistemi-ebys', 'e-beyanname', 'personel-tesvik-sistemi',
] as $eSlug) {
    Route::get('/' . $eSlug, fn () => app(PageController::class)->eTransformation($eSlug))->name('legacy.' . $eSlug);
}

// Çözümler
Route::redirect('/cozumler/paygo-odeme-sistemleri', '/cozumler/pos-cozumleri', 301);
Route::redirect('/paygo-odeme-sistemleri', '/cozumler/pos-cozumleri', 301);
Route::redirect('/hugin', '/cozumler/pos-cozumleri', 301);
Route::get('/cozumler/{slug}', [PageController::class, 'solution'])
    ->where('slug', '[a-z0-9-]+')
    ->name('solution.show');
foreach (['donanim-satisi', 'bulut-yedekleme', 'internet-guvenligi', 'pos-cozumleri'] as $solSlug) {
    Route::get('/' . $solSlug, fn () => app(PageController::class)->solution($solSlug))->name('legacy.' . $solSlug);
}

// Demo & İletişim
Route::get('/demo', [PageController::class, 'demo'])->name('demo');
Route::post('/demo', [PageController::class, 'submitDemo'])
    ->middleware('throttle:5,1')
    ->name('demo.submit');
Route::post('/iletisim', [PageController::class, 'submitContact'])
    ->middleware('throttle:5,1')
    ->name('contact.submit');

// SEO Site Haritası ve Tarayıcı/Yapay Zeka Politikaları
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [PageController::class, 'robots'])->name('robots');

// Kurumsal ve Destek
foreach ([
    'hakkimizda', 'atia-bayisi-olun', 'banka-hesaplarimiz', 'aydinlatma-metni',
    'kariyer', 'dokumantasyon', 'indirmeler', 'iletisim',
] as $corpSlug) {
    Route::get('/' . $corpSlug, fn () => app(PageController::class)->corporate($corpSlug))->name('page.' . $corpSlug);
}

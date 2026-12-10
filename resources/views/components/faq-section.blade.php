@props([
    'faqs' => [],
    'title' => 'Sıkça Sorulan Sorular',
    'subtitle' => 'Kurulum, GİB mevzuat uyumu ve Çorlu, Tekirdağ, İstanbul destek süreçleri hakkında merak edilenler.',
    'sectionClass' => 'bg-surface-canvas border-t border-surface-border py-14 sm:py-16',
])

@if(count($faqs) > 0)
    @push('structured_data')
        @php
            $faqSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => array_map(fn (array $faq): array => [
                    '@type' => 'Question',
                    'name' => $faq['q'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $faq['a'],
                    ],
                ], $faqs),
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
    @endpush

    <section class="{{ $sectionClass }}">
        <div class="mx-auto max-w-4xl px-4 sm:px-6">
            <div class="mb-7">
                <p class="text-xs font-bold tracking-wide text-atia-600">Bilgi Bankası</p>
                <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold tracking-tight text-ink">{{ $title }}</h2>
                @if($subtitle)
                    <p class="mt-2 text-sm sm:text-base text-ink-secondary">{{ $subtitle }}</p>
                @endif
            </div>

            <div class="space-y-3">
                @foreach($faqs as $faq)
                    <details class="group atia-card overflow-hidden" @if($loop->first) open @endif>
                        <summary class="touch-target flex items-center justify-between gap-4 px-5 sm:px-6 py-4 text-left text-sm sm:text-base font-bold text-ink cursor-pointer list-none select-none">
                            <span>{{ $faq['q'] }}</span>
                            <svg class="h-5 w-5 shrink-0 text-atia-600 transition-transform duration-200 group-open:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                            </svg>
                        </summary>
                        <div class="border-t border-surface-border/80 px-5 sm:px-6 py-4 text-sm text-ink-secondary leading-relaxed">
                            <p class="max-w-[58ch]">{{ $faq['a'] }}</p>
                        </div>
                    </details>
                @endforeach
            </div>
        </div>
    </section>
@endif

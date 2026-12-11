@props([
    'id' => 'phone',
    'label' => 'Telefon Numarası *',
    'required' => true,
])

@php
    $countries = \App\Data\Catalog::phoneCountries();
    $oldCountry = strtoupper((string) old('phone_country', 'TR'));
    $selectedCountry = $countries[$oldCountry] ?? $countries['TR'];

    $rawOldPhone = (string) old('phone', '');
    $localOldPhone = $rawOldPhone;
    if ($rawOldPhone !== '' && str_starts_with($rawOldPhone, $selectedCountry['dial'])) {
        $localOldPhone = ltrim(substr($rawOldPhone, strlen($selectedCountry['dial'])));
    }
@endphp

<div class="relative" data-phone-field>
    <label for="{{ $id }}_local" class="block text-sm font-semibold text-ink">{{ $label }}</label>

    <input type="hidden" name="phone" value="{{ $rawOldPhone }}" data-phone-full>
    <input type="hidden" name="phone_country" value="{{ $selectedCountry['iso'] }}" data-phone-country>
    <input type="hidden" name="phone_dial_code" value="{{ $selectedCountry['dial'] }}" data-phone-dial>

    <div class="mt-1.5 flex items-stretch rounded-xl border {{ $errors->has('phone') ? 'border-red-500 bg-red-50/40' : 'border-surface-border bg-[#dce2e8]' }} focus-within:border-atia-600 focus-within:bg-surface-card transition-colors" data-phone-box>
        <button type="button"
            class="inline-flex items-center gap-2 shrink-0 px-3 py-2.5 text-sm font-semibold text-ink border-r border-surface-border/80 rounded-l-xl hover:bg-surface-card/70 transition-colors cursor-pointer"
            aria-haspopup="listbox"
            aria-expanded="false"
            aria-label="Ülke telefon kodu seçin"
            data-phone-country-btn>
            <span class="inline-flex items-center" data-phone-active-flag>{!! \App\Data\Catalog::countryFlagSvg($selectedCountry['iso']) !!}</span>
            <span class="tabular-nums text-xs sm:text-sm" data-phone-active-dial>{{ $selectedCountry['dial'] }}</span>
            <svg class="w-3.5 h-3.5 text-ink-secondary shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
            </svg>
        </button>

        <input type="tel"
            id="{{ $id }}_local"
            inputmode="tel"
            autocomplete="tel-national"
            value="{{ $localOldPhone }}"
            placeholder="{{ $selectedCountry['placeholder'] }}"
            @if($required) required @endif
            aria-invalid="{{ $errors->has('phone') ? 'true' : 'false' }}"
            aria-describedby="{{ $id }}_hint {{ $id }}_error"
            class="min-w-0 flex-1 bg-transparent px-3.5 py-3 text-sm text-ink placeholder:text-ink-secondary/85 focus:outline-none tabular-nums rounded-r-xl"
            data-phone-local>
    </div>

    <div class="hidden absolute left-0 right-0 sm:right-auto sm:w-80 top-full mt-1.5 z-50 rounded-2xl border border-surface-border bg-surface-card shadow-lg overflow-hidden"
        role="listbox"
        aria-label="Ülke alan kodları"
        data-phone-dropdown>
        <div class="p-2 border-b border-surface-border bg-surface-canvas/70">
            <input type="search"
                class="block w-full rounded-lg border border-surface-border bg-surface-card px-3 py-2 text-xs text-ink placeholder:text-ink-secondary/80 focus:border-atia-600 focus:outline-none"
                placeholder="Ülke veya alan kodu ara (örn. +49)..."
                aria-label="Ülke veya alan kodu ara"
                data-phone-search>
        </div>
        <div class="max-h-60 overflow-y-auto py-1" data-phone-list>
            @foreach($countries as $c)
                <button type="button"
                    role="option"
                    aria-selected="{{ $c['iso'] === $selectedCountry['iso'] ? 'true' : 'false' }}"
                    data-phone-option
                    data-iso="{{ $c['iso'] }}"
                    data-name="{{ $c['name'] }}"
                    data-dial="{{ $c['dial'] }}"
                    data-placeholder="{{ $c['placeholder'] }}"
                    data-min="{{ $c['min'] }}"
                    data-max="{{ $c['max'] }}"
                    data-search="{{ mb_strtolower($c['name'] . ' ' . $c['iso'] . ' ' . $c['dial']) }}"
                    class="w-full flex items-center justify-between gap-2 px-3 py-2 text-left text-xs sm:text-sm text-ink hover:bg-atia-100/70 transition-colors cursor-pointer {{ $c['iso'] === $selectedCountry['iso'] ? 'bg-atia-100 font-semibold' : '' }}">
                    <span class="flex items-center gap-2.5 min-w-0">
                        <span class="inline-flex items-center" data-option-flag>{!! \App\Data\Catalog::countryFlagSvg($c['iso']) !!}</span>
                        <span class="truncate">{{ $c['name'] }}</span>
                    </span>
                    <span class="tabular-nums text-ink-secondary font-medium shrink-0">{{ $c['dial'] }}</span>
                </button>
            @endforeach
        </div>
    </div>

    <p id="{{ $id }}_hint" class="mt-1 text-[11px] text-ink-secondary leading-snug" data-phone-hint>
        {{ $selectedCountry['dial'] === '+90' ? 'Başında 0 olmadan 10 hane girin (örn. 5XX XXX XX XX).' : $selectedCountry['name'] . ' (' . $selectedCountry['dial'] . ') formatında numaranızı girin.' }}
    </p>
    <p id="{{ $id }}_error" class="mt-1 text-xs font-medium text-red-700 {{ $errors->has('phone') ? '' : 'hidden' }}" role="alert" data-phone-error>
        @error('phone'){{ $message }}@enderror
    </p>
</div>

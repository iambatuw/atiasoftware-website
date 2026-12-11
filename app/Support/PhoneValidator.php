<?php

namespace App\Support;

use App\Data\Catalog;
use Illuminate\Validation\Validator;

class PhoneValidator
{
    /**
     * Ülke kodu ve yerel numarayı birleştirip standart telefon biçimine dönüştürür.
     */
    public static function normalizeInput(mixed $rawPhone, mixed $countryIso = null, mixed $dialCode = null): mixed
    {
        if (! is_string($rawPhone)) {
            return $rawPhone;
        }

        $clean = trim((string) preg_replace('/[\r\n\t]+/', ' ', $rawPhone));
        if ($clean === '') {
            return '';
        }

        $countries = Catalog::phoneCountries();
        $iso = is_string($countryIso) ? strtoupper(trim($countryIso)) : '';
        $dial = is_string($dialCode) ? trim($dialCode) : '';

        if ($iso !== '' && isset($countries[$iso])) {
            $dial = $countries[$iso]['dial'];
        }

        if ($dial !== '' && ! str_starts_with($clean, '+')) {
            $digits = preg_replace('/\D+/', '', $clean) ?? '';
            if ($digits === '') {
                return $clean;
            }

            if ($dial === '+90') {
                $digits = ltrim($digits, '0');
                if (strlen($digits) === 10) {
                    $digits = substr($digits, 0, 3) . ' ' . substr($digits, 3, 3) . ' ' . substr($digits, 6, 2) . ' ' . substr($digits, 8, 2);
                }
            }

            return $dial . ' ' . $digits;
        }

        return $clean;
    }

    /**
     * Seçilen ülkeye göre telefon numarası uzunluk ve biçim kontrolü uygular.
     */
    public static function validateWithValidator(Validator $validator, mixed $phone, mixed $countryIso = null): void
    {
        if (! is_string($phone) || $phone === '') {
            return;
        }

        if (! preg_match('/^[0-9+\s()-]{7,32}$/', $phone)) {
            return;
        }

        $countries = Catalog::phoneCountries();
        $iso = is_string($countryIso) ? strtoupper(trim($countryIso)) : '';
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if ($iso !== '' && isset($countries[$iso])) {
            $country = $countries[$iso];
            $dialDigits = preg_replace('/\D+/', '', $country['dial']) ?? '';
            $localDigits = str_starts_with($digits, $dialDigits)
                ? substr($digits, strlen($dialDigits))
                : $digits;

            if ($country['dial'] === '+90') {
                $localDigits = ltrim($localDigits, '0');
            }

            $len = strlen($localDigits);
            if ($len < $country['min'] || $len > $country['max']) {
                $validator->errors()->add(
                    'phone',
                    $country['dial'] === '+90'
                        ? $country['name'] . ' telefon numarası alan kodu hariç 10 haneli olmalıdır (örn. 5XX XXX XX XX).'
                        : $country['name'] . ' için geçerli bir telefon numarası girin (' . $country['min'] . '–' . $country['max'] . ' hane).'
                );
            }

            return;
        }

        if (strlen($digits) < 7 || strlen($digits) > 15) {
            $validator->errors()->add('phone', 'Telefon numarası en az 7, en fazla 15 rakamdan oluşmalıdır.');
        }
    }
}

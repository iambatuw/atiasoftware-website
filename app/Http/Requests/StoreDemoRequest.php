<?php

namespace App\Http\Requests;

use App\Data\Catalog;
use App\Support\PhoneValidator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreDemoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $cleanLine = fn (mixed $val): mixed => is_string($val)
            ? trim((string) preg_replace('/[\r\n\t]+/', ' ', $val))
            : $val;

        $notes = $this->input('notes');

        $this->merge([
            'full_name' => $cleanLine($this->input('full_name')),
            'company' => $cleanLine($this->input('company')),
            'phone_country' => $cleanLine($this->input('phone_country')),
            'phone' => PhoneValidator::normalizeInput(
                $this->input('phone'),
                $this->input('phone_country'),
                $this->input('phone_dial_code'),
            ),
            'email' => $cleanLine($this->input('email')),
            'product' => $cleanLine($this->input('product')),
            'notes' => is_string($notes) ? trim($notes) : $notes,
        ]);
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            PhoneValidator::validateWithValidator(
                $validator,
                $this->input('phone'),
                $this->input('phone_country'),
            );
        });
    }

    public function rules(): array
    {
        $allowedProducts = array_merge(
            array_keys(Catalog::products()),
            array_keys(Catalog::eTransformation()),
            array_keys(Catalog::solutions()),
        );

        return [
            'website_url' => ['nullable', 'max:0'],
            'full_name' => ['required', 'string', 'min:2', 'max:120'],
            'company' => ['nullable', 'string', 'max:160'],
            'phone' => ['required', 'string', 'min:7', 'max:32', 'regex:/^[0-9+\s()-]{7,32}$/'],
            'email' => ['nullable', 'email', 'max:160'],
            'product' => ['required', 'string', Rule::in($allowedProducts)],
            'notes' => ['nullable', 'string', 'max:1500'],
        ];
    }

    public function messages(): array
    {
        return [
            'website_url.max' => 'Form doğrulaması geçersiz görünüyor. Lütfen sayfayı yenileyip tekrar deneyin.',
            'full_name.required' => 'Lütfen adınızı ve soyadınızı yazın.',
            'full_name.min' => 'Ad soyad alanı en az 2 karakter olmalıdır.',
            'full_name.max' => 'Ad soyad alanı en fazla 120 karakter olabilir.',
            'company.max' => 'Firma adı en fazla 160 karakter olabilir.',
            'phone.required' => 'Sizi arayabilmemiz için telefon numaranızı girin.',
            'phone.min' => 'Telefon numarası en az 7 karakter olmalıdır.',
            'phone.regex' => 'Lütfen geçerli bir telefon numarası girin (yalnızca rakam kullanın).',
            'email.email' => 'Lütfen geçerli bir e-posta adresi girin.',
            'product.required' => 'Lütfen ilgilendiğiniz yazılım veya hizmeti seçin.',
            'product.in' => 'Seçilen ürün veya hizmet geçerli katalogda bulunmuyor.',
            'notes.max' => 'Notunuz en fazla 1500 karakter olabilir.',
        ];
    }
}

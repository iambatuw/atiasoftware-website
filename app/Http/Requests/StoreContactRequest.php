<?php

namespace App\Http\Requests;

use App\Support\PhoneValidator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreContactRequest extends FormRequest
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

        $message = $this->input('message');

        $this->merge([
            'full_name' => $cleanLine($this->input('full_name')),
            'phone_country' => $cleanLine($this->input('phone_country')),
            'phone' => PhoneValidator::normalizeInput(
                $this->input('phone'),
                $this->input('phone_country'),
                $this->input('phone_dial_code'),
            ),
            'email' => $cleanLine($this->input('email')),
            'subject' => $cleanLine($this->input('subject')),
            'message' => is_string($message) ? trim($message) : $message,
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
        return [
            'website_url' => ['nullable', 'max:0'],
            'full_name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'min:7', 'max:32', 'regex:/^[0-9+\s()-]{7,32}$/'],
            'email' => ['nullable', 'email', 'max:160'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'website_url.max' => 'Form doğrulaması geçersiz görünüyor. Lütfen sayfayı yenileyip tekrar deneyin.',
            'full_name.required' => 'Lütfen adınızı ve soyadınızı yazın.',
            'full_name.min' => 'Ad soyad alanı en az 2 karakter olmalıdır.',
            'full_name.max' => 'Ad soyad alanı en fazla 120 karakter olabilir.',
            'phone.required' => 'Sizi arayabilmemiz için telefon numaranızı girin.',
            'phone.min' => 'Telefon numarası en az 7 karakter olmalıdır.',
            'phone.regex' => 'Lütfen geçerli bir telefon numarası girin (yalnızca rakam kullanın).',
            'email.email' => 'Lütfen geçerli bir e-posta adresi girin.',
            'subject.required' => 'Lütfen konu başlığını belirtin.',
            'subject.max' => 'Konu başlığı en fazla 160 karakter olabilir.',
            'message.required' => 'Lütfen mesajınızı yazın.',
            'message.min' => 'Mesajınız en az 10 karakter olmalıdır.',
            'message.max' => 'Mesajınız en fazla 2000 karakter olabilir.',
        ];
    }
}

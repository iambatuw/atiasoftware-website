<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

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
            'phone' => $cleanLine($this->input('phone')),
            'email' => $cleanLine($this->input('email')),
            'subject' => $cleanLine($this->input('subject')),
            'message' => is_string($message) ? trim($message) : $message,
        ]);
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
            'website_url.max' => 'Form doğrulaması geçersiz görünüyor.',
            'full_name.required' => 'Lütfen adınızı ve soyadınızı yazın.',
            'phone.required' => 'Telefon numaranızı girin.',
            'phone.regex' => 'Lütfen geçerli bir telefon numarası girin.',
            'email.email' => 'Geçerli bir e-posta adresi girin.',
            'subject.required' => 'Lütfen konu başlığını belirtin.',
            'message.required' => 'Mesajınızı yazın.',
            'message.min' => 'Mesajınız en az 10 karakter olmalıdır.',
        ];
    }
}

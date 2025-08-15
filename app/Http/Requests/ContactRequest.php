<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'website'         => ['nullable','prohibited_unless:website,null'],

            // Time trap
            'form_started_at' => ['required','integer'],

            'customerName'    => ['required','string','max:100','regex:/^[a-zA-Z0-9\s\.\-\,\'\(\)]+$/'],
            'customerPhone'   => ['required','string','max:20','regex:/^\+?\d{8,20}$/'],
            'contactSubject'  => ['required','string','max:120','not_regex:/\r|\n/'], // cegah CRLF injection
            'contactMessage'  => ['nullable','string','max:3000'],
        ];
    }

    public function messages(): array
    {
        return [
            'website.prohibited_unless' => 'Form tidak valid.',
            'contactSubject.not_regex'  => 'Subjek tidak boleh mengandung baris baru.',
            'customerPhone.regex'  => 'Tulis nomor telpon dengan benar',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'customerName'   => $this->whenFilled('customerName', fn ($v) => trim(preg_replace('/\s+/', ' ', $v))),
            'customerPhone'  => $this->whenFilled('customerPhone', fn ($v) => preg_replace('/\s+/', '', trim($v))),
            'contactSubject' => $this->whenFilled('contactSubject', fn ($v) => trim(preg_replace('/\s+/', ' ', $v))),
            'contactMessage' => $this->whenFilled('contactMessage', fn ($v) => trim($v)),
        ]);
    }
}
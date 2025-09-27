<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutAddressRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'ship_name'    => ['required','string','max:200'],
            'ship_phone'   => ['required','string','max:20','regex:/^\+?\d{8,20}$/'],
            'ship_address' => ['required','string','max:2000'],
            'note'         => ['nullable','string','max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'ship_name.required'    => 'Nama penerima wajib diisi.',
            'ship_phone.required'   => 'No HP wajib diisi.',
            'ship_address.required' => 'Alamat wajib diisi.',
            'ship_phone.regex'         => 'Format no HP tidak valid.',
        ];
    }
}

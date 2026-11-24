<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // السماح لأي زائر بتقديم طلب
    }

    public function rules(): array
    {
        return [
            'full_name'    => ['required', 'string', 'max:255'],
            'email'        => ['required', 'email', 'max:255'],
            'phone'        => ['required', 'string', 'max:20'],
            'cv'           => ['required', 'file', 'mimes:pdf', 'max:5120'], // PDF فقط بحد أقصى 5 ميجا
            'cover_letter' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
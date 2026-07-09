<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PrediksiRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'teks' => ['required', 'string', 'min:3', 'max:1000'],
            'algoritma' => ['required', 'string', 'in:rf,knn'],
        ];
    }

    public function messages(): array
    {
        return [
            'teks.required' => 'Teks tidak boleh kosong.',
            'teks.min' => 'Teks minimal 3 karakter.',
            'algoritma.in' => 'Algoritma harus RF atau KNN.',
        ];
    }
}

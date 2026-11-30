<?php

namespace App\Http\Requests\Books;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBooksRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'judul' => ['sometimes', 'string', 'max:255'],
            'penulis' => ['sometimes', 'string', 'max:255'],
            'penerbit' => ['sometimes', 'string', 'max:255'],
            'tahun_terbit' => ['sometimes', 'integer'],
            'stok' => ['sometimes', 'string', 'min:0'],
            'file' => ['nullable', 'file', 'max:2048', 'mimes:jpg,jpeg,png'],
            'remove_file' => ['sometimes', 'boolean']
        ];
    }
}

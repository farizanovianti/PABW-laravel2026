<?php

namespace App\Http\Requests\Books;

use Illuminate\Foundation\Http\FormRequest;

class StoreBooksRequest extends FormRequest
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
            'judul' => ['required', 'string', 'max:255'],
            'penulis' => ['required', 'string', 'max:255'],
            'penerbit' => ['required', 'string', 'max:255'],
            'tahun_terbit' => ['required', 'integer'],
            'stok' => ['required', 'string', 'min:0'],
            'file' => ['nullable', 'file', 'max:2048', 'mimes:jpg,jpeg,png'],
        ];
    }

    public function messages(){
        return [
            'file.max' => 'Ukuran file maksimal 2 MB.',
            'file.mimes' => 'Tipe file harus gambar dengan ekstensi jpg, jpeg, dan png',
            'file.uploaded' => 'File gagal diunggah, periksa ukuran file.',
        ];
    }
}

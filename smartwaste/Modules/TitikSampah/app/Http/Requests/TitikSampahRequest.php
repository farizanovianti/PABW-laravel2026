<?php

namespace Modules\TitikSampah\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TitikSampahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_tps' => 'required|max:100',
            'kecamatan' => 'required|max:100',
            'deskripsi' => 'nullable',
            'kapasitas_kg'  => 'nullable|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_tps.required' => 'Nama TPS wajib diisi.',
            'kecamatan.required' => 'Kecamatan wajib diisi.',
        ];
    }
}

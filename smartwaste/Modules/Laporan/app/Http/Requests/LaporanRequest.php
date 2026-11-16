<?php

namespace Modules\Laporan\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LaporanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titik_sampah_id' => 'required|integer|exists:fasilitas,id',
            'volume_sampah' => 'required|min:1',
            'status_kondisi' => 'required|in:Normal,Penuh,Meluap',
            'deskripsi' => 'required|min:10',
            'foto_bukti' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'titik_sampah_id.required' => 'TPS wajib dipilih.',
            'volume_sampah.required' => 'Volume sampah wajib diisi.',
            'status_kondisi.required' => 'Status kondisi wajib dipilih',
            'deskripsi' => 'Deskripsi wajib diisi.',
            'foto_bukti.image' => 'File harus berupa gambar.',
            'foto_bukti.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}

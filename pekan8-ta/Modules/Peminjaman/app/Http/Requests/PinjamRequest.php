<?php
namespace Modules\Peminjaman\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PinjamRequest extends FormRequest
{
    /**
    * Get the validation rules that apply to the request.
    *
    * Bukti wajib saat tambah data, dan opsional saat edit (bukti lama tetap dipakai).
    *
    * @return array<string, array<int, mixed>>
    */
    public function rules(): array
    {
        $pinjam = $this->route('pinjam');
        return [
            'nama_peminjam' => ['required', 'string', 'max:255'],
            'judul_buku' => ['required', 'string', Rule::exists('bukus', 'judul')],
            'tanggal_pinjam' => ['required', 'date'],
            'tanggal_kembali' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
            'status' => ['required', Rule::in(['Dipinjam', 'Dikembalikan'])],
            'bukti' => [$pinjam ? 'nullable' : 'required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ];
    }

    /**
    * Get custom messages for validator errors.
    *
    * @return array<string, string>
    */
    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'date' => ':attribute harus berupa tanggal.',
            'judul_buku.exists' => 'Judul buku tidak ditemukan di daftar buku.',
            'tanggal_kembali.after_or_equal' => 'Tanggal kembali tidak boleh sebelum tanggal pinjam.',
            'status.in' => 'Status harus Dipinjam atau Dikembalikan.',
            'bukti.required' => 'Bukti peminjaman wajib diunggah.',
            'bukti.mimes' => 'Bukti harus berformat jpg, jpeg, png, atau pdf.',
            'bukti.max' => 'Ukuran bukti maksimal 2 MB.',
        ];
    }

    /**
    * Get custom attribute names for validator errors.
    *
    * @return array<string, string>
    */
    public function attributes(): array
    {
        return [
            'nama_peminjam' => 'Nama peminjam',
            'judul_buku' => 'Judul buku',
            'tanggal_pinjam' => 'Tanggal pinjam',
            'tanggal_kembali' => 'Tanggal kembali',
            'status' => 'Status',
            'bukti' => 'Bukti peminjaman',
        ];
    }

    /**
    * Determine if the user is authorized to make this request.
    */
    public function authorize(): bool
    {
        return true;
    }
}

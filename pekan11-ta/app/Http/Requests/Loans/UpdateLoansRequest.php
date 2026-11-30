<?php

namespace App\Http\Requests\Loans;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLoansRequest extends FormRequest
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
            'book_id' => ['sometimes', 'exists:books,id'],
            'tanggal_pinjam' => ['sometimes', 'date'],
            'tanggal_kembali' => ['sometimes', 'date'],
            'status' => ['sometimes', 'in:Dipinjam,Dikembalikan'],
        ];
    }
}

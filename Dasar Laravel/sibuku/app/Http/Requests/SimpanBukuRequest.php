<?php
namespace App\Http\Requests;
use App\Models\Buku;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SimpanBukuRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Praktikum lokal belum memakai login.
        return true;
    }
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('kode'))) {
            $this->merge(['kode' => strtoupper(trim($this->input('kode')))]);
        }
    }
    public function rules(): array
    {
        return [
            'kode' => ['required', 'string', 'max:20', 'regex:/^(?=.*[A-Z])(?=.*[0-9])[A-Z0-9-]+$/',
                Rule::unique('buku', 'kode')->ignore($this->route('buku'))],
            'judul' => ['required', 'string', 'max:150'],
            'penulis' => ['required', 'string', 'max:100'],
            'kategori' => ['required', Rule::in(Buku::KATEGORI)],
            'tahun' => ['required', 'integer', 'min:1900', 'max:'.(date('Y') + 1)],
            'stok' => ['required', 'integer', 'min:0', 'max:99999'],
        ];
    }
    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'kode.unique' => 'Kode buku sudah digunakan.',
            'kode.regex' => 'Kode harus memiliki minimal satu huruf dan satu angka; tanda hubung boleh digunakan.',
            'integer' => ':attribute harus angka bulat.',
            'min' => ':attribute minimal :min.',
            'max' => ':attribute maksimal :max.',
            'kategori.in' => 'Pilih kategori yang tersedia.',
        ];
    }
}
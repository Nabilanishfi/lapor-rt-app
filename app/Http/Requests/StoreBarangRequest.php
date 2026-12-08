<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\KondisiBarang;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBarangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'foto' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'nama' => ['required', 'string', 'max:120'],
            'lokasi' => ['required', 'string', 'max:120'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:100000'],
            'satuan' => ['required', 'string', 'max:30'],
            'kondisi' => ['required', Rule::enum(KondisiBarang::class)],
            'catatan' => ['nullable', 'string', 'max:500'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'required' => ':Attribute belum diisi.',
            'foto.required' => 'Foto barangnya belum ada. Ambil foto dulu ya.',
            'foto.uploaded' => 'Foto gagal terkirim, mungkin ukurannya terlalu besar. Coba ambil ulang.',
            'foto.mimes' => 'Foto harus berformat JPG, PNG, atau WEBP.',
            'foto.file' => 'Foto tidak terbaca. Coba ambil ulang.',
            'foto.max' => 'Foto maksimal 10 MB.',
            'jumlah.integer' => 'Jumlah harus angka bulat.',
            'jumlah.min' => 'Jumlah minimal 1.',
            'jumlah.max' => 'Jumlah terlalu besar.',
            'kondisi.enum' => 'Pilih salah satu kondisi.',
            'max.string' => ':Attribute maksimal :max huruf.',
            'string' => ':Attribute tidak valid.',
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['nama' => 'nama barang', 'lokasi' => 'lokasi atau ruangan'];
    }
}

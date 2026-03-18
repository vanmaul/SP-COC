<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SuratJalanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nomor_sj'            => 'nullable|string|max:50|unique:surat_jalans,nomor_sj',
            'tanggal'             => 'required|date',
            'surat_permintaan_id' => 'required|exists:surat_permintaans,id',
            'pengirim_nama'       => 'required|string|max:255',
            'pengirim_alamat'     => 'required|string|max:500',
            'penerima_nama'       => 'required|string|max:255',
            'penerima_alamat'     => 'required|string|max:500',
            'alamat_tujuan'       => 'nullable|string|max:500',
            'catatan'             => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'surat_permintaan_id.required' => 'Surat Permintaan harus dipilih',
            'surat_permintaan_id.exists'   => 'Surat Permintaan tidak valid',
            'tanggal.required'             => 'Tanggal harus diisi',
            'pengirim_nama.required'       => 'Nama pengirim harus diisi',
            'pengirim_alamat.required'     => 'Alamat pengirim harus diisi',
            'penerima_nama.required'       => 'Nama penerima harus diisi',
            'penerima_alamat.required'     => 'Alamat penerima harus diisi',
        ];
    }
}

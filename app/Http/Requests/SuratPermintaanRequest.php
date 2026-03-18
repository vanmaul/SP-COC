<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SuratPermintaanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $user = \Illuminate\Support\Facades\Auth::user();

        // Staff OC boleh langsung submit tanpa memilih cabang tujuan.
        if ($user?->isStaffOC()) {
            $cabangRule = 'nullable|exists:cabangs,id';
        } else {
            $cabangRule = $user?->cabang_id
                ? 'nullable|exists:cabangs,id'
                : 'required|exists:cabangs,id';
        }

        return [
            'nomor_sp'           => 'nullable|string|max:50|unique:surat_permintaans,nomor_sp',
            'tanggal'            => 'nullable|date',
            'cabang_id'          => $cabangRule,
            'keperluan'          => 'nullable|string|max:500',
            'catatan'            => 'nullable|string|max:1000',
            'tanggal_dibutuhkan' => 'nullable|date|after_or_equal:today',
            '_action'            => 'nullable|string',
            
            'details' => 'required|array|min:1',
            'details.*.barang_id' => 'required|exists:barangs,id',
            'details.*.qty_diminta' => 'required|integer|min:1',
            'details.*.keterangan' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'details.required'              => 'Minimal harus ada 1 barang yang diminta',
            'details.*.barang_id.required'  => 'Barang harus dipilih',
            'details.*.barang_id.exists'    => 'Barang tidak valid',
            'details.*.qty_diminta.required'=> 'Jumlah harus diisi',
            'details.*.qty_diminta.min'     => 'Jumlah minimal 1',
            'tanggal_dibutuhkan.after_or_equal' => 'Tanggal dibutuhkan tidak boleh kurang dari hari ini',
            'cabang_id.required'            => 'Cabang tujuan harus dipilih',
        ];
    }
}

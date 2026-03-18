@extends('layouts.app')

@section('title', 'Edit Surat Permintaan')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <h2 class="text-2xl font-bold tracking-tight text-slate-900"><i class="bi bi-pencil text-blue-600"></i> Edit Surat Permintaan</h2>
        <a href="{{ route('surat-permintaan.show', $suratPermintaan) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <form action="{{ route('surat-permintaan.update', $suratPermintaan) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="rounded-2xl border border-blue-100 bg-white/90 shadow-sm">
            <div class="border-b border-blue-100 bg-blue-600 px-5 py-3 text-white">
                <h5 class="mb-0 text-sm font-semibold uppercase tracking-wide">Informasi Umum</h5>
            </div>
            <div class="p-5">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-sm font-semibold text-slate-700">Tanggal <span class="text-rose-600">*</span></label>
                        <input type="date" name="tanggal" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" 
                               value="{{ old('tanggal', $suratPermintaan->tanggal) }}" required>
                        @error('tanggal')
                            <div class="mt-1 text-xs text-rose-600">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-semibold text-slate-700">Tanggal Dibutuhkan</label>
                        <input type="date" name="tanggal_dibutuhkan" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" 
                               value="{{ old('tanggal_dibutuhkan', $suratPermintaan->tanggal_dibutuhkan) }}">
                        @error('tanggal_dibutuhkan')
                            <div class="mt-1 text-xs text-rose-600">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-1 block text-sm font-semibold text-slate-700">Keperluan <span class="text-rose-600">*</span></label>
                        <textarea name="keperluan" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" 
                                  rows="3" required>{{ old('keperluan', $suratPermintaan->keperluan) }}</textarea>
                        @error('keperluan')
                            <div class="mt-1 text-xs text-rose-600">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-1 block text-sm font-semibold text-slate-700">Catatan</label>
                        <textarea name="catatan" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" 
                                  rows="2">{{ old('catatan', $suratPermintaan->catatan) }}</textarea>
                        @error('catatan')
                            <div class="mt-1 text-xs text-rose-600">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div>
                <div class="flex justify-end gap-2">
                    <a href="{{ route('surat-permintaan.show', $suratPermintaan) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        <i class="bi bi-x-circle"></i> Batal
                    </a>
                    <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                        <i class="bi bi-save"></i> Update
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

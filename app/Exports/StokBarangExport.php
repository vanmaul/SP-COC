<?php

namespace App\Exports;

use App\Models\Barang;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StokBarangExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return Barang::with(['kategori', 'satuan'])->get();
    }

    public function headings(): array
    {
        return [
            'Kode',
            'Nama Barang',
            'Kategori',
            'Satuan',
            'Stok Saat Ini',
            'Minimal Stok',
            'Status',
        ];
    }

    public function map($barang): array
    {
        $status = $barang->stok <= $barang->minimal_stok ? 'Low Stock' : 'Normal';
        
        return [
            $barang->kode,
            $barang->nama,
            $barang->kategori->nama ?? '-',
            $barang->satuan->nama ?? '-',
            $barang->stok,
            $barang->minimal_stok,
            $status,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}

<?php

namespace App\Exports;

use App\Models\Barang;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class KartuStokExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function __construct(private array $filters = [])
    {
    }

    public function collection()
    {
        $query = Barang::with(['kategori', 'satuan'])->where('is_active', true);

        if (!empty($this->filters['jenis']) && in_array($this->filters['jenis'], ['atk', 'material_promosi'])) {
            $query->where('jenis', $this->filters['jenis']);
        }

        if (!empty($this->filters['stock_status'])) {
            if ($this->filters['stock_status'] === 'low') {
                $query->whereRaw('stok <= minimal_stok');
            }

            if ($this->filters['stock_status'] === 'normal') {
                $query->whereRaw('stok > minimal_stok');
            }
        }

        if (!empty($this->filters['search'])) {
            $search = trim($this->filters['search']);
            $query->where(function ($q) use ($search) {
                $q->where('kode_barang', 'like', "%{$search}%")
                    ->orWhere('nama_barang', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('jenis')->orderBy('nama_barang')->get();
    }

    public function headings(): array
    {
        return [
            'Kode Barang',
            'Nama Barang',
            'Jenis',
            'Kategori',
            'Satuan',
            'Stok',
            'Minimal Stok',
            'Status',
        ];
    }

    public function map($barang): array
    {
        $isLow = (int) $barang->stok <= (int) $barang->minimal_stok;

        return [
            $barang->kode_barang,
            $barang->nama_barang,
            $barang->jenis === 'atk' ? 'ATK' : 'MATPROM',
            $barang->kategori->nama_kategori ?? '-',
            $barang->satuan->nama_satuan ?? '-',
            $barang->stok,
            $barang->minimal_stok,
            $isLow ? 'Perlu Restok' : 'Aman',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}

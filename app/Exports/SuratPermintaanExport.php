<?php

namespace App\Exports;

use App\Models\SuratPermintaan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SuratPermintaanExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = SuratPermintaan::with(['user', 'cabang', 'details.barang']);

        if (isset($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        if (isset($this->filters['date_from'])) {
            $query->whereDate('created_at', '>=', $this->filters['date_from']);
        }

        if (isset($this->filters['date_to'])) {
            $query->whereDate('created_at', '<=', $this->filters['date_to']);
        }

        return $query->latest()->get();
    }

    public function headings(): array
    {
        return [
            'No. Surat',
            'Tanggal',
            'Pemohon',
            'Cabang',
            'Status',
            'Total Item',
            'Keperluan',
            'Tanggal Dibutuhkan',
        ];
    }

    public function map($suratPermintaan): array
    {
        return [
            $suratPermintaan->nomor_surat,
            $suratPermintaan->created_at->format('d/m/Y'),
            $suratPermintaan->user->name,
            $suratPermintaan->cabang->nama ?? '-',
            $this->getStatusLabel($suratPermintaan->status),
            $suratPermintaan->details->count(),
            $suratPermintaan->keperluan,
            $suratPermintaan->tanggal_dibutuhkan->format('d/m/Y'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    private function getStatusLabel($status)
    {
        $labels = [
            'draft' => 'Draft',
            'pending' => 'Menunggu Approval',
            'approved_kadiv' => 'Disetujui Kadiv',
            'approved_manager' => 'Disetujui Manager',
            'rejected' => 'Ditolak',
            'revised' => 'Perlu Revisi',
        ];

        return $labels[$status] ?? $status;
    }
}

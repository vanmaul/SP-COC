<?php

namespace App\Exports;

use App\Models\SuratPermintaan;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SuratPermintaanBulananExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function __construct(private string $month, private array $filters = [])
    {
    }

    public function collection()
    {
        [$year, $monthNum] = explode('-', $this->month);

        $query = SuratPermintaan::with(['cabang', 'user'])
            ->whereYear('tanggal', (int) $year)
            ->whereMonth('tanggal', (int) $monthNum);

        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        if (!empty($this->filters['cabang_id'])) {
            $query->where('cabang_id', $this->filters['cabang_id']);
        }

        if (!empty($this->filters['search'])) {
            $search = trim($this->filters['search']);
            $query->where(function ($q) use ($search) {
                $q->where('nomor_sp', 'like', "%{$search}%")
                    ->orWhere('keperluan', 'like', "%{$search}%");
            });
        }

        return $query->latest()->get();
    }

    public function headings(): array
    {
        return [
            'No. SP',
            'Tanggal',
            'Cabang',
            'Pembuat',
            'Keperluan',
            'Status',
        ];
    }

    public function map($sp): array
    {
        $statusText = match ($sp->status) {
            'disetujui_kepala_cabang' => 'Disetujui KC',
            'disetujui_ra' => 'Disetujui RA',
            'disetujui_manager' => 'Disetujui Manager',
            'dalam_proses_approval' => 'Dalam Proses',
            default => ucwords(str_replace('_', ' ', $sp->status)),
        };

        return [
            $sp->nomor_sp,
            $sp->tanggal ? Carbon::parse($sp->tanggal)->format('d/m/Y') : '-',
            $sp->cabang->nama_cabang ?? '-',
            $sp->user->name ?? '-',
            $sp->keperluan,
            $statusText,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}

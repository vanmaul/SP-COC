<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfHelper
{
    /**
     * Generate PDF dari view
     */
    public static function generate(string $view, array $data, string $filename, array $options = [])
    {
        $pdf = Pdf::loadView($view, $data);

        // Set paper size (default A4)
        $paper = $options['paper'] ?? 'a4';
        $orientation = $options['orientation'] ?? 'portrait';
        
        $pdf->setPaper($paper, $orientation);

        // Options
        if (isset($options['margins'])) {
            $pdf->setOption('margin-top', $options['margins']['top'] ?? 10);
            $pdf->setOption('margin-right', $options['margins']['right'] ?? 10);
            $pdf->setOption('margin-bottom', $options['margins']['bottom'] ?? 10);
            $pdf->setOption('margin-left', $options['margins']['left'] ?? 10);
        }

        return $pdf;
    }

    /**
     * Download PDF
     */
    public static function download(string $view, array $data, string $filename, array $options = [])
    {
        $pdf = self::generate($view, $data, $filename, $options);
        return $pdf->download($filename);
    }

    /**
     * Stream PDF (view in browser)
     */
    public static function stream(string $view, array $data, string $filename, array $options = [])
    {
        $pdf = self::generate($view, $data, $filename, $options);
        return $pdf->stream($filename);
    }

    /**
     * Save PDF to storage
     */
    public static function save(string $view, array $data, string $path, array $options = [])
    {
        $pdf = self::generate($view, $data, basename($path), $options);
        Storage::put($path, $pdf->output());
        return $path;
    }

    /**
     * Generate Surat Permintaan PDF
     */
    public static function suratPermintaan($suratPermintaan, $action = 'stream')
    {
        $filename = "SP_{$suratPermintaan->nomor_sp}.pdf";
        $filename = str_replace('/', '_', $filename);

        $data = [
            'suratPermintaan' => $suratPermintaan->load([
                'details.barang.satuan',
                'cabang',
                'divisi',
                'user',
                'approvedByKadiv',
                'approvedByManager'
            ])
        ];

        if ($action === 'download') {
            return self::download('surat-permintaan.print', $data, $filename);
        }

        return self::stream('surat-permintaan.print', $data, $filename);
    }

    /**
     * Generate Surat Jalan PDF
     */
    public static function suratJalan($suratJalan, $action = 'stream')
    {
        $filename = "SJ_{$suratJalan->nomor_sj}.pdf";
        $filename = str_replace('/', '_', $filename);

        $data = [
            'suratJalan' => $suratJalan->load([
                'details.barang.satuan',
                'cabang',
                'suratPermintaan',
                'signedByOc',
                'signedByManager'
            ])
        ];

        $options = [
            'paper' => 'f4',
            'orientation' => 'landscape'
        ];

        if ($action === 'download') {
            return self::download('surat-jalan.print', $data, $filename, $options);
        }

        return self::stream('surat-jalan.print', $data, $filename, $options);
    }
}

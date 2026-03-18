<?php

namespace App\Services;

use App\Models\SignatureDocument;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Support\Facades\Storage;
use setasign\Fpdi\Fpdi;

class PdfSigningService
{
    /**
     * Generate a stamped PDF: original pages + signature certificate page appended.
     * Returns path to the temp output file, or null on failure.
     */
    public function generateStampedPdf(SignatureDocument $doc): ?string
    {
        $originalPath = Storage::disk('public')->path($doc->file_path);
        $mime         = strtolower($doc->file_mime ?? '');

        // Only supports PDF input for FPDI import
        if (!in_array($mime, ['application/pdf', 'application/x-pdf']) &&
            !str_ends_with(strtolower($doc->file_original_name ?? ''), '.pdf')) {
            return null;
        }

        $signedRequests = $doc->requests()->where('status', 'sudah_ttd')
            ->with('user')
            ->orderBy('urutan')
            ->get();

        if ($signedRequests->isEmpty()) {
            return null;
        }

        try {
            // Generate QR PNG temp files
            $qrTempFiles = [];
            foreach ($signedRequests as $req) {
                if (!$req->token) continue;
                $qrFile = $this->generateQrPng($req->verify_url);
                if ($qrFile) {
                    $qrTempFiles[$req->id] = $qrFile;
                }
            }

            $fpdi = new Fpdi('P', 'mm');
            $fpdi->SetAutoPageBreak(false);
            $fpdi->SetMargins(0, 0, 0);

            // Import original PDF pages (may throw on non-traditional XRef)
            $pageCount = $fpdi->setSourceFile($originalPath);
            for ($i = 1; $i <= $pageCount; $i++) {
                $tplId = $fpdi->importPage($i);
                $size  = $fpdi->getTemplateSize($tplId);
                $fpdi->AddPage(
                    $size['width'] > $size['height'] ? 'L' : 'P',
                    [$size['width'], $size['height']]
                );
                $fpdi->useTemplate($tplId, 0, 0, $size['width'], $size['height']);
            }

            // Add signature certificate page (A4)
            $this->addSignaturePage($fpdi, $doc, $signedRequests, $qrTempFiles);

            $outPath = tempnam(sys_get_temp_dir(), 'ttd_stamped_') . '.pdf';
            $fpdi->Output($outPath, 'F');

            // Clean up QR temp files
            foreach ($qrTempFiles as $f) {
                @unlink($f);
            }

            return $outPath;
        } catch (\Exception $e) {
            // FPDI may fail on certain PDFs (cross-reference streams) — fall back
            \Log::warning('PdfSigningService: FPDI failed: ' . $e->getMessage());

            // Cleanup
            foreach ($qrTempFiles ?? [] as $f) {
                @unlink($f);
            }

            // Fall back: generate a standalone certificate-only PDF
            return $this->generateCertificateOnlyPdf($doc, $signedRequests);
        }
    }

    /**
     * Generate just a signature certificate PDF (used as fallback or standalone).
     */
    public function generateCertificateOnlyPdf(SignatureDocument $doc, $signedRequests = null): ?string
    {
        try {
            if ($signedRequests === null) {
                $signedRequests = $doc->requests()->where('status', 'sudah_ttd')
                    ->with('user')->orderBy('urutan')->get();
            }

            $qrTempFiles = [];
            foreach ($signedRequests as $req) {
                if (!$req->token) continue;
                $qrFile = $this->generateQrPng($req->verify_url);
                if ($qrFile) {
                    $qrTempFiles[$req->id] = $qrFile;
                }
            }

            $fpdi = new Fpdi('P', 'mm');
            $fpdi->SetAutoPageBreak(false);
            $fpdi->SetMargins(0, 0, 0);

            $this->addSignaturePage($fpdi, $doc, $signedRequests, $qrTempFiles);

            $outPath = tempnam(sys_get_temp_dir(), 'ttd_cert_') . '.pdf';
            $fpdi->Output($outPath, 'F');

            foreach ($qrTempFiles as $f) {
                @unlink($f);
            }

            return $outPath;
        } catch (\Exception $e) {
            \Log::error('PdfSigningService: Certificate generation failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Add a styled signature certificate page to the Fpdi instance.
     */
    private function addSignaturePage(Fpdi $fpdi, SignatureDocument $doc, $signedRequests, array $qrTempFiles): void
    {
        $fpdi->AddPage('P', [210, 297]);

        // Background header bar
        $fpdi->SetFillColor(30, 64, 175);   // blue-800
        $fpdi->Rect(0, 0, 210, 40, 'F');

        // Header text
        $fpdi->SetTextColor(255, 255, 255);
        $fpdi->SetFont('Helvetica', 'B', 14);
        $fpdi->SetXY(15, 10);
        $fpdi->Cell(180, 8, 'SERTIFIKAT TANDA TANGAN DIGITAL', 0, 1, 'C');

        $fpdi->SetFont('Helvetica', '', 9);
        $fpdi->SetXY(15, 20);
        $fpdi->Cell(180, 6, 'OCMS - Operational & Commercial Management System', 0, 1, 'C');

        $fpdi->SetXY(15, 28);
        $fpdi->Cell(180, 6, 'Dokumen ini telah ditandatangani secara digital dan dapat diverifikasi', 0, 1, 'C');

        // Document info box
        $fpdi->SetFillColor(248, 250, 252); // slate-50
        $fpdi->SetDrawColor(226, 232, 240); // slate-200
        $fpdi->SetTextColor(30, 41, 59);    // slate-800
        $fpdi->Rect(15, 45, 180, 28, 'FD');

        $fpdi->SetFont('Helvetica', 'B', 10);
        $fpdi->SetXY(20, 50);
        $fpdi->Cell(80, 6, 'Judul Dokumen:', 0, 0);
        $fpdi->SetFont('Helvetica', '', 10);
        $fpdi->SetXY(60, 50);
        $fpdi->Cell(130, 6, $this->truncate($doc->judul, 60), 0, 1);

        $fpdi->SetFont('Helvetica', 'B', 9);
        $fpdi->SetXY(20, 58);
        $fpdi->Cell(40, 5, 'Diunggah oleh:', 0, 0);
        $fpdi->SetFont('Helvetica', '', 9);
        $fpdi->SetXY(60, 58);
        $fpdi->Cell(70, 5, $doc->uploader->name ?? '-', 0, 0);

        $fpdi->SetFont('Helvetica', 'B', 9);
        $fpdi->SetXY(130, 58);
        $fpdi->Cell(30, 5, 'Tanggal:', 0, 0);
        $fpdi->SetFont('Helvetica', '', 9);
        $fpdi->SetXY(150, 58);
        $fpdi->Cell(40, 5, $doc->created_at->format('d M Y'), 0, 1);

        $fpdi->SetFont('Helvetica', 'B', 9);
        $fpdi->SetXY(20, 65);
        $fpdi->Cell(40, 5, 'Status:', 0, 0);
        $fpdi->SetFont('Helvetica', '', 9);
        $fpdi->SetXY(60, 65);
        $fpdi->Cell(40, 5, strtoupper($doc->status_label), 0, 1);

        // Section title: Penanda Tangan
        $fpdi->SetFont('Helvetica', 'B', 10);
        $fpdi->SetTextColor(30, 64, 175);
        $fpdi->SetXY(15, 78);
        $fpdi->Cell(180, 7, 'PENANDA TANGAN', 0, 1);

        $fpdi->SetDrawColor(30, 64, 175);
        $fpdi->Line(15, 85, 195, 85);

        // Signature blocks — 2 per row
        $colW    = 85;
        $colGap  = 10;
        $startX  = 15;
        $startY  = 88;
        $blockH  = 55;
        $qrSize  = 28;

        $fpdi->SetTextColor(30, 41, 59);
        $fpdi->SetDrawColor(226, 232, 240);

        foreach ($signedRequests as $k => $req) {
            $col = $k % 2;
            $row = intdiv($k, 2);
            $x   = $startX + $col * ($colW + $colGap);
            $y   = $startY + $row * ($blockH + 6);

            if ($y + $blockH > 282) break; // prevent overflow

            // Card border
            $fpdi->SetFillColor(255, 255, 255);
            $fpdi->Rect($x, $y, $colW, $blockH, 'FD');

            // Signer number badge
            $fpdi->SetFillColor(30, 64, 175);
            $fpdi->Rect($x + 3, $y + 3, 8, 8, 'F');
            $fpdi->SetTextColor(255, 255, 255);
            $fpdi->SetFont('Helvetica', 'B', 8);
            $fpdi->SetXY($x + 3, $y + 3.5);
            $fpdi->Cell(8, 5, (string)$req->urutan, 0, 0, 'C');

            // Name
            $fpdi->SetTextColor(30, 41, 59);
            $fpdi->SetFont('Helvetica', 'B', 9);
            $fpdi->SetXY($x + 14, $y + 3);
            $fpdi->Cell($colW - 18, 5, $this->truncate($req->user->name ?? '-', 28), 0, 1);

            // Role
            $fpdi->SetFont('Helvetica', '', 8);
            $fpdi->SetTextColor(100, 116, 139);
            $fpdi->SetXY($x + 14, $y + 9);
            $fpdi->Cell($colW - 18, 4, $req->role_display, 0, 1);

            // Signed at
            if ($req->signed_at) {
                $fpdi->SetFont('Helvetica', '', 7.5);
                $fpdi->SetTextColor(71, 85, 105);
                $fpdi->SetXY($x + 4, $y + 15);
                $fpdi->Cell($colW - 8, 4, 'TTD: ' . \Carbon\Carbon::parse($req->signed_at)->format('d/m/Y H:i'), 0, 1);
            }

            // QR code
            if (isset($qrTempFiles[$req->id]) && file_exists($qrTempFiles[$req->id])) {
                $qrX = $x + ($colW - $qrSize) / 2;
                $fpdi->Image($qrTempFiles[$req->id], $qrX, $y + 20, $qrSize, $qrSize, 'PNG');
            }

            // "Valid" stamp text below QR
            $fpdi->SetFont('Helvetica', 'B', 7);
            $fpdi->SetTextColor(22, 163, 74);
            $fpdi->SetXY($x + 4, $y + $blockH - 7);
            $fpdi->Cell($colW - 8, 5, chr(10004) . ' TANDA TANGAN SAH', 0, 0, 'C');
        }

        // Footer
        $fpdi->SetFillColor(30, 64, 175);
        $fpdi->Rect(0, 282, 210, 15, 'F');
        $fpdi->SetTextColor(255, 255, 255);
        $fpdi->SetFont('Helvetica', '', 7);
        $fpdi->SetXY(10, 285);
        $fpdi->Cell(190, 5, 'Dokumen ini diterbitkan secara digital oleh OCMS. Scan QR code di atas untuk memverifikasi keaslian tanda tangan.', 0, 1, 'C');
        $fpdi->SetXY(10, 290);
        $fpdi->Cell(190, 5, 'Dihasilkan pada: ' . now()->format('d M Y, H:i:s') . ' WIB', 0, 1, 'C');
    }

    /**
     * Generate a QR code PNG file. Returns temp file path or null.
     */
    private function generateQrPng(string $url): ?string
    {
        try {
            $options = new QROptions;
            $options->outputType    = QRCode::OUTPUT_IMAGE_PNG;
            $options->outputBase64  = false;
            $options->scale         = 7;
            $options->imageTransparent = false;

            $pngData = (new QRCode($options))->render($url);
            $tmpFile = tempnam(sys_get_temp_dir(), 'qr_ttd_') . '.png';
            file_put_contents($tmpFile, $pngData);
            return $tmpFile;
        } catch (\Exception $e) {
            \Log::warning('QR generation failed: ' . $e->getMessage());
            return null;
        }
    }

    private function truncate(string $str, int $max): string
    {
        return mb_strlen($str) > $max ? mb_substr($str, 0, $max - 3) . '...' : $str;
    }
}

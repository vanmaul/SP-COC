<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\SignatureDocument;
use App\Models\SignatureRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class SignatureDocumentSeeder extends Seeder
{
    /**
     * Sample TTD documents covering all roles.
     */
    public function run(): void
    {
        // Ensure storage folder exists
        Storage::disk('public')->makeDirectory('ttd-documents');

        // Role priority for who uploads what and who signs
        $roleGroups = [
            'super_admin'           => 'Super Admin',
            'manager'               => 'Manager Operational',
            'staff_oc'              => 'Staff OC',
            'kepala_divisi'         => 'Kepala Divisi',
            'kepala_report_analyst' => 'SPV Report Analyst',
            'kepala_cabang'         => 'Kepala Cabang',
            'cabang'                => 'Staff Cabang',
        ];

        // Sample document definitions: [title, description, uploader_role, signer_roles[]]
        $samples = [
            [
                'judul'       => 'Surat Persetujuan Anggaran Operasional Q1',
                'deskripsi'   => 'Dokumen persetujuan anggaran operasional untuk kuartal pertama.',
                'uploader'    => 'manager',
                'signers'     => ['kepala_divisi', 'super_admin'],
            ],
            [
                'judul'       => 'Berita Acara Serah Terima Barang',
                'deskripsi'   => 'Dokumen serah terima barang antar divisi.',
                'uploader'    => 'staff_oc',
                'signers'     => ['manager', 'kepala_divisi'],
            ],
            [
                'judul'       => 'Laporan Kinerja Cabang Periode Maret',
                'deskripsi'   => 'Laporan kinerja bulanan cabang untuk review manajemen.',
                'uploader'    => 'kepala_cabang',
                'signers'     => ['manager', 'kepala_report_analyst'],
            ],
            [
                'judul'       => 'Surat Kuasa Operasional Cabang',
                'deskripsi'   => 'Surat kuasa untuk operasional lapangan cabang.',
                'uploader'    => 'super_admin',
                'signers'     => ['manager', 'kepala_cabang', 'cabang'],
            ],
            [
                'judul'       => 'Perjanjian Kerjasama Vendor',
                'deskripsi'   => 'Dokumen perjanjian kerjasama dengan vendor penyedia barang.',
                'uploader'    => 'kepala_divisi',
                'signers'     => ['manager', 'super_admin'],
            ],
            [
                'judul'       => 'Rekapitulasi Stok Akhir Tahun',
                'deskripsi'   => 'Rekapitulasi stok dan inventaris akhir tahun operasional.',
                'uploader'    => 'kepala_report_analyst',
                'signers'     => ['manager', 'kepala_divisi'],
            ],
            [
                'judul'       => 'Formulir Permintaan Pengadaan Aset',
                'deskripsi'   => 'Formulir permintaan pengadaan aset untuk keperluan divisi.',
                'uploader'    => 'cabang',
                'signers'     => ['kepala_cabang', 'manager'],
            ],
        ];

        // Cache users by role (via role_user pivot)
        $usersByRole = [];
        foreach (array_keys($roleGroups) as $role) {
            $usersByRole[$role] = User::whereHas('roles', fn($q) => $q->where('name', $role))->get();
        }

        foreach ($samples as $sample) {
            $uploaderRole = $sample['uploader'];
            $uploader = $usersByRole[$uploaderRole]->first();
            if (!$uploader) {
                $this->command->warn("No user found for role '{$uploaderRole}', skipping: {$sample['judul']}");
                continue;
            }

            // Create a placeholder text file as the document
            $fileName    = 'sample_' . Str::slug($sample['judul']) . '_' . time() . '.txt';
            $filePath    = 'ttd-documents/' . $fileName;
            $fileContent = "DOKUMEN SAMPLE – TTD DIGITAL\n\n"
                . "Judul     : {$sample['judul']}\n"
                . "Deskripsi : {$sample['deskripsi']}\n"
                . "Generated : " . now()->toDateTimeString() . "\n\n"
                . str_repeat("Ini adalah isi dokumen contoh untuk fitur TTD Digital OCMS. ", 10);

            Storage::disk('public')->put($filePath, $fileContent);

            /** @var SignatureDocument $doc */
            $doc = SignatureDocument::create([
                'judul'               => $sample['judul'],
                'deskripsi'           => $sample['deskripsi'],
                'file_path'           => $filePath,
                'file_original_name'  => $fileName,
                'file_mime'           => 'text/plain',
                'file_size'           => strlen($fileContent),
                'uploaded_by'         => $uploader->id,
                'status'              => 'menunggu_ttd',
            ]);

            // Create signature requests
            foreach ($sample['signers'] as $urutan => $signerRole) {
                $signer = $usersByRole[$signerRole]->first();
                if (!$signer) {
                    $this->command->warn("No user for signer role '{$signerRole}', skipping signer.");
                    continue;
                }

                $roleName    = $signerRole;
                $roleDisplay = $roleGroups[$signerRole] ?? $signerRole;

                // 50% chance: mark as already signed (for demo variety)
                $alreadySigned = ($urutan === 0) && (rand(0, 1) === 1);

                SignatureRequest::create([
                    'signature_document_id' => $doc->id,
                    'user_id'               => $signer->id,
                    'role_name'             => $roleName,
                    'role_display'          => $roleDisplay,
                    'urutan'                => $urutan + 1,
                    'status'                => $alreadySigned ? 'sudah_ttd' : 'menunggu',
                    'token'                 => $alreadySigned ? hash('sha256', $doc->id . $signer->id . now()->timestamp . Str::random(16)) : null,
                    'signed_at'             => $alreadySigned ? now()->subHours(rand(1, 72)) : null,
                    'ip_address'            => $alreadySigned ? '127.0.0.1' : null,
                    'catatan'               => null,
                ]);
            }

            $this->command->info("Created TTD document: {$sample['judul']} (uploader: {$uploader->name})");
        }

        $this->command->info('SignatureDocumentSeeder selesai. ' . count($samples) . ' dokumen sample dibuat.');
    }
}

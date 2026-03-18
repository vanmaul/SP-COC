<?php

namespace App\Console\Commands;

use App\Models\DigitalSignature;
use App\Models\SuratPembelian;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class BackfillSuratPembelianSignatures extends Command
{
    protected $signature = 'spb:backfill-signatures
                            {--dry-run : Hanya tampilkan jumlah data yang akan diperbaiki tanpa menyimpan}
                            {--id=* : Proses hanya ID SPB tertentu (boleh lebih dari satu)}';

    protected $description = 'Backfill digital signatures (pembuat & manager) untuk dokumen Surat Pembelian lama.';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $ids = collect((array) $this->option('id'))
            ->filter(fn ($v) => is_numeric($v))
            ->map(fn ($v) => (int) $v)
            ->values();

        $query = SuratPembelian::withTrashed()->with(['createdBy.roles', 'approvedBy.roles']);

        if ($ids->isNotEmpty()) {
            $query->whereIn('id', $ids->all());
        }

        $total = (clone $query)->count();
        if ($total === 0) {
            $this->warn('Tidak ada data SPB yang ditemukan.');
            return self::SUCCESS;
        }

        $this->info('Memproses ' . $total . ' dokumen SPB...');

        $createdCreator = 0;
        $createdManager = 0;

        $query->orderBy('id')->chunkById(200, function ($spbs) use ($dryRun, &$createdCreator, &$createdManager) {
            foreach ($spbs as $spb) {
                // Signature pembuat: wajib ada setelah dokumen diajukan/selesai/ditolak/disetujui.
                $needCreatorSignature = in_array($spb->status, ['diajukan', 'disetujui', 'ditolak', 'selesai'], true);

                if ($needCreatorSignature && $spb->created_by && $spb->createdBy) {
                    $hasCreatorSig = DigitalSignature::forDocument($spb)
                        ->where('user_id', $spb->created_by)
                        ->where('action', 'signed')
                        ->exists();

                    if (!$hasCreatorSig) {
                        $createdCreator++;

                        if (!$dryRun) {
                            $role = $spb->createdBy->roles->first();
                            $roleName = $role?->name ?? 'pembuat';
                            $roleDisplay = $role?->display_name ?? 'Pembuat';

                            DigitalSignature::create([
                                'signable_type' => get_class($spb),
                                'signable_id' => $spb->id,
                                'user_id' => $spb->created_by,
                                'role_name' => $roleName,
                                'role_display' => $roleDisplay,
                                'action' => 'signed',
                                'token' => $this->generateUniqueToken($spb, (int) $spb->created_by, $roleName, 'signed'),
                                'signed_at' => $spb->created_at ?? now(),
                                'ip_address' => null,
                            ]);
                        }
                    }
                }

                // Signature manager: wajib ada jika SPB sudah disetujui/selesai.
                $needManagerSignature = in_array($spb->status, ['disetujui', 'selesai'], true) && $spb->approved_by && $spb->approvedBy;

                if ($needManagerSignature) {
                    $hasManagerSig = DigitalSignature::forDocument($spb)
                        ->where('role_name', 'manager')
                        ->where('action', 'approved')
                        ->exists();

                    if (!$hasManagerSig) {
                        $createdManager++;

                        if (!$dryRun) {
                            DigitalSignature::create([
                                'signable_type' => get_class($spb),
                                'signable_id' => $spb->id,
                                'user_id' => $spb->approved_by,
                                'role_name' => 'manager',
                                'role_display' => 'Manager Operational',
                                'action' => 'approved',
                                'token' => $this->generateUniqueToken($spb, (int) $spb->approved_by, 'manager', 'approved'),
                                'signed_at' => $spb->approved_at ?? $spb->updated_at ?? now(),
                                'ip_address' => null,
                            ]);
                        }
                    }
                }
            }
        });

        $this->line('Signature pembuat ditambahkan: ' . $createdCreator);
        $this->line('Signature manager ditambahkan: ' . $createdManager);

        if ($dryRun) {
            $this->warn('Mode dry-run aktif. Tidak ada data yang disimpan.');
        } else {
            $this->info('Backfill selesai.');
        }

        return self::SUCCESS;
    }

    private function generateUniqueToken(SuratPembelian $spb, int $userId, string $roleName, string $action): string
    {
        do {
            $token = hash(
                'sha256',
                get_class($spb) . '|' . $spb->id . '|' . $userId . '|' . $roleName . '|' . $action . '|' . now()->timestamp . '|' . Str::random(10) . '|' . config('app.key')
            );
        } while (DigitalSignature::where('token', $token)->exists());

        return $token;
    }
}

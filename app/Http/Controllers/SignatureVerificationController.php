<?php

namespace App\Http\Controllers;

use App\Services\DigitalSignatureService;

class SignatureVerificationController extends Controller
{
    public function __construct(
        protected DigitalSignatureService $signatureService
    ) {}

    /**
     * Public endpoint — verify a digital signature token.
     * Accessible without authentication (via QR code scan).
     */
    public function verify(string $token)
    {
        $signature = $this->signatureService->verify($token);

        if (!$signature) {
            return view('signatures.verify', [
                'valid'     => false,
                'signature' => null,
            ]);
        }

        // Determine document label and number
        $docClass = class_basename($signature->signable_type);
        $docLabels = [
            'SuratPermintaan' => ['label' => 'Surat Permintaan', 'number' => $signature->signable->nomor_sp  ?? '-'],
            'SuratJalan'      => ['label' => 'Surat Jalan',      'number' => $signature->signable->nomor_sj  ?? '-'],
            'SuratPembelian'  => ['label' => 'Surat Pembelian',  'number' => $signature->signable->nomor_spb ?? '-'],
        ];

        $docInfo = $docLabels[$docClass] ?? ['label' => $docClass, 'number' => $signature->signable_id];

        return view('signatures.verify', [
            'valid'     => true,
            'signature' => $signature,
            'docLabel'  => $docInfo['label'],
            'docNumber' => $docInfo['number'],
        ]);
    }
}

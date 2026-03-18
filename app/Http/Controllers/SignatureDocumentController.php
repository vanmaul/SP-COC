<?php

namespace App\Http\Controllers;

use App\Models\SignatureDocument;
use App\Models\SignatureRequest;
use App\Models\User;
use App\Services\PdfSigningService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SignatureDocumentController extends Controller
{
    // Role display map
    public static function roleMap(): array
    {
        return [
            'super_admin'           => 'Super Admin',
            'manager'               => 'Manager Operational',
            'staff_oc'              => 'Staff OC',
            'kepala_cabang'         => 'Kepala Cabang',
            'kepala_report_analyst' => 'SPV Report Analyst',
            'cabang'                => 'Staff Cabang',
        ];
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $query = SignatureDocument::with(['uploader', 'requests.user']);

        // Non-admin only see their own uploads OR docs assigned to them
        if (!$user->isSuperAdmin() && !$user->isManager()) {
            $myDocIds = SignatureRequest::where('user_id', $user->id)
                ->pluck('signature_document_id');
            $query->where(function ($q) use ($user, $myDocIds) {
                $q->where('uploaded_by', $user->id)
                  ->orWhereIn('id', $myDocIds);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        $documents = $query->latest()->paginate(15);
        // Pending for current user
        $myPending = SignatureRequest::where('user_id', $user->id)
            ->where('status', 'menunggu')
            ->with('document')
            ->latest()
            ->get();

        return view('ttd.index', compact('documents', 'myPending'));
    }

    public function create()
    {
        $users = User::with('roles')->orderBy('name')->get();
        $roleMap = self::roleMap();
        return view('ttd.create', compact('users', 'roleMap'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'              => 'required|string|max:255',
            'deskripsi'          => 'nullable|string|max:2000',
            'file'               => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            'signers'            => 'required|array|min:1',
            'signers.*.user_id'  => 'required|exists:users,id',
            'signers.*.urutan'   => 'required|integer|min:1',
        ]);

        // Store file
        $file = $request->file('file');
        $path = $file->store('ttd-documents', 'public');

        $doc = SignatureDocument::create([
            'judul'               => $request->judul,
            'deskripsi'           => $request->deskripsi,
            'file_path'           => $path,
            'file_original_name'  => $file->getClientOriginalName(),
            'file_mime'           => $file->getMimeType(),
            'file_size'           => $file->getSize(),
            'uploaded_by'         => Auth::id(),
            'status'              => 'menunggu_ttd',
        ]);

        $roleMap = self::roleMap();

        // Create signature requests
        foreach ($request->signers as $signer) {
            $user = User::with('roles')->find($signer['user_id']);
            $roleName = optional($user->roles->first())->name ?? 'user';
            $roleDisplay = $roleMap[$roleName] ?? ucfirst(str_replace('_', ' ', $roleName));

            SignatureRequest::create([
                'signature_document_id' => $doc->id,
                'user_id'               => $signer['user_id'],
                'role_name'             => $roleName,
                'role_display'          => $roleDisplay,
                'urutan'                => $signer['urutan'],
                'status'                => 'menunggu',
            ]);
        }

        return redirect()->route('ttd.show', $doc)
            ->with('success', 'Dokumen berhasil diunggah dan permintaan TTD telah dikirim.');
    }

    public function show(SignatureDocument $ttd)
    {
        $ttd->load(['uploader', 'requests.user']);
        $user = Auth::user();

        $myRequest = $ttd->requests->firstWhere('user_id', $user->id);
        $canSign   = $myRequest && $myRequest->status === 'menunggu';

        return view('ttd.show', compact('ttd', 'myRequest', 'canSign'));
    }

    public function sign(Request $request, SignatureDocument $ttd)
    {
        $request->validate([
            'catatan' => 'nullable|string|max:500',
            'aksi'    => 'required|in:ttd,tolak',
        ]);

        $user = Auth::user();
        $sigReq = SignatureRequest::where('signature_document_id', $ttd->id)
            ->where('user_id', $user->id)
            ->where('status', 'menunggu')
            ->firstOrFail();

        if ($request->aksi === 'ttd') {
            $token = hash('sha256', $ttd->id . '|' . $user->id . '|' . now()->timestamp . '|' . config('app.key'));
            $sigReq->update([
                'status'     => 'sudah_ttd',
                'token'      => $token,
                'signed_at'  => now(),
                'ip_address' => $request->ip(),
                'catatan'    => $request->catatan,
            ]);
            $msg = 'Dokumen berhasil ditandatangani secara digital.';
        } else {
            $sigReq->update([
                'status'  => 'ditolak',
                'catatan' => $request->catatan,
            ]);
            $msg = 'Dokumen telah ditolak.';
        }

        // Update document status
        $ttd->load('requests');
        $allSigned  = $ttd->requests->every(fn($r) => $r->status === 'sudah_ttd');
        $anyRejected = $ttd->requests->contains(fn($r) => $r->status === 'ditolak');

        if ($anyRejected) {
            $ttd->update(['status' => 'ditolak']);
        } elseif ($allSigned) {
            $ttd->update(['status' => 'selesai']);
        }

        return redirect()->route('ttd.show', $ttd)->with('success', $msg);
    }

    public function verify(string $token)
    {
        $sigReq = SignatureRequest::with(['user', 'document.uploader', 'document.requests.user'])
            ->where('token', $token)
            ->first();

        return view('ttd.verify', compact('sigReq', 'token'));
    }

    public function download(SignatureDocument $ttd)
    {
        abort_unless(
            Auth::id() === $ttd->uploaded_by
            || SignatureRequest::where('signature_document_id', $ttd->id)->where('user_id', Auth::id())->exists()
            || Auth::user()->isSuperAdmin()
            || Auth::user()->isManager(),
            403
        );

        return Storage::disk('public')->download($ttd->file_path, $ttd->file_original_name);
    }

    public function viewFile(SignatureDocument $ttd)
    {
        abort_unless(
            Auth::id() === $ttd->uploaded_by
            || SignatureRequest::where('signature_document_id', $ttd->id)->where('user_id', Auth::id())->exists()
            || Auth::user()->isSuperAdmin()
            || Auth::user()->isManager(),
            403
        );

        $path = Storage::disk('public')->path($ttd->file_path);
        abort_unless(file_exists($path), 404);

        return response()->file($path, [
            'Content-Type'        => $ttd->file_mime ?? mime_content_type($path),
            'Content-Disposition' => 'inline; filename="' . $ttd->file_original_name . '"',
        ]);
    }

    public function downloadCertificate(SignatureDocument $ttd)
    {
        abort_unless(
            Auth::id() === $ttd->uploaded_by
            || SignatureRequest::where('signature_document_id', $ttd->id)->where('user_id', Auth::id())->exists()
            || Auth::user()->isSuperAdmin()
            || Auth::user()->isManager(),
            403
        );

        $ttd->load(['uploader', 'requests.user']);
        $service = new PdfSigningService();

        // Try stamped PDF (original + QR cert page); fall back to cert-only
        $isMime = strtolower($ttd->file_mime ?? '');
        if (in_array($isMime, ['application/pdf', 'application/x-pdf']) ||
            str_ends_with(strtolower($ttd->file_original_name ?? ''), '.pdf')) {
            $outPath = $service->generateStampedPdf($ttd);
        } else {
            $outPath = $service->generateCertificateOnlyPdf($ttd);
        }

        if (!$outPath || !file_exists($outPath)) {
            return back()->with('error', 'Gagal membuat sertifikat TTD. Silakan coba lagi.');
        }

        $downloadName = pathinfo($ttd->file_original_name, PATHINFO_FILENAME) . '_sertifikat_ttd.pdf';

        return response()->download($outPath, $downloadName, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $downloadName . '"',
        ])->deleteFileAfterSend(true);
    }

    public function destroy(SignatureDocument $ttd)
    {
        abort_unless(Auth::id() === $ttd->uploaded_by || Auth::user()->isSuperAdmin(), 403);
        Storage::disk('public')->delete($ttd->file_path);
        $ttd->delete();
        return redirect()->route('ttd.index')->with('success', 'Dokumen berhasil dihapus.');
    }
}

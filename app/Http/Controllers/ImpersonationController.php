<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ImpersonationController extends Controller
{
    /**
     * Super admin mulai me-remote akun user lain.
     */
    public function start(User $user)
    {
        // Hanya super admin asli (bukan yang sedang di-impersonate) yang boleh memulai
        $originalId = session('impersonating_original_id', Auth::id());

        $originalUser = User::find($originalId);

        if (!$originalUser || !$originalUser->isSuperAdmin()) {
            abort(403, 'Hanya Super Admin yang dapat menggunakan fitur remote.');
        }

        if ($user->id === $originalId) {
            return back()->with('error', 'Tidak dapat me-remote akun sendiri.');
        }

        // Simpan ID super admin asli ke session (jika belum ada)
        if (!session()->has('impersonating_original_id')) {
            session(['impersonating_original_id' => Auth::id()]);
        }

        // Login sebagai user target
        Auth::loginUsingId($user->id);

        return redirect()->route('dashboard')
            ->with('success', 'Mode remote aktif — Anda sekarang beroperasi sebagai ' . $user->name . '.');
    }

    /**
     * Hentikan mode remote dan kembali ke akun super admin.
     */
    public function stop()
    {
        $originalId = session('impersonating_original_id');

        if (!$originalId) {
            return redirect()->route('dashboard');
        }

        // Kembali ke akun super admin asli
        Auth::loginUsingId($originalId);
        session()->forget('impersonating_original_id');

        return redirect()->route('users.index')
            ->with('success', 'Mode remote dihentikan. Anda kembali ke akun Super Admin.');
    }
}

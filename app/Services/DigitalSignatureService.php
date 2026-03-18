<?php

namespace App\Services;

use App\Models\DigitalSignature;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class DigitalSignatureService
{
    /**
     * Create a digital signature record for the given document.
     *
     * @param  Model   $model        The document being signed (SP, SJ, SPB).
     * @param  User    $user         The user performing the action.
     * @param  string  $roleDisplay  Human-readable role label, e.g. "Kepala Divisi".
     * @param  string  $roleName     Machine role key, e.g. "kepala_divisi".
     * @param  string  $action       "approved" or "signed".
     */
    public function sign(
        Model $model,
        User $user,
        string $roleDisplay,
        string $roleName,
        string $action = 'approved'
    ): DigitalSignature {
        $token = hash(
            'sha256',
            get_class($model) . '|' . $model->id . '|' . $user->id . '|' . $roleName . '|' . now()->timestamp . '|' . config('app.key')
        );

        return DigitalSignature::create([
            'signable_type' => get_class($model),
            'signable_id'   => $model->id,
            'user_id'       => $user->id,
            'role_name'     => $roleName,
            'role_display'  => $roleDisplay,
            'action'        => $action,
            'token'         => $token,
            'signed_at'     => now(),
            'ip_address'    => request()->ip(),
        ]);
    }

    /**
     * Look up a signature by its token.
     */
    public function verify(string $token): ?DigitalSignature
    {
        return DigitalSignature::with('user', 'signable')
            ->where('token', $token)
            ->first();
    }

    /**
     * Retrieve all signatures for a given document, ordered chronologically.
     */
    public function getSignaturesFor(Model $model)
    {
        return DigitalSignature::with('user')
            ->forDocument($model)
            ->get();
    }
}

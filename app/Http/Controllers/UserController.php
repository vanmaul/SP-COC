<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Cabang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with(['roles', 'cabang'])->paginate(15);
        return view('users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load(['roles', 'cabang', 'activityLogs']);
        $recentActivities = $user->activityLogs()->latest()->take(10)->get();
        $totalSuratPermintaan = $user->suratPermintaans()->count();
        $pendingApproval = $user->suratPermintaans()
            ->whereIn('status', ['pending', 'approved_kadiv'])
            ->count();
        
        return view('users.show', compact('user', 'recentActivities', 'totalSuratPermintaan', 'pendingApproval'));
    }

    public function create()
    {
        $roles = Role::all();
        $cabangs = Cabang::where('is_active', true)->get();
        
        return view('users.create', compact('roles', 'cabangs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'name' => 'required',
            'phone' => 'nullable',
            'cabang_id' => 'nullable|exists:cabangs,id',
            'role' => 'required|exists:roles,name',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $role = $validated['role'];
        unset($validated['role']);

        $user = User::create($validated);
        $user->roles()->attach(Role::where('name', $role)->first());

        return redirect()->route('users.index')
            ->with('success', 'User berhasil ditambahkan');
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        $cabangs = Cabang::where('is_active', true)->get();
        
        return view('users.edit', compact('user', 'roles', 'cabangs'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'username' => 'required|unique:users,username,' . $user->id,
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6',
            'name' => 'required',
            'phone' => 'nullable',
            'cabang_id' => 'nullable|exists:cabangs,id',
            'role' => 'nullable|exists:roles,name',
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = Hash::make($validated['password']);
        }

        $role = $validated['role'] ?? null;
        unset($validated['role']);

        $user->update($validated);

        if ($role) {
            $roleModel = Role::where('name', $role)->first();
            if ($roleModel) {
                $user->roles()->sync([$roleModel->id]);
            }
        }

        return redirect()->route('users.index')
            ->with('success', 'User berhasil diperbarui');
    }

    public function destroy(User $user)
    {
        $user->delete();
        
        return redirect()->route('users.index')
            ->with('success', 'User berhasil dihapus');
    }
}

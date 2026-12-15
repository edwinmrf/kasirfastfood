<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AkunKasirController extends Controller
{
    public function index(): View
    {
        $cashiers = User::where('role', 'kasir')
            ->orderByDesc('created_at')
            ->get();

        $pendingCount = $cashiers
            ->where('status', 'pending')
            ->count();

        return view('admin.akun-kasir', compact(
            'cashiers',
            'pendingCount'
        ));
    }

    public function approve(User $user): RedirectResponse
    {
        abort_unless(
            $user->role === 'kasir' && $user->status === 'pending',
            404
        );

        $user->update([
            'status' => 'active',
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.akun')
            ->with('success', 'Akun kasir berhasil disetujui.');
    }

    public function toggle(User $user): RedirectResponse
    {
        abort_unless($user->role === 'kasir', 404);

        $newStatus = $user->status === 'active'
            ? 'inactive'
            : 'active';

        $user->update([
            'status' => $newStatus,
            'is_active' => $newStatus === 'active',
        ]);

        return redirect()
            ->route('admin.akun')
            ->with('success', 'Status akun kasir berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        abort_unless($user->role === 'kasir', 404);

        $user->delete();

        return redirect()
            ->route('admin.akun')
            ->with('success', 'Akun kasir berhasil dihapus.');
    }
}

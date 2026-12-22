<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AkunKasirController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $cashiers = User::where('role', 'kasir')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%')
                        ->orWhere('status', 'like', '%' . $search . '%');
                });
            })
            ->withCount('orders')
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

    public function form(Request $request): View
    {
        $cashier = $request->filled('id')
            ? User::where('role', 'kasir')->findOrFail($request->integer('id'))
            : null;

        return view('admin.akun-form', [
            'cashier' => $cashier,
            'formAction' => $cashier
                ? route('admin.akun.update', $cashier)
                : route('admin.akun.store'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'status' => ['required', Rule::in(['active', 'pending', 'inactive'])],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'kasir',
            'status' => $validated['status'],
            'is_active' => $validated['status'] === 'active',
        ]);

        return redirect()
            ->route('admin.akun')
            ->with('success', 'Akun kasir berhasil ditambahkan.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->role === 'kasir', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'status' => ['required', Rule::in(['active', 'pending', 'inactive'])],
        ]);

        if (blank($validated['password'] ?? null)) {
            unset($validated['password']);
        }

        $validated['is_active'] = $validated['status'] === 'active';
        $user->update($validated);

        return redirect()
            ->route('admin.akun')
            ->with('success', 'Akun kasir berhasil diperbarui.');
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
        abort_unless(
            $user->role === 'kasir' && in_array($user->status, ['active', 'inactive'], true),
            404
        );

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

        if ($user->orders()->exists()) {
            return redirect()
                ->route('admin.akun')
                ->with(
                    'error',
                    'Akun kasir yang memiliki riwayat transaksi tidak dapat dihapus.'
                );
        }

        $user->delete();

        return redirect()
            ->route('admin.akun')
            ->with('success', 'Akun kasir berhasil dihapus.');
    }
}

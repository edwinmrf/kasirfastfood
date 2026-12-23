<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function adminIndex(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'date' => ['nullable', 'date'],
            'payment_method' => ['nullable', 'in:cash,non_cash'],
        ]);

        $search = trim($validated['search'] ?? '');
        $date = $validated['date'] ?? '';
        $paymentMethod = $validated['payment_method'] ?? '';

        $query = Order::with('cashier:id,name')->latest();

        if ($search !== '') {
            $query->where('order_code', 'like', '%' . $search . '%');
        }

        if ($date !== '') {
            $query->whereDate('created_at', $date);
        }

        if ($paymentMethod !== '') {
            $query->where('payment_method', $paymentMethod);
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('admin.riwayat', compact(
            'orders',
            'search',
            'date',
            'paymentMethod'
        ));
    }

    public function cashierIndex(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'date' => ['nullable', 'date'],
            'payment_method' => ['nullable', 'in:cash,non_cash'],
        ]);

        $search = trim($validated['search'] ?? '');
        $date = $validated['date'] ?? '';
        $paymentMethod = $validated['payment_method'] ?? '';

        $query = Order::with('cashier:id,name')
            ->whereBelongsTo($request->user(), 'cashier')
            ->latest();

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('order_code', 'like', '%' . $search . '%')
                    ->orWhere('customer_name', 'like', '%' . $search . '%');
            });
        }

        if ($date !== '') {
            $query->whereDate('created_at', $date);
        }

        if ($paymentMethod !== '') {
            $query->where('payment_method', $paymentMethod);
        }

        $totalAmount = (clone $query)->sum('total_price');
        $orders = $query->paginate(10)->withQueryString();

        return view('kasir.riwayat', compact(
            'orders',
            'totalAmount',
            'search',
            'date',
            'paymentMethod'
        ));
    }

    public function show(Order $order): View
    {
        $user = request()->user();

        $this->authorizeTransactionAccess(
            $user->id,
            $user->role,
            $user->is_active,
            $user->status,
            $order
        );

        $order->load(['cashier:id,name', 'details']);

        return view('shared.detail-transaksi', [
            'order' => $order,
            'viewRole' => $user->role === 'admin' ? 'admin' : 'kasir',
            'checkoutCompleted' => session('checkoutCompleted', false),
        ]);
    }

    public function receipt(Order $order): View
    {
        $user = request()->user();

        $this->authorizeTransactionAccess(
            $user->id,
            $user->role,
            $user->is_active,
            $user->status,
            $order
        );

        $order->load(['cashier:id,name', 'details']);

        return view('shared.struk', [
            'order' => $order,
            'viewRole' => $user->role === 'admin' ? 'admin' : 'kasir',
        ]);
    }

    private function authorizeTransactionAccess(
        int $userId,
        string $role,
        bool $isActive,
        ?string $status,
        Order $order
    ): void {
        abort_unless(
            $isActive && in_array($role, ['admin', 'kasir'], true) &&
                ($role === 'admin' || $status === 'active'),
            403
        );

        abort_if($role === 'kasir' && $order->user_id !== $userId, 404);
    }
}

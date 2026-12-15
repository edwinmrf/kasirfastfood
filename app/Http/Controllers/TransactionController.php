<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function adminIndex(Request $request): View
    {
        $filters = array_merge([
            'date' => '',
            'payment_method' => '',
        ], $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
            'payment_method' => ['nullable', Rule::in(['cash', 'non_cash'])],
        ]));

        $query = Order::with('cashier:id,name')->latest();

        if (! empty($filters['date'])) {
            $query->whereDate('created_at', $filters['date']);
        }

        if (! empty($filters['payment_method'])) {
            $query->where('payment_method', $filters['payment_method']);
        }

        $transactionCount = (clone $query)->count();
        $transactionTotal = (clone $query)->sum('total_price');
        $orders = $query->paginate(20)->withQueryString();

        return view('admin.riwayat', compact(
            'orders',
            'filters',
            'transactionCount',
            'transactionTotal'
        ));
    }

    public function cashierIndex(Request $request): View
    {
        // shortcut: loads all own rows for the existing client-side search; move search and paging server-side when history volume requires it.
        $orders = Order::with(['cashier:id,name', 'details'])
            ->whereBelongsTo($request->user(), 'cashier')
            ->latest()
            ->get();

        return view('kasir.riwayat', [
            'craveServerState' => [
                'transactions' => $orders->map(fn (Order $order): array => [
                    'code' => $order->order_code,
                    'date' => $order->created_at->format('Y-m-d'),
                    'timeLabel' => $order->created_at->format('d/m/Y H:i'),
                    'cashier' => $order->cashier->name,
                    'orderType' => $order->order_type === 'dine_in' ? 'Dine In' : 'Take Away',
                    'customerName' => $order->customer_name ?? '',
                    'paymentMethod' => $order->payment_method === 'cash' ? 'Tunai' : 'Non-tunai',
                    'total' => $order->total_price,
                    'paid' => $order->paid_amount,
                    'change' => $order->change_amount,
                    'status' => 'Selesai',
                    'items' => $order->details->map(fn ($detail): array => [
                        'menuId' => $detail->menu_id,
                        'name' => $detail->menu_name,
                        'price' => $detail->unit_price,
                        'qty' => $detail->quantity,
                        'note' => $detail->note ?? '',
                    ])->all(),
                ])->all(),
            ],
        ]);
    }

    public function show(Order $order): View
    {
        $user = request()->user();
        $this->authorizeTransactionAccess($user->id, $user->role, $user->is_active, $user->status, $order);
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
        $this->authorizeTransactionAccess($user->id, $user->role, $user->is_active, $user->status, $order);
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

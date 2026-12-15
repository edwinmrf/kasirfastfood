<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()->orderBy('name')->get(['id', 'name']);
        $menus = Menu::query()
            ->orderBy('name')
            ->get(['id', 'category_id', 'name', 'description', 'price', 'image', 'is_available']);
        $cashier = request()->user();

        return view('kasir.pesanan-baru', [
            'checkoutToken' => (string) Str::uuid(),
            'craveServerState' => [
                'currentUser' => [
                    'id' => $cashier->id,
                    'name' => $cashier->name,
                    'role' => $cashier->role,
                    'roleLabel' => 'Kasir Aktif',
                    'email' => $cashier->email,
                ],
                'categories' => $categories->map(fn (Category $category): array => [
                    'id' => $category->id,
                    'name' => $category->name,
                ])->all(),
                'menus' => $menus->map(fn (Menu $menu): array => [
                    'id' => $menu->id,
                    'name' => $menu->name,
                    'categoryId' => $menu->category_id,
                    'price' => $menu->price,
                    'available' => $menu->is_available,
                    'image' => $menu->image
                        ? (str_starts_with($menu->image, '/assets/')
                            ? $menu->image
                            : Storage::disk('public')->url($menu->image))
                        : asset('assets/figma/cd8b1aab245e75a9.png'),
                    'description' => $menu->description,
                ])->all(),
            ],
        ]);
    }

    public function payment(Request $request): View|RedirectResponse
    {
        $checkout = $request->session()->get('checkout');

        if (! is_array($checkout)) {
            return redirect()
                ->route('kasir.pesanan')
                ->with('error', 'Keranjang kosong. Silakan pilih menu terlebih dahulu.');
        }

        return view('kasir.pembayaran', compact('checkout'));
    }

    public function preview(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'checkout_token' => ['required', 'uuid'],
            'order_type' => ['required', Rule::in(['dine_in', 'take_away'])],
            'customer_name' => ['nullable', 'string', 'max:100'],
            'items' => ['required', 'array', 'min:1', 'max:100'],
            'items.*.menu_id' => ['required', 'integer', 'distinct', 'exists:menus,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:99'],
            'items.*.expected_price' => ['required', 'integer', 'min:500', 'max:1000000000'],
            'items.*.note' => ['nullable', 'string', 'max:255'],
        ]);

        $cashier = $request->user();
        $existingOrder = Order::whereBelongsTo($cashier, 'cashier')
            ->where('checkout_token', $validated['checkout_token'])
            ->first();

        if ($existingOrder) {
            return redirect()->route('transaksi.detail', $existingOrder->order_code);
        }

        $menuIds = array_column($validated['items'], 'menu_id');
        $menus = Menu::whereKey($menuIds)->get()->keyBy('id');

        if ($menus->count() !== count($menuIds)) {
            return back()->withErrors([
                'items' => 'Salah satu menu tidak lagi tersedia. Silakan periksa keranjang.',
            ]);
        }

        $priceChanged = false;
        $totalPrice = 0;
        $items = [];

        foreach ($validated['items'] as $item) {
            $menu = $menus->get($item['menu_id']);

            if (! $menu->is_available) {
                return back()->withErrors([
                    'items' => "Menu {$menu->name} sedang tidak tersedia.",
                ]);
            }

            $quantity = (int) $item['quantity'];
            $unitPrice = (int) $menu->price;
            $priceChanged = $priceChanged || $unitPrice !== (int) $item['expected_price'];
            $subtotal = $unitPrice * $quantity;
            $totalPrice += $subtotal;

            $items[] = [
                'menu_id' => $menu->id,
                'menu_name' => $menu->name,
                'quantity' => $quantity,
                'expected_price' => (int) $item['expected_price'],
                'unit_price' => $unitPrice,
                'subtotal' => $subtotal,
                'note' => $item['note'] ?? null,
            ];
        }

        $request->session()->put('checkout', [
            'token' => $validated['checkout_token'],
            'order_type' => $validated['order_type'],
            'customer_name' => $validated['customer_name'] ?? null,
            'items' => $items,
            'total_price' => $totalPrice,
            'price_changed' => $priceChanged,
        ]);

        return redirect()->route('kasir.pembayaran');
    }

    public function store(Request $request): RedirectResponse
    {
        $token = $request->validate([
            'checkout_token' => ['required', 'uuid'],
        ])['checkout_token'];
        $cashier = $request->user();

        $existingOrder = Order::whereBelongsTo($cashier, 'cashier')
            ->where('checkout_token', $token)
            ->first();

        if ($existingOrder) {
            $request->session()->forget('checkout');

            return redirect()
                ->route('transaksi.detail', $existingOrder->order_code)
                ->with('checkoutCompleted', true);
        }

        $checkout = $request->session()->get('checkout');

        if (! is_array($checkout) || ! hash_equals($checkout['token'] ?? '', $token)) {
            return redirect()
                ->route('kasir.pesanan')
                ->withErrors(['checkout' => 'Sesi pembayaran tidak ditemukan. Periksa kembali riwayat sebelum mengulangi pembayaran.']);
        }

        $validated = $request->validate([
            'payment_method' => ['required', Rule::in(['cash', 'non_cash'])],
            'paid_amount' => [
                Rule::when(
                    $request->input('payment_method') === 'cash',
                    ['required', 'integer', 'min:0', 'max:10000000000000'],
                    ['nullable', 'integer']
                ),
            ],
            'accept_price_changes' => [
                Rule::when($checkout['price_changed'], ['required', 'accepted'], ['nullable']),
            ],
            'non_cash_confirmed' => [
                Rule::when(
                    $request->input('payment_method') === 'non_cash',
                    ['required', 'accepted'],
                    ['nullable']
                ),
            ],
        ]);

        try {
            $order = DB::transaction(function () use ($cashier, $checkout, $validated, $request, $token): Order {
                User::whereKey($cashier->id)->lockForUpdate()->firstOrFail();

                $existing = Order::whereBelongsTo($cashier, 'cashier')
                    ->where('checkout_token', $token)
                    ->first();

                if ($existing) {
                    return $existing;
                }

                $menuIds = collect($checkout['items'])
                    ->pluck('menu_id')
                    ->all();
                $menus = Menu::whereKey($menuIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                if ($menus->count() !== count($checkout['items'])) {
                    throw ValidationException::withMessages([
                        'checkout' => 'Salah satu menu tidak lagi tersedia. Periksa kembali keranjang sebelum melanjutkan.',
                    ]);
                }

                $priceChanged = false;
                $totalPrice = 0;

                foreach ($checkout['items'] as $item) {
                    $menu = $menus->get($item['menu_id']);

                    if (! $menu->is_available) {
                        throw ValidationException::withMessages([
                            'checkout' => "Menu {$menu->name} tidak tersedia lagi. Hapus menu tersebut dari keranjang.",
                        ]);
                    }

                    $priceChanged = $priceChanged || $menu->price !== $item['unit_price'];
                    $totalPrice += $menu->price * $item['quantity'];
                }

                if ($priceChanged) {
                    $checkout['items'] = array_map(
                        function (array $item) use ($menus): array {
                            $menu = $menus->get($item['menu_id']);
                            $item['expected_price'] = $item['unit_price'];
                            $item['menu_name'] = $menu->name;
                            $item['unit_price'] = $menu->price;
                            $item['subtotal'] = $menu->price * $item['quantity'];

                            return $item;
                        },
                        $checkout['items']
                    );
                    $checkout['price_changed'] = true;
                    $checkout['total_price'] = $totalPrice;
                    $request->session()->put('checkout', $checkout);

                    $message = $validated['payment_method'] === 'non_cash'
                        ? 'Harga berubah setelah pembayaran non-tunai diterima. Jangan menagih ulang; periksa riwayat dan hubungi admin untuk rekonsiliasi.'
                        : 'Harga menu berubah. Tinjau harga terbaru dan konfirmasi kembali sebelum menyimpan transaksi.';

                    throw ValidationException::withMessages(['checkout' => $message]);
                }

                $paidAmount = $validated['payment_method'] === 'cash'
                    ? (int) $validated['paid_amount']
                    : $totalPrice;

                if ($paidAmount < $totalPrice) {
                    throw ValidationException::withMessages([
                        'paid_amount' => 'Nominal uang diterima kurang dari total tagihan.',
                    ]);
                }

                $order = Order::create([
                    'user_id' => $cashier->id,
                    'order_code' => 'TMP-'.Str::random(24),
                    'checkout_token' => $token,
                    'order_type' => $checkout['order_type'],
                    'customer_name' => $checkout['customer_name'],
                    'payment_method' => $validated['payment_method'],
                    'total_price' => $totalPrice,
                    'paid_amount' => $paidAmount,
                    'change_amount' => $paidAmount - $totalPrice,
                ]);

                $order->update([
                    'order_code' => 'CH-'.str_pad((string) $order->id, 6, '0', STR_PAD_LEFT),
                ]);

                foreach ($checkout['items'] as $item) {
                    OrderDetail::create([
                        'order_id' => $order->id,
                        'menu_id' => $item['menu_id'],
                        'menu_name' => $item['menu_name'],
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'subtotal' => $item['subtotal'],
                        'note' => $item['note'],
                    ]);
                }

                return $order;
            }, attempts: 3);
        } catch (QueryException $exception) {
            $existingOrder = Order::whereBelongsTo($cashier, 'cashier')
                ->where('checkout_token', $token)
                ->first();

            if ($existingOrder) {
                $request->session()->forget('checkout');

                return redirect()
                    ->route('transaksi.detail', $existingOrder->order_code)
                    ->with('checkoutCompleted', true);
            }

            Log::error('Checkout persistence failed.', [
                'cashier_id' => $cashier->id,
                'exception' => $exception::class,
            ]);

            $message = $validated['payment_method'] === 'non_cash'
                ? 'Pembayaran non-tunai mungkin telah diterima tetapi transaksi gagal disimpan. Jangan menagih ulang; periksa riwayat dan hubungi admin.'
                : 'Transaksi gagal disimpan. Periksa kembali sebelum mencoba lagi.';

            return back()->withInput()->withErrors(['checkout' => $message]);
        }

        $request->session()->forget('checkout');

        return redirect()
            ->route('transaksi.detail', $order->order_code)
            ->with('checkoutCompleted', true);
    }
}

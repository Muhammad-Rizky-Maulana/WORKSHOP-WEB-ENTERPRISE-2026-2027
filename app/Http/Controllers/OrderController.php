<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Meja;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function create(Product $product)
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'pelanggan',
            403,
            'Halaman pemesanan hanya untuk pelanggan.'
        );

        if ($product->status !== 'aktif' || $product->stock < 1) {
            return redirect()->route('menu')
                ->with('error', 'Produk tidak tersedia.');
        }

        $mejas = Meja::where('status', 'Tersedia')
            ->orderBy('nomor_meja')
            ->get();

        $displayPrice = $product->price
            ?? $product->price_hot
            ?? $product->price_cold
            ?? 0;

        return view('orders.create', compact(
            'product',
            'mejas',
            'displayPrice'
        ));
    }

    public function store(Request $request, Product $product)
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'pelanggan',
            403
        );

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
            'meja_id' => ['required', 'exists:mejas,id'],
            'payment_method' => ['required', 'in:Cash,QRIS,Transfer'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $this->createOrder(
            $request,
            [$product->id => (int) $validated['quantity']]
        );

        return redirect()
            ->route('orders.mine')
            ->with('success', 'Pesanan berhasil dibuat. Menunggu konfirmasi kasir.');
    }

    public function storeMultiple(Request $request)
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'pelanggan',
            403
        );

        $request->validate([
            'items' => ['required', 'array'],
            'items.*' => ['nullable', 'integer', 'min:0'],
            'meja_id' => ['required', 'exists:mejas,id'],
            'payment_method' => ['required', 'in:Cash,QRIS,Transfer'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $items = collect($request->input('items', []))
            ->mapWithKeys(fn ($quantity, $id) => [$id => (int) $quantity])
            ->filter(fn ($quantity) => $quantity > 0)
            ->all();

        if (empty($items)) {
            return back()->withInput()
                ->with('error', 'Pilih minimal satu menu.');
        }

        $this->createOrder($request, $items);

        return redirect()
            ->route('orders.mine')
            ->with('success', 'Semua menu berhasil dipesan dalam satu pesanan. Menunggu konfirmasi kasir.');
    }

    private function createOrder(Request $request, array $items): Order
    {
        return DB::transaction(function () use ($request, $items) {
            $user = auth()->user();

            $products = Product::whereIn('id', array_keys($items))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== count($items)) {
                throw ValidationException::withMessages([
                    'items' => 'Ada menu yang tidak ditemukan.',
                ]);
            }

            $total = 0;
            $details = [];

            foreach ($items as $productId => $quantity) {
                $product = $products->get($productId);

                if ($product->status !== 'aktif') {
                    throw ValidationException::withMessages([
                        'items' => 'Menu ' . $product->name . ' tidak tersedia.',
                    ]);
                }

                if ($quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'items' => 'Stok ' . $product->name . ' tidak mencukupi.',
                    ]);
                }

                $price = (float) (
                    $product->price
                    ?? $product->price_hot
                    ?? $product->price_cold
                    ?? 0
                );

                $subtotal = $price * $quantity;
                $total += $subtotal;

                $details[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $subtotal,
                ];
            }

            $meja = Meja::whereKey($request->meja_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($meja->status !== 'Tersedia') {
                throw ValidationException::withMessages([
                    'meja_id' => 'Meja sudah digunakan. Silakan pilih meja lain.',
                ]);
            }

            $customer = Customer::firstOrCreate(
                ['email' => $user->email],
                [
                    'name' => $user->name,
                    'phone' => $request->phone,
                    'address' => $request->address,
                ]
            );

            $order = Order::create([
                'user_id' => $user->id,
                'customer_id' => $customer->id,
                'meja_id' => $meja->id,
                'order_date' => now(),
                'total_amount' => $total,
                'payment_method' => $request->payment_method,
                'payment_status' => 'Pending',
                'status' => 'Diproses',
            ]);

            foreach ($details as $detail) {
                $detail['order_id'] = $order->id;

                OrderDetail::create($detail);

                $products->get($detail['product_id'])
                    ->decrement('stock', $detail['quantity']);
            }

            $meja->update(['status' => 'Terisi']);

            return $order;
        });
    }

    public function index()
{
    abort_unless(
        auth()->check() && in_array(auth()->user()->role, ['admin', 'kasir'], true),
        403
    );

    $orders = \App\Models\Order::with([
        'customer',
        'user',
        'meja',
        'details.product'
    ])
        ->latest('order_date')
        ->paginate(15);

    return view('admin.orders.index', compact('orders'));
}
    public function myOrders()
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'pelanggan',
            403
        );

        $orders = Order::with([
            'customer',
            'meja',
            'details.product',
        ])
            ->where('user_id', auth()->id())
            ->latest('order_date')
            ->get();

        return view('orders.index', compact('orders'));
    }

    public function confirmPayment(Order $order)
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'kasir',
            403,
            'Hanya kasir yang boleh mengonfirmasi pembayaran.'
        );

        if ($order->status === 'Dibatalkan') {
            return back()->with('error', 'Pesanan sudah dibatalkan.');
        }

        if ($order->payment_status === 'Paid') {
            return back()->with('error', 'Pembayaran sudah dikonfirmasi.');
        }

        $order->update(['payment_status' => 'Paid']);

        return back()->with(
            'success',
            'Pembayaran seluruh pesanan berhasil dikonfirmasi.'
        );
    }

    public function finish(Order $order)
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'kasir',
            403,
            'Hanya kasir yang boleh menyelesaikan pesanan.'
        );

        if ($order->status === 'Dibatalkan') {
            return back()->with('error', 'Pesanan yang dibatalkan tidak dapat diselesaikan.');
        }

        if ($order->payment_status !== 'Paid') {
            return back()->with('error', 'Konfirmasi pembayaran terlebih dahulu.');
        }

        if ($order->status === 'Selesai') {
            return back()->with('error', 'Pesanan sudah selesai.');
        }

        DB::transaction(function () use ($order) {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $lockedOrder->status !== 'Diproses'
                || $lockedOrder->payment_status !== 'Paid'
            ) {
                throw ValidationException::withMessages([
                    'order' => 'Status pesanan sudah berubah. Muat ulang halaman.',
                ]);
            }

            $lockedOrder->update(['status' => 'Selesai']);

            if ($lockedOrder->meja) {
                $lockedOrder->meja->update(['status' => 'Tersedia']);
            }
        });

        return back()->with('success', 'Pesanan berhasil diselesaikan.');
    }

    public function cancel(Order $order)
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'kasir',
            403,
            'Hanya kasir yang boleh membatalkan pesanan.'
        );

        if (in_array($order->status, ['Selesai', 'Dibatalkan'], true)) {
            return back()->with('error', 'Pesanan tidak dapat dibatalkan lagi.');
        }

        DB::transaction(function () use ($order) {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (in_array($lockedOrder->status, ['Selesai', 'Dibatalkan'], true)) {
                throw ValidationException::withMessages([
                    'order' => 'Status pesanan sudah berubah.',
                ]);
            }

            $lockedOrder->update(['status' => 'Dibatalkan']);

            if ($lockedOrder->meja) {
                $lockedOrder->meja->update(['status' => 'Tersedia']);
            }
        });

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }

    public function receipt(Order $order)
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'kasir',
            403,
            'Hanya kasir yang dapat membuka struk.'
        );

        $order->load([
            'customer',
            'user',
            'meja',
            'details.product',
        ]);

        abort_unless(
            strtolower(trim((string) $order->payment_status)) === 'paid',
            403,
            'Pembayaran harus dikonfirmasi sebelum mencetak struk.'
        );

        return view('admin.orders.receipt', compact('order'));
    }
}

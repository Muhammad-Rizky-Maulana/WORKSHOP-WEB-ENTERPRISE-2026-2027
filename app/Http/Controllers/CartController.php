<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);

        $products = Product::whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        $items = [];
        $total = 0;

        foreach ($cart as $id => $quantity) {
            $product = $products->get($id);

            if (!$product || $product->status !== 'aktif') {
                continue;
            }

            $price = (float) (
                $product->price
                ?? $product->price_hot
                ?? $product->price_cold
                ?? 0
            );

            $subtotal = $price * (int) $quantity;

            $items[] = [
                'product' => $product,
                'quantity' => (int) $quantity,
                'price' => $price,
                'subtotal' => $subtotal,
            ];

            $total += $subtotal;
        }

        return view('cart.index', compact('items', 'total'));
    }

    public function add(Product $product)
    {
        if ($product->status !== 'aktif' || $product->stock < 1) {
            return back()->with('error', 'Produk tidak tersedia.');
        }

        $cart = session('cart', []);

        $quantity = (int) ($cart[$product->id] ?? 0);

        if ($quantity + 1 > $product->stock) {
            return back()->with('error', 'Stok produk tidak mencukupi.');
        }

        $cart[$product->id] = $quantity + 1;

        session(['cart' => $cart]);

        return back()->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $quantity = (int) $request->quantity;

        if ($quantity > $product->stock) {
            return back()->with('error', 'Stok produk tidak mencukupi.');
        }

        $cart = session('cart', []);
        $cart[$product->id] = $quantity;

        session(['cart' => $cart]);

        return redirect()->route('cart.index');
    }

    public function remove(Product $product)
    {
        $cart = session('cart', []);

        unset($cart[$product->id]);

        session(['cart' => $cart]);

        return redirect()->route('cart.index')
            ->with('success', 'Produk dihapus dari keranjang.');
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'payment_method' => ['required', 'in:Cash,QRIS,Transfer'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        try {
            $order = DB::transaction(function () use ($cart, $request) {
                $user = auth()->user();

                $customer = Customer::firstOrCreate(
                    ['email' => $user->email],
                    [
                        'name' => $user->name,
                        'phone' => $request->phone,
                        'address' => $request->address,
                    ]
                );

                $total = 0;
                $lines = [];

                foreach ($cart as $productId => $quantity) {
                    $product = Product::whereKey($productId)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if (
                        $product->status !== 'aktif' ||
                        $product->stock < (int) $quantity
                    ) {
                        throw new \RuntimeException(
                            'Stok ' . $product->name . ' tidak mencukupi.'
                        );
                    }

                    $price = (float) (
                        $product->price
                        ?? $product->price_hot
                        ?? $product->price_cold
                        ?? 0
                    );

                    $subtotal = $price * (int) $quantity;

                    $total += $subtotal;

                    $lines[] = [
                        $product,
                        (int) $quantity,
                        $price,
                        $subtotal,
                    ];
                }

                $order = Order::create([
                    'user_id' => $user->id,
                    'customer_id' => $customer->id,
                    'order_date' => now(),
                    'total_amount' => $total,
                    'payment_method' => $request->payment_method,
                    'payment_status' => 'Pending',
                    'status' => 'Diproses',
                ]);

                foreach ($lines as [$product, $quantity, $price, $subtotal]) {
                    OrderDetail::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'price' => $price,
                        'subtotal' => $subtotal,
                    ]);

                    $product->decrement('stock', $quantity);
                }

                return $order;
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        session()->forget('cart');

        return redirect()->route('orders.mine')
            ->with('success', 'Pesanan dibuat. Menunggu konfirmasi kasir.');
    }
}
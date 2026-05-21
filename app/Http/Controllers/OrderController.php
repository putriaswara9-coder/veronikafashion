<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect('/shop')->with('error', 'Keranjang kosong');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['harga'] * $item['quantity'];
        }

        return view('orders.checkout', compact('cart', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string|min:10',
            'phone' => 'required|string|min:10',
        ]);

        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect('/shop')->with('error', 'Keranjang kosong');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['harga'] * $item['quantity'];
        }

        // Create order
        $order = Order::create([
            'user_id' => auth()->id(),
            'total' => $total,
            'status' => 'pending',
            'shipping_status' => 'pending',
            'shipping_address' => $request->shipping_address
        ]);

        // Create order items
        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'quantity' => $item['quantity'],
                'price' => $item['harga']
            ]);

            // Update product stock
            $product = Product::find($item['id']);
            if ($product) {
                $product->stok -= $item['quantity'];
                $product->save();
            }
        }

        // Clear cart
        session()->forget('cart');

        return redirect('/orders/' . $order->id)->with('success', 'Pesanan berhasil dibuat!');
    }

    public function index()
    {
        $orders = Order::with('orderItems')->where('user_id', auth()->id())->latest()->paginate(10);
        return view('orders.index', compact('orders'));
    }
    
    public function show($id)
    {
        $order = Order::with('orderItems')->findOrFail($id);
        
        if ($order->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403);
        }

        return view('orders.show', compact('order'));
    }
}

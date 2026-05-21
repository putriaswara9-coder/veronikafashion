<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user', 'orderItems');

        // Filter by status if provided
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range if provided
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Search by customer name or order ID
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhere('id', 'like', "%{$search}%");
        }

        $transactions = $query->latest()->paginate(15);

        return view('admin.transactions', [
            'transactions' => $transactions,
            'statuses' => ['pending', 'processing', 'completed', 'cancelled']
        ]);
    }

    public function show($id)
    {
        $transaction = Order::with('user', 'orderItems.product')->findOrFail($id);
        return view('admin.transaction-detail', ['transaction' => $transaction]);
    }

    public function updateStatus(Request $request, $id)
    {
        $transaction = Order::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
            'shipping_status' => 'required|in:pending,in_transit,delivered,returned'
        ]);

        $transaction->update([
            'status' => $request->status,
            'shipping_status' => $request->shipping_status
        ]);

        return redirect()->back()->with('success', 'Status transaksi berhasil diperbarui');
    }
}

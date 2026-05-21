<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalCustomers = User::where('role', 'customer')->count();
        $totalTransactions = DB::table('orders')->count();
        $totalRevenue = DB::table('orders')->sum('total');
        
       $productsInStock = Product::where('stok', '>', 0)->count();

$productsOutOfStock = Product::where('stok', '<=', 0)->count();
        
        $recentProducts = Product::latest()->take(5)->get();
        
        return view('admin.dashboard', [
            'totalProducts' => $totalProducts,
            'totalCustomers' => $totalCustomers,
            'totalTransactions' => $totalTransactions,
            'totalRevenue' => $totalRevenue ?? 0,
            'productsInStock' => $productsInStock,
            'productsOutOfStock' => $productsOutOfStock,
            'recentProducts' => $recentProducts
        ]);
    }
}

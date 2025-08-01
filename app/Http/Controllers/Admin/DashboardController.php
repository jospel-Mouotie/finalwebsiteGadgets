<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalUsers = User::where('role', 'user')->count();
        $recentOrders = Order::latest()->take(10)->get();
        return view('admin.dashboard', compact('totalProducts', 'totalOrders', 'totalUsers', 'recentOrders'));
    }
}
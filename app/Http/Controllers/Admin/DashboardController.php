<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'ordersCount' => Order::query()->count(),
            'pendingCount' => Order::query()->whereIn('status', ['pending_payment', 'processing'])->count(),
            'revenue' => Order::query()->where('status', '!=', 'cancelled')->selectRaw('currency, SUM(total) AS amount')->groupBy('currency')->pluck('amount', 'currency'),
            'productsCount' => Product::query()->count(),
            'postsCount' => BlogPost::query()->count(),
            'recentOrders' => Order::query()->with('user')->orderByDesc('id')->limit(8)->get(),
            'adminPageTitle' => __('admin.dashboard.title'),
            'nav' => 'index',
        ]);
    }
}

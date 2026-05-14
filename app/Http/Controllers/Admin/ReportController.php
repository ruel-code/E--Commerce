<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $totalProducts = Product::query()->count();
        $totalOrders = Order::query()->count();

        return view('admin.reports.index', compact('totalProducts', 'totalOrders'));
    }
}


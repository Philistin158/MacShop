<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        return view('client.dashboard');
    }

    public function orders()
    {
        $orders = Order::where('user_id', Auth::id())->latest()->get();
        return view('client.orders', compact('orders'));
    }
}

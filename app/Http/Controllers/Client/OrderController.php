<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function checkout()
    {
        return view('client.checkout');
    }

    public function placeOrder(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart))
            return back()->with('error', 'Votre panier est vide');

        $order = Order::create([
            'user_id'       => Auth::id(),
            'total_price'   => collect($cart)->sum(function ($item) {
                return $item['quantity'] * $item['price'];
            }),
            'status'        => 'pending',
            'payment_method'=> 'cash'
        ]);

        foreach ($cart as $id => $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $id,
                'quantity'   => $item['quantity'],
                'price'      => $item['price']
            ]);
        }

        session()->forget('cart');

        return redirect()->route('client.orders')->with('success', 'Commande passée');
    }
}

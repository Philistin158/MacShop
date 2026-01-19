<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{


public function add(Request $request)
{
    // Validation de sécurité
    $request->validate(['product_id' => 'required|exists:products,id']);

    $product = Product::findOrFail($request->product_id);
    $cart = session()->get('cart', []);

    if (!isset($cart[$product->id])) {
        $cart[$product->id] = [
            'name'     => $product->name,
            'quantity' => 1,
            'price'    => $product->price,
            'image'    => $product->image_url // On ajoute l'image ici pour le panier
        ];
    } else {
        $cart[$product->id]['quantity']++;
    }

    session()->put('cart', $cart);

    return back()->with('success', 'Le produit "' . $product->name . '" a été ajouté au panier');
}

    public function view()
    {
        return view('client.cart.index');
    }

    public function update(Request $request)
    {
        $cart = session()->get('cart');

        foreach ($request->quantities as $id => $qty) {
            $cart[$id]['quantity'] = $qty;
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Panier mis à jour');
    }

    public function remove(Request $request)
    {
        $cart = session()->get('cart');
        unset($cart[$request->product_id]);
        session()->put('cart', $cart);

        return back()->with('success', 'Produit retiré');
    }
}

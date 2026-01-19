<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $query = Product::where('is_active', 1);

        // Filtre par catégorie
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filtre par nom
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        // Gestion du TRI par prix
        $sort = $request->get('sort_price', 'asc'); 
        $query->orderBy('price', $sort);

        // Pagination (conserve les filtres dans les liens de page)
        $products = $query->paginate(12)->withQueryString();

        return view('client.shop.index', compact('products', 'categories'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)->where('is_active', 1)->firstOrFail();
        return view('client.shop.product', compact('product'));
    }
}
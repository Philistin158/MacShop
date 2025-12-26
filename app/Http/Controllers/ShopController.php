<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    /**
     * Affiche la liste des produits avec options de filtrage.
     */
    public function index(Request $request)
    {
        // Récupère toutes les catégories pour le formulaire de filtre
        $categories = Category::all();

        $products = Product::query()
            // 1. Filtrage par catégorie
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('category_id', $request->category_id);
            })
            // 2. Filtrage par nom (recherche textuelle)
            ->when($request->filled('name'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->name . '%');
            })
            // 3. Tri par prix (ascendant par défaut)
            ->orderBy('price', $request->input('sort_price', 'asc'))

            ->paginate(12) // Pagination pour gérer de nombreux produits
            ->withQueryString(); // Maintient les paramètres de filtre lors de la pagination

        return view('shop.index', compact('products', 'categories'));
    }

    /**
     * Affiche la page de détail d'un produit.
     */
    public function show(Product $product)
    {
        // La variable $product contient déjà le produit et ses relations (commentaires, catégorie)
        return view('shop.show', compact('product'));
    }
}

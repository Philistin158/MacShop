<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Sécurité: Le constructeur assure que seul un utilisateur connecté (Admin) peut accéder à ces méthodes
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Affiche la liste des produits pour l'administration.
     */
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    /**
     * Affiche le formulaire de création de produit.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Enregistre un nouveau produit.
     */
    public function store(Request $request)
    {
        // Validation des données, y compris le fichier image obligatoire
        $validatedData = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0.01',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Image obligatoire, max 2MB
        ]);

        // Gestion de l'upload de l'image
        if ($request->hasFile('image')) {
            // Stockage de l'image dans storage/app/public/products et récupération du chemin
            $path = $request->file('image')->store('products', 'public');
            $validatedData['image_path'] = $path;
        }

        Product::create($validatedData);

        return redirect()->route('admin.products.index')->with('success', 'Produit ajouté avec succès !');
    }

    /**
     * Affiche le formulaire de modification de produit.
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Met à jour le produit existant.
     */
    public function update(Request $request, Product $product)
    {
        // Validation des données. L'image devient optionnelle (nullable) lors de la mise à jour
        $validatedData = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0.01',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Gestion de la mise à jour de l'image
        if ($request->hasFile('image')) {
            // 1. Supprimer l'ancienne image si elle existe
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }
            // 2. Télécharger la nouvelle image
            $path = $request->file('image')->store('products', 'public');
            $validatedData['image_path'] = $path;
        } else {
            // S'assurer que le chemin d'image existant est conservé si aucune nouvelle image n'est téléchargée
            unset($validatedData['image_path']);
        }

        $product->update($validatedData);

        return redirect()->route('admin.products.index')->with('success', 'Produit mis à jour avec succès !');
    }

    /**
     * Supprime le produit et son image associée.
     */
    public function destroy(Product $product)
    {
        // 1. Supprimer l'image associée au produit
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }

        // 2. Supprimer l'entrée en base de données
        // Grâce à onDelete('cascade') sur la migration comments, les commentaires seront aussi supprimés.
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produit supprimé !');
    }
}

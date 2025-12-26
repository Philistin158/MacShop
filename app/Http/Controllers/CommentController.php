<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Enregistre un nouveau commentaire soumis par un visiteur.
     */
    public function store(Request $request)
    {
        // Validation des données pour la sécurité
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'author_name' => 'required|string|max:100',
            'content' => 'required|string|max:500',
        ]);

        // Création du commentaire
        Comment::create($request->all());

        // Redirection vers la page précédente (détail du produit) avec une notification
        return back()->with('success', 'Votre commentaire a été ajouté et est visible !');
    }
}

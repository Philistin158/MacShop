<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - E-commerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .product-detail-img { max-height: 400px; object-fit: contain; }
    </style>
</head>
<body>

<header class="bg-dark text-white p-3 mb-4">
    <div class="container d-flex justify-content-between align-items-center">
        <h1><a href="{{ route('shop.index') }}" class="text-white text-decoration-none">E-commerce WhatsApp</a></h1>
    </div>
</header>

<div class="container">
    <div class="row">
        <div class="col-lg-6">
            @if ($product->image_path)
                <img src="{{ asset('storage/' . $product->image_path) }}" class="img-fluid rounded product-detail-img shadow-sm" alt="{{ $product->name }}">
            @else
                <div class="bg-light d-flex align-items-center justify-content-center text-muted rounded p-5 product-detail-img">Image non disponible</div>
            @endif

            <h2 class="mt-4">{{ $product->name }}</h2>
            <p class="text-muted">{{ $product->category->name ?? 'Catégorie inconnue' }}</p>

            <h3 class="text-success mt-3">{{ number_format($product->price, 2, ',', ' ') }} €</h3>

            <div class="mt-4">
                <h4>Description</h4>
                <p>{{ $product->description }}</p>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card p-4 shadow-sm bg-light sticky-top" style="top: 20px;">
                <h4 class="card-title">Passer Commande</h4>
                <p class="text-danger">Attention : Ce site n'utilise pas de panier. La commande est finalisée par message direct.</p>

                @php
                    // IMPORTANT: Remplacez [VOTRE_NUMERO] par votre numéro WhatsApp (ex: 33612345678)
                    $whatsapp_number = '[VOTRE_NUMERO]';

                    // Texte pré-rempli pour le message WhatsApp
                    $message = urlencode("Bonjour, je suis intéressé(e) par l'article : " . $product->name . " (Réf: #" . $product->id . ", Prix: " . number_format($product->price, 2, ',', ' ') . " €). Merci de m'indiquer le processus de commande.");

                    // Construction de l'URL WhatsApp
                    $whatsapp_url = "https://wa.me/" . $whatsapp_number . "?text=" . $message;
                @endphp

                <a href="{{ $whatsapp_url }}" target="_blank" class="btn btn-success btn-lg mt-3">
                    <i class="fab fa-whatsapp me-2"></i> Commander par WhatsApp
                </a>
                <small class="text-muted text-center mt-2">Vous serez redirigé vers l'application de messagerie.</small>
            </div>

            <div class="mt-5">
                <hr>
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <h3>Commentaires ({{ $product->comments->count() }})</h3>

                <div class="comments-list mt-3 mb-4">
                    @forelse ($product->comments as $comment)
                        <div class="card mb-3 shadow-sm">
                            <div class="card-body">
                                <p class="card-text">{{ $comment->content }}</p>
                                <footer class="blockquote-footer">Posté par <strong>{{ $comment->author_name }}</strong> le {{ $comment->created_at->format('d/m/Y') }}</footer>
                            </div>
                        </div>
                    @empty
                        <div class="alert alert-info">Aucun commentaire pour le moment.</div>
                    @endforelse
                </div>

                <h4 class="mt-4">Ajouter un commentaire/une question</h4>
                <form action="{{ route('comments.store') }}" method="POST" class="border p-3 rounded bg-light">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <div class="mb-3">
                        <label for="author_name" class="form-label">Votre nom</label>
                        <input type="text" name="author_name" id="author_name" class="form-control @error('author_name') is-invalid @enderror" value="{{ old('author_name') }}" required>
                        @error('author_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">Votre message</label>
                        <textarea name="content" id="content" class="form-control @error('content') is-invalid @enderror" rows="4" required>{{ old('content') }}</textarea>
                        @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Envoyer le commentaire</button>
                </form>
            </div>

        </div>
    </div>
</div>

<footer class="bg-light p-3 mt-5 text-center">
    <a href="{{ route('shop.index') }}" class="text-muted">Retour à la boutique</a> | &copy; 2024 E-commerce WhatsApp
</footer>

</body>
</html>

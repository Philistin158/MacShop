<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notre Boutique - E-commerce WhatsApp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .product-img { height: 200px; object-fit: cover; }
    </style>
</head>
<body>

<header class="bg-dark text-white p-3 mb-4">
    <div class="container d-flex justify-content-between align-items-center">
        <h1>E-commerce WhatsApp</h1>
        <div>
            <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light">Admin Login</a>
        </div>
    </div>
</header>

<div class="container">
    <div class="row">
        <div class="col-md-3">
            <h4 class="mb-3">Filtrer les Produits</h4>
            <form action="{{ route('shop.index') }}" method="GET" class="border p-3 rounded bg-light">

                <div class="mb-3">
                    <label for="category_id" class="form-label">Catégorie</label>
                    <select name="category_id" id="category_id" class="form-select">
                        <option value="">Toutes les catégories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="name" class="form-label">Recherche par Nom</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ request('name') }}">
                </div>

                <div class="mb-3">
                    <label for="sort_price" class="form-label">Trier par Prix</label>
                    <select name="sort_price" id="sort_price" class="form-select">
                        <option value="asc" {{ request('sort_price', 'asc') == 'asc' ? 'selected' : '' }}>Prix Croissant</option>
                        <option value="desc" {{ request('sort_price', 'asc') == 'desc' ? 'selected' : '' }}>Prix Décroissant</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary w-100">Appliquer les filtres</button>
                @if (request()->hasAny(['category_id', 'name', 'sort_price']))
                    <a href="{{ route('shop.index') }}" class="btn btn-link w-100 mt-2">Réinitialiser</a>
                @endif
            </form>
        </div>

        <div class="col-md-9">
            <h2>Nos Produits</h2>
            <div class="row">
                @forelse ($products as $product)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card h-100 shadow-sm">
                            @if ($product->image_path)
                                <img src="{{ asset('storage/' . $product->image_path) }}" class="card-img-top product-img" alt="{{ $product->name }}">
                            @else
                                <div class="product-img bg-light d-flex align-items-center justify-content-center text-muted">Image non disponible</div>
                            @endif

                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $product->name }}</h5>
                                <p class="card-text text-muted">{{ $product->category->name ?? 'Catégorie inconnue' }}</p>
                                <h4 class="text-success mt-auto">{{ number_format($product->price, 2, ',', ' ') }} €</h4>
                                <a href="{{ route('shop.show', $product) }}" class="btn btn-outline-primary mt-2">Voir Détail & Commander</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-warning">Aucun produit ne correspond à votre recherche.</div>
                    </div>
                @endforelse
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

<footer class="bg-light p-3 mt-5 text-center">
    &copy; 2024 E-commerce WhatsApp
</footer>

</body>
</html>

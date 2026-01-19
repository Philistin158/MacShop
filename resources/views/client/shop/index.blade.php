@extends('layouts.app')

@section('content')
<style>
    .product-img { height: 200px; object-fit: cover; width: 100%; }
    .card { border: 1px solid rgba(0,0,0,.125); transition: transform 0.2s; }
    .card:hover { transform: translateY(-5px); }
</style>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-3">
            <h4 class="mb-3 font-bold text-lg">Filtrer les Produits</h4>
            <form action="{{ route('shop.index') }}" method="GET" class="border p-3 rounded bg-white shadow-sm">
                <div class="mb-3">
                    <label for="category_id" class="form-label text-sm font-medium">Catégorie</label>
                    <select name="category_id" id="category_id" class="form-select text-sm">
                        <option value="">Toutes les catégories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="name" class="form-label text-sm font-medium">Recherche</label>
                    <input type="text" name="name" id="name" class="form-control text-sm" value="{{ request('name') }}" placeholder="Ex: iPhone...">
                </div>

                <div class="mb-3">
                    <label for="sort_price" class="form-label text-sm font-medium">Trier par Prix</label>
                    <select name="sort_price" id="sort_price" class="form-select text-sm">
                        <option value="asc" {{ request('sort_price') == 'asc' ? 'selected' : '' }}>Prix Croissant</option>
                        <option value="desc" {{ request('sort_price') == 'desc' ? 'selected' : '' }}>Prix Décroissant</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary w-100 btn-sm font-bold">Appliquer</button>
                
                @if (request()->hasAny(['category_id', 'name', 'sort_price']))
                    <a href="{{ route('shop.index') }}" class="btn btn-link w-100 mt-2 text-sm text-decoration-none text-danger">Réinitialiser</a>
                @endif
            </form>
        </div>

        <div class="col-md-9">
            <h2 class="mb-4 text-2xl font-semibold">Nos Produits</h2>
            <div class="row">
                @forelse ($products as $product)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card h-100 shadow-sm border-0">
                            {{-- CORRECTION ICI : Utilisation de image_url et asset('storage/...') --}}
                            @if ($product->image_url)
                                <img src="{{ asset('storage/' . $product->image_url) }}" class="card-img-top product-img rounded-t-lg" alt="{{ $product->name }}">
                            @else
                                <div class="product-img bg-light d-flex align-items-center justify-content-center text-muted rounded-t-lg border-bottom">
                                    <div class="text-center">
                                        <i class="bi bi-image fs-1 d-block"></i>
                                        <span>Sans Image</span>
                                    </div>
                                </div>
                            @endif

                            <div class="card-body d-flex flex-column">
                                <span class="badge bg-secondary mb-2 w-fit">{{ $product->category->name ?? 'Général' }}</span>
                                <h5 class="card-title font-bold" style="min-height: 3rem;">{{ $product->name }}</h5>
                                <h4 class="text-primary font-bold mt-auto">{{ number_format($product->price, 2, ',', ' ') }} €</h4>
                                
                                <div class="mt-3 d-grid gap-2">
                                    <a href="{{ route('shop.product', $product->slug) }}" class="btn btn-outline-dark btn-sm">Détails</a>
                                    <form action="{{ route('cart.add', $product) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm w-100">Ajouter au Panier</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="alert alert-info border-0 shadow-sm">
                             Aucun produit trouvé.
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
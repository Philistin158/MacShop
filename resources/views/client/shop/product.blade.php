@extends('layouts.app') {{-- Assurez-vous que c'est le bon layout --}}

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-6">
            @if($product->image_url)
                <img src="{{ asset('storage/' . $product->image_url) }}" class="img-fluid rounded shadow" alt="{{ $product->name }}">
            @else
                <div class="bg-light d-flex align-items-center justify-content-center rounded shadow" style="height: 400px;">
                    <span class="text-muted">Aucune image disponible</span>
                </div>
            @endif
        </div>
        <div class="col-md-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('shop.index') }}">Boutique</a></li>
                    <li class="breadcrumb-item active">{{ $product->category->name }}</li>
                </ol>
            </nav>
            
            <h2 class="fw-bold">{{ $product->name }}</h2>
            <hr>
            <h3 class="text-primary fw-bold">{{ number_format($product->price, 2, ',', ' ') }} €</h3>
            
            <p class="mt-4 text-muted">{{ $product->description }}</p>
            
          <div class="mt-4">
    {{-- L'action ne prend plus de paramètre $product ici --}}
    <form method="POST" action="{{ route('cart.add') }}">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        
        <div class="d-flex align-items-center gap-3">
            <button type="submit" class="btn btn-success btn-lg px-5">
                <i class="fas fa-shopping-cart"></i> Ajouter au panier
            </button>
        </div>
    </form>
</div>
            
            <div class="mt-3">
                <small class="text-muted">Stock disponible : {{ $product->stock_quantity }} unités</small>
            </div>
        </div>
    </div>
</div>
@endsection
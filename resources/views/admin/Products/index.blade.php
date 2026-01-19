@extends('layouts.admin')

@section('admin-content')

<h2>Produits</h2>

<a href="{{ route('admin.products.create') }}" class="btn btn-primary my-3">Ajouter un produit</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered align-middle">
    <thead>
        <tr>
            <th>Image</th>
            <th>Nom</th>
            <th>Prix</th>
            <th>Catégorie</th>
            <th>Stock</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($products as $p)
        <tr>
            <td>
                {{-- Rappel : Tu utilises image_url pour les produits --}}
                @if($p->image_url)
                    <img src="{{ asset('storage/' . $p->image_url) }}" width="50" class="img-thumbnail">
                @else
                    <span class="text-muted small">N/A</span>
                @endif
            </td>
            <td>{{ $p->name }}</td>
            <td>{{ number_format($p->price, 2) }} €</td>
            <td>{{ $p->category->name }}</td>
            <td>{{ $p->stock_quantity }}</td>
            <td>
                <a href="{{ route('admin.products.edit', $p) }}" class="btn btn-sm btn-warning">Modifier</a>
                
                <form action="{{ route('admin.products.destroy', $p) }}" 
                      method="POST" 
                      class="d-inline"
                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer définitivement le produit « {{ $p->name }} » ?');">
                    @csrf 
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
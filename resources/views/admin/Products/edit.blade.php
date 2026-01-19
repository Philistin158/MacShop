@extends('layouts.admin')

@section('admin-content')

<h2>Modifier le produit</h2>

<form method="post">
    @csrf @method('PUT')

    <label>Nom</label>
    <input type="text" name="name" class="form-control" value="{{ $product->name }}">

    <label>Prix</label>
    <input type="number" name="price" class="form-control" value="{{ $product->price }}">

    <label>Stock</label>
    <input type="number" name="stock_quantity" class="form-control" value="{{ $product->stock_quantity }}">

    <label>Description</label>
    <textarea name="description" class="form-control">{{ $product->description }}</textarea>

    <button class="btn btn-success mt-3">Mettre à jour</button>
</form>

@endsection

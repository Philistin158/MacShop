@extends('layouts.client')

@section('client-content')

<h2>Votre panier</h2>

@if (!session('cart'))
<p>Votre panier est vide.</p>
@else

<form method="post" action="{{ route('cart.update') }}">
    @csrf

    <table class="table">
        <thead>
            <tr>
                <th>Produit</th>
                <th>Quantité</th>
                <th>Prix</th>
            </tr>
        </thead>

        @foreach (session('cart') as $id => $item)
        <tr>
            <td>{{ $item['name'] }}</td>
            <td>
                <input type="number" name="quantities[{{ $id }}]" value="{{ $item['quantity'] }}" min="1" class="form-control">
            </td>
            <td>{{ $item['price'] }} €</td>
        </tr>
        @endforeach
    </table>

    <button class="btn btn-primary">Mettre à jour</button>
</form>

<a href="{{ route('checkout') }}" class="btn btn-success mt-3">Passer la commande</a>

@endif

@endsection

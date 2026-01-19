@extends('layouts.admin')

@section('admin-content')

<h2>Détails de la commande #{{ $order->id }}</h2>

<ul>
    @foreach ($order->items as $item)
    <li>{{ $item->product->name }} - {{ $item->quantity }} x {{ $item->price }} €</li>
    @endforeach
</ul>

<form method="post" action="{{ route('admin.orders.updateStatus', $order->id) }}">
    @csrf

    <label>Changer statut</label>
    <select name="status" class="form-control">
        <option>pending</option>
        <option>processing</option>
        <option>completed</option>
        <option>cancelled</option>
    </select>

    <button class="btn btn-primary mt-3">Mettre à jour</button>
</form>

@endsection

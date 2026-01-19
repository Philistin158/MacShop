@extends('layouts.admin')

@section('admin-content')

<h2>Commandes</h2>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Total</th>
            <th>Statut</th>
            <th>Date</th>
            <th></th>
        </tr>
    </thead>

    @foreach ($orders as $o)
    <tr>
        <td>{{ $o->id }}</td>
        <td>{{ $o->total_price }} €</td>
        <td>{{ $o->status }}</td>
        <td>{{ $o->created_at }}</td>
        <td>
            <a href="{{ route('admin.orders.show', $o->id) }}" class="btn btn-sm btn-info">
                Voir
            </a>
        </td>
    </tr>
    @endforeach

</table>

@endsection

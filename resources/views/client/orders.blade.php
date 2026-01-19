@extends('layouts.client')

@section('client-content')

<h2>Mes commandes</h2>

<table class="table">
    @foreach ($orders as $o)
    <tr>
        <td>#{{ $o->id }}</td>
        <td>{{ $o->total_price }} €</td>
        <td>{{ $o->status }}</td>
        <td>{{ $o->created_at }}</td>
    </tr>
    @endforeach
</table>

@endsection

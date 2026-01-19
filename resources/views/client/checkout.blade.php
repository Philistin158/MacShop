@extends('layouts.client')

@section('client-content')

<h2>Finalisation de la commande</h2>

<form method="post" action="{{ route('order.place') }}">
    @csrf
    <button class="btn btn-success">Confirmer la commande</button>
</form>

@endsection

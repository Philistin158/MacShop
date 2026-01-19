@extends('layouts.app')

@section('content')
<h2>Mon compte</h2>

<a href="{{ route('client.orders') }}" class="btn btn-primary mt-3">Mes commandes</a>

@endsection

@extends('layouts.app')

@section('content')

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <a class="navbar-brand text-white ms-3" href="{{ route('admin.dashboard') }}">Admin Panel</a>

    <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="{{ route('admin.categories.index') }}">Catégories</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('admin.products.index') }}">Produits</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('admin.orders.index') }}">Commandes</a></li>
    </ul>
</nav>

<div class="container">
    @yield('admin-content')
</div>

@endsection

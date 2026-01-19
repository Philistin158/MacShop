@extends('layouts.app')

@section('content')
<h2>Tableau de bord</h2>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="card p-3 text-center bg-light">
            <h4>{{ $totalProducts }}</h4>
            <p>Produits</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 text-center bg-light">
            <h4>{{ $totalOrders }}</h4>
            <p>Commandes</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 text-center bg-light">
            <h4>{{ $totalUsers }}</h4>
            <p>Utilisateurs</p>
        </div>
    </div>
</div>

@endsection

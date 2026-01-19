@extends('layouts.admin')

@section('admin-content')

<div class="d-flex justify-content-between align-items-center my-4">
    <h2>Gestion des Catégories</h2>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Ajouter une catégorie
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-hover border">
    <thead class="table-light">
        <tr>
            <th>Image</th>
            <th>Nom</th>
            <th>Slug</th>
            <th class="text-center">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($categories as $cat)
        <tr>
            <td style="width: 80px;">
                @if($cat->image)
                    <img src="{{ asset('storage/' . $cat->image) }}" alt="{{ $cat->name }}" class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">
                @else
                    <div class="bg-light text-muted d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; border: 1px solid #dee2e6;">
                        <small>N/A</small>
                    </div>
                @endif
            </td>
            <td class="align-middle fw-bold">{{ $cat->name }}</td>
            <td class="align-middle text-muted">{{ $cat->slug }}</td>
            <td class="align-middle text-center">
                <a href="{{ route('admin.categories.edit', $cat) }}" class="btn btn-sm btn-warning">
                    Modifier
                </a>

                {{-- FORMULAIRE AVEC CONFIRMATION --}}
                <form action="{{ route('admin.categories.destroy', $cat) }}" 
                      method="POST" 
                      class="d-inline"
                      onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer la catégorie « {{ $cat->name }} » ? Attention : cela peut supprimer les produits associés !');">
                    @csrf 
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">
                        Supprimer
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
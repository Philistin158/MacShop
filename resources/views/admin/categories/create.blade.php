@extends('layouts.admin')

@section('admin-content')

<h2>Ajouter une catégorie</h2>

{{-- On ajoute l'action vers la route 'store' --}}
<form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <label>Nom</label>
    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
    @error('name') <div class="text-danger small">{{ $message }}</div> @enderror

    <label class="mt-2">Image</label>
    <input type="file" name="image" class="form-control">

    <button type="submit" class="btn btn-success mt-3">Enregistrer</button>
</form>

@endsection
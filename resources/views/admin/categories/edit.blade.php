@extends('layouts.admin')

@section('admin-content')


{{-- L'action doit être la route 'update' et non 'edit' --}}
<form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT') {{-- Cela permet de simuler la méthode PUT --}}

    <div class="mb-3">
        <label>Nom de la catégorie</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}">
    </div>

    {{-- Si vous avez gardé l'image --}}
    <div class="mb-3">
        <label>Image (Optionnel)</label>
        <input type="file" name="image" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">Mettre à jour</button>
</form>

@endsection

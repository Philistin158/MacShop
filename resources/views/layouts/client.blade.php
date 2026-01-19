<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Boutique') }}
            </h2>
            <div class="space-x-4">
                <a href="{{ route('cart.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Panier</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="text-sm text-gray-600 hover:text-gray-900">Mon compte</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-gray-900">Connexion</a>
                @endauth
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h1 class="text-2xl font-bold mb-6">Nos Produits</h1>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @forelse($products ?? [] as $product)
                        <div class="border rounded-lg p-4 shadow-sm hover:shadow-md transition">
                            <h3 class="font-bold text-lg">{{ $product->name }}</h3>
                            <p class="text-gray-600 text-sm">{{ Str::limit($product->description, 50) }}</p>
                            <div class="mt-4 flex justify-between items-center">
                                <span class="text-indigo-600 font-bold">{{ $product->price }} €</span>
                                <form action="{{ route('cart.add', $product) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-blue-500 text-white px-3 py-1 rounded text-sm">Ajouter</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500">Aucun produit disponible pour le moment.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
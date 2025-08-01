@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <div class="relative bg-gradient-to-r from-blue-800 to-blue-600 py-20 overflow-hidden">
        <div class="absolute inset-0 opacity-20">
            <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1605106702734-205df224ecce?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80')] bg-cover bg-center"></div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white relative z-10">
            <h1 class="text-4xl md:text-6xl font-bold mb-6 animate-fade-in-down">Bienvenue chez Gadgets Industries</h1>
            <p class="text-xl mb-10 max-w-3xl mx-auto animate-fade-in-down delay-100">Découvrez les dernières innovations technologiques à des prix imbattables</p>
            <a href="#products" class="inline-block bg-white text-blue-600 hover:bg-blue-50 px-8 py-4 rounded-full text-lg font-semibold transition transform hover:scale-105 animate-fade-in-up delay-200">
                Explorer nos produits
            </a>
        </div>
    </div>

    <!-- Categories Section -->
    <div class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Nos Catégories</h2>
                <div class="w-20 h-1 bg-blue-600 mx-auto"></div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
                @foreach ($categories as $category)
                    <a href="{{ route('user.products.by_category', $category) }}" class="group">
                        <div class="bg-white rounded-xl shadow-md overflow-hidden transition transform hover:-translate-y-2 h-full flex flex-col">
                            <div class="h-40 overflow-hidden relative">
                                <img src="{{ $category->image_url }}" alt="{{ $category->name }}"
                                     class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                                <div class="absolute inset-0 bg-black bg-opacity-20 group-hover:bg-opacity-30 transition"></div>
                            </div>
                            <div class="p-4 flex-grow flex flex-col justify-center">
                                <h3 class="text-lg font-bold text-gray-900 text-center mb-1">{{ $category->name }}</h3>
                                <p class="text-sm text-gray-600 text-center">{{ $category->products_count }} produits</p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Featured Products -->
    <div id="products" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Produits en Promotion</h2>
                <div class="w-20 h-1 bg-blue-600 mx-auto"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach ($featuredProducts as $product)
                    <div class="bg-white rounded-xl shadow-md overflow-hidden transition transform hover:-translate-y-2 h-full flex flex-col">
                        <a href="{{ route('user.products.show', $product) }}" class="block">
                            <div class="relative overflow-hidden h-60">
                                <img src="{{ $product->main_image_url }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-full object-cover transition duration-500">
                                @if ($product->promotion && $product->promotion->isActive())
                                <span class="absolute top-4 right-4 bg-red-600 text-white px-3 py-1 rounded-full text-sm font-bold shadow-lg">
                                    -{{ $product->promotion->discount }}%
                                </span>
                                @endif
                            </div>
                        </a>
                        <div class="p-6 flex-grow">
                            <a href="{{ route('user.products.show', $product) }}" class="block">
                                <h3 class="text-lg font-bold text-gray-900 mb-2 hover:text-blue-600 transition">{{ $product->name }}</h3>
                            </a>
                            <div class="flex items-center mb-3">
                                <div class="flex text-yellow-400">
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <= round($product->reviews_avg_rating))
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                            </svg>
                                        @else
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                                            </svg>
                                        @endif
                                    @endfor
                                </div>
                                <span class="text-gray-600 text-sm ml-2">({{ $product->reviews_count }})</span>
                            </div>
                            <div class="flex items-center justify-between mt-auto">
                                <div>
                                    <span class="text-xl font-bold text-blue-600">
                                        {{ number_format($product->discounted_price, 2) }} frnc
                                    </span>
                                    @if ($product->promotion && $product->promotion->isActive())
                                        <span class="text-sm text-gray-500 line-through ml-1">
                                            {{ number_format($product->price, 2) }} frnc
                                        </span>
                                    @endif
                                </div>
                                <button class="bg-blue-600 hover:bg-blue-700 text-white p-2 rounded-full transition transform hover:scale-110">
                                    <i class="fa-solid fa-cart-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- All Products -->
    <div class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Tous nos produits</h2>
                <div class="w-20 h-1 bg-blue-600 mx-auto"></div>
            </div>

            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Filters Sidebar -->
                <div class="lg:w-1/4">
                    <form id="filter-form">
                        <div class="bg-white rounded-xl shadow-md p-6 sticky top-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-6">Filtres</h3>

                            <!-- Search -->
                            <div class="mb-6">
                                <label class="block text-gray-700 mb-2">Recherche</label>
                                <input type="text" name="search" placeholder="Nom du produit..."
                                    class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                    value="{{ request('search') }}">
                            </div>

                            <!-- Price Range -->
                            <div class="mb-6">
                                <label class="block text-gray-700 mb-2">Prix</label>
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-gray-600">0 frnc</span>
                                    <span class="text-gray-600">1000 frnc</span>
                                </div>
                                <div class="flex space-x-4">
                                    <input type="number" name="min_price" placeholder="Min"
                                           class="w-1/2 p-2 border border-gray-300 rounded-lg"
                                           value="{{ request('min_price') }}">
                                    <input type="number" name="max_price" placeholder="Max"
                                           class="w-1/2 p-2 border border-gray-300 rounded-lg"
                                           value="{{ request('max_price') }}">
                                </div>
                            </div>

                            <!-- Categories -->
                            <div class="mb-6">
                                <label class="block text-gray-700 mb-2">Catégories</label>
                                <ul class="space-y-2">
                                    @foreach ($categories as $category)
                                        <li>
                                            <label class="flex items-center">
                                                <input type="checkbox" name="category[]" value="{{ $category->id }}"
                                                    class="form-checkbox text-blue-600 rounded"
                                                    {{ in_array($category->id, (array)request('category')) ? 'checked' : '' }}>
                                                <span class="ml-2 text-gray-700">{{ $category->name }}</span>
                                            </label>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <!-- Sort -->
                            <div class="mb-6">
                                <label class="block text-gray-700 mb-2">Trier par</label>
                                <select name="sort" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Pertinence</option>
                                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Prix croissant</option>
                                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Prix décroissant</option>
                                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Plus récents</option>
                                    <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Plus populaires</option>
                                </select>
                            </div>

                            <button type="submit"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-medium transition">
                                Appliquer les filtres
                            </button>
                            <button type="reset" id="reset-filters"
                                class="w-full mt-2 bg-gray-200 hover:bg-gray-300 text-gray-800 py-3 rounded-lg font-medium transition">
                                Réinitialiser
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Products Grid -->
                <div class="lg:w-3/4">
                    @if($products->count() > 0)
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                            @foreach ($products as $product)
                                <div class="bg-white rounded-xl shadow-md overflow-hidden transition transform hover:-translate-y-2 h-full flex flex-col">
                                    <a href="{{ route('user.products.show', $product) }}" class="block">
                                        <div class="relative overflow-hidden h-60">
                                            <img src="{{ $product->main_image_url }}"
                                                 alt="{{ $product->name }}"
                                                 class="w-full h-full object-cover transition duration-500 hover:scale-110">
                                            @if ($product->promotion && $product->promotion->isActive())
                                            <span class="absolute top-4 right-4 bg-red-600 text-white px-3 py-1 rounded-full text-sm font-bold shadow-lg">
                                                -{{ $product->promotion->discount }}%
                                            </span>
                                            @endif
                                        </div>
                                    </a>
                                    <div class="p-6 flex-grow">
                                        <a href="{{ route('user.products.show', $product) }}" class="block">
                                            <h3 class="text-lg font-bold text-gray-900 mb-2 hover:text-blue-600 transition">{{ $product->name }}</h3>
                                        </a>
                                        <div class="flex items-center mb-3">
                                            <div class="flex text-yellow-400">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    @if ($i <= round($product->reviews_avg_rating))
                                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                                        </svg>
                                                    @else
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                                                        </svg>
                                                    @endif
                                                @endfor
                                            </div>
                                            <span class="text-gray-600 text-sm ml-2">({{ $product->reviews_count }})</span>
                                        </div>
                                        <div class="flex items-center justify-between mt-auto">
                                            <div>
                                                <span class="text-xl font-bold text-blue-600">
                                                    {{ number_format($product->discounted_price, 2) }} frnc
                                                </span>
                                                @if ($product->promotion && $product->promotion->isActive())
                                                    <span class="text-sm text-gray-500 line-through ml-1">
                                                        {{ number_format($product->price, 2) }} frnc
                                                    </span>
                                                @endif
                                            </div>
                                            <button class="bg-blue-600 hover:bg-blue-700 text-white p-2 rounded-full transition transform hover:scale-110">
                                                <i class="fa-solid fa-cart-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="mt-12">
                            {{ $products->links() }}
                        </div>
                    @else
                        <div class="bg-white rounded-xl shadow-md p-8 text-center">
                            <i class="fas fa-search text-5xl text-gray-400 mb-4"></i>
                            <h3 class="text-xl font-bold text-gray-700 mb-2">Aucun produit trouvé</h3>
                            <p class="text-gray-600 mb-4">Essayez de modifier vos critères de recherche</p>
                            <button id="reset-filters-btn" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
                                Réinitialiser les filtres
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>


@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Reset filters
    document.getElementById('reset-filters').addEventListener('click', function() {
        window.location.href = "{{ route('user.products.index') }}";
    });

    document.getElementById('reset-filters-btn').addEventListener('click', function() {
        window.location.href = "{{ route('user.products.index') }}";
    });

    // Submit form on filter change
    const filterForm = document.getElementById('filter-form');
    const filterInputs = filterForm.querySelectorAll('input, select');

    filterInputs.forEach(input => {
        input.addEventListener('change', function() {
            filterForm.submit();
        });
    });
});
</script>
@endsection

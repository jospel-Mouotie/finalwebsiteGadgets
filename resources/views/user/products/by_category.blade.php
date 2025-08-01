@extends('layouts.app')

@section('content')
    <div class="py-12 bg-gradient-to-b from-blue-50 to-green-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <nav class="flex mb-6" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li>
                        <a href="{{ route('home') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800">
                            <i class="fas fa-home mr-2"></i> Accueil
                        </a>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <span class="ml-1 font-medium text-gray-500 md:ml-2">{{ $category->name }}</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <!-- Category Header -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-10">
                <div class="p-8 flex flex-col md:flex-row items-center">
                    <div class="md:w-1/3 flex justify-center mb-6 md:mb-0">
                        <img src="{{ $category->image_url }}" alt="{{ $category->name }}"
                            class="h-48 w-48 object-cover rounded-full border-4 border-white shadow-lg">
                    </div>
                    <div class="md:w-2/3 text-center md:text-left">
                        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">{{ $category->name }}</h1>
                        <div class="flex flex-wrap justify-center md:justify-start gap-4">
                            <div class="bg-blue-100 text-blue-800 px-4 py-2 rounded-full flex items-center">
                                <i class="fas fa-boxes mr-2"></i>
                                <span class="font-bold">{{ $products->total() }}</span> produits
                            </div>
                            <div class="bg-green-100 text-green-800 px-4 py-2 rounded-full flex items-center">
                                <i class="fas fa-tag mr-2"></i>
                                <span class="font-bold">{{ $promoCount }}</span> promotions
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($products as $product)
                    <div
                        class="group bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                        <div class="relative h-64 bg-gray-100">
                            @if ($product->mainImage)
                                <img src="{{ $product->mainImage->image_url }}" alt="{{ $product->name }}"
                                    class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                    <i class="fas fa-image fa-3x"></i>
                                </div>
                            @endif

                            @if ($product->promotion && $product->promotion->isActive())
                                <div
                                    class="absolute top-4 left-4 bg-gradient-to-r from-green-500 to-blue-500 text-white px-3 py-1 rounded-full text-sm font-bold shadow-md">
                                    -{{ $product->promotion->discount }}%
                                </div>
                            @endif
                        </div>

                        <div class="p-5">
                            <h3 class="text-lg font-bold text-gray-900 mb-2 hover:text-blue-600 transition">
                                <a href="{{ route('user.products.show', $product) }}">{{ $product->name }}</a>
                            </h3>

                            <div class="flex justify-between items-center mt-4">
                                <div>
                                    <span class="text-xl font-bold text-gray-900">
                                        {{ number_format($product->discounted_price, 2) }} frnc
                                    </span>
                                    @if ($product->promotion && $product->promotion->isActive())
                                        <span class="text-sm text-gray-500 line-through ml-1">
                                            {{ number_format($product->price, 2) }} frnc
                                        </span>
                                    @endif
                                </div>
                                <button
                                    class="bg-gradient-to-r from-blue-500 to-green-500 text-white p-2 rounded-full hover:from-blue-600 hover:to-green-600 transition">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                {{ $products->withQueryString()->links() }}
            </div>

            <!-- Related Products -->
            @if ($relatedProducts->count() > 0)
                <div class="mt-16">
                    <h2 class="text-2xl font-bold text-gray-900 mb-8">Produits similaires</h2>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                        @foreach ($relatedProducts as $product)
                            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                                <div class="relative h-48 bg-gray-100">
                                    @if ($product->mainImage)
                                        <img src="{{ $product->mainImage->image_url }}" alt="{{ $product->name }}"
                                            class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <div class="p-4">
                                    <h3 class="font-medium text-gray-900 mb-2">
                                        <a href="{{ route('user.products.show', $product) }}"
                                            class="hover:text-blue-600">{{ $product->name }}</a>
                                    </h3>
                                    <div class="flex justify-between items-center">
                                        <span class="font-bold text-gray-900">
                                            {{ number_format($product->discounted_price, 2) }} frnc
                                        </span>
                                        <button class="text-blue-600 hover:text-blue-800">
                                            <i class="fas fa-cart-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

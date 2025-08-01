@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <div class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumbs -->
            <div class="mb-6">
                <nav class="flex" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center">
                            <a href="{{ route('home') }}"
                                class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                                <svg class="w-3 h-3 mr-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2a1 1 0 0 0 1.414 1.414L2 10.414V18a2 2 0 0 0 2 2h3a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h3a2 2 0 0 0 2-2v-7.586l.293.293a1 1 0 0 0 1.414-1.414Z" />
                                </svg>
                                Accueil
                            </a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="m1 9 4-4-4-4" />
                                </svg>
                                <a href="{{ route('user.products.by_category', $product->category) }}"
                                    class="ml-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ml-2">
                                    {{ $product->category->name }}
                                </a>
                            </div>
                        </li>
                        <li aria-current="page">
                            <div class="flex items-center">
                                <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="m1 9 4-4-4-4" />
                                </svg>
                                <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">{{ $product->name }}</span>
                            </div>
                        </li>
                    </ol>
                </nav>
            </div>

            <!-- Product Section -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="flex flex-col lg:flex-row">
                    <!-- Product Images -->
                    <div class="lg:w-1/2 bg-gray-50 p-6">
                        <div class="swiper product-images-swiper mb-4 rounded-lg overflow-hidden">
                            <div class="swiper-wrapper">
                                @foreach ($product->images as $image)
                                    <div class="swiper-slide">
                                        <div class="h-96 w-full flex items-center justify-center bg-white">
                                            <img src="{{ $image->image_url }}" alt="{{ $product->name }}"
                                                class="max-h-full max-w-full object-contain"
                                                onerror="this.onerror=null;this.src='{{ asset('images/default-product.png') }}'">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @if ($product->images->count() > 1)
                                <div class="swiper-pagination !bottom-2"></div>
                                <div
                                    class="swiper-button-next !right-2 bg-white/80 text-gray-800 rounded-full w-10 h-10 shadow-md">
                                </div>
                                <div
                                    class="swiper-button-prev !left-2 bg-white/80 text-gray-800 rounded-full w-10 h-10 shadow-md">
                                </div>
                            @endif
                        </div>

                        <!-- Thumbnails -->
                        @if ($product->images->count() > 1)
                            <div class="swiper product-thumbs-swiper mt-2">
                                <div class="swiper-wrapper">
                                    @foreach ($product->images as $image)
                                        <div
                                            class="swiper-slide !w-24 cursor-pointer border-2 border-transparent hover:border-blue-500 rounded-lg overflow-hidden">
                                            <img src="{{ $image->image_url }}" alt="{{ $product->name }}"
                                                class="w-full h-20 object-cover">
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Product Details -->
                    <div class="lg:w-1/2 p-8">
                        <div class="mb-6">
                            <span class="text-blue-600 font-medium">{{ $product->category->name }}</span>
                            <h1 class="text-3xl font-bold text-gray-900 mt-2">{{ $product->name }}</h1>

                            <!-- Rating -->
                            <div class="flex items-center mt-4">
                                <div class="flex text-yellow-400 mr-2">
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <= round($product->reviews_avg_rating))
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                </path>
                                            </svg>
                                        @else
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z">
                                                </path>
                                            </svg>
                                        @endif
                                    @endfor
                                </div>
                                <span class="text-gray-600 text-sm">({{ $product->reviews_count }} avis)</span>
                                <span class="mx-2 text-gray-300">|</span>
                                @if ($product->stock > 0)
                                    <span class="text-green-600 text-sm font-medium">
                                        <i class="fas fa-check-circle mr-1"></i> En stock
                                    </span>
                                @else
                                    <span class="text-red-600 text-sm font-medium">
                                        <i class="fas fa-times-circle mr-1"></i> Rupture de stock
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Price -->
                        <div class="mb-8">
                            <div class="flex items-center">
                                <span class="text-3xl font-bold text-blue-700">
                                    {{ number_format($product->discounted_price, 2) }} €
                                </span>
                                @if ($product->promotion && $product->promotion->isActive())
                                    <span class="text-xl text-gray-500 line-through ml-4">
                                        {{ number_format($product->price, 2) }} €
                                    </span>
                                    <span class="ml-4 bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-bold">
                                        -{{ $product->promotion->discount }}%
                                    </span>
                                @endif
                            </div>

                            @if ($product->promotion && $product->promotion->isActive())
                                <div class="mt-4 bg-blue-50 border border-blue-200 rounded-lg p-3">
                                    <div class="flex items-center text-blue-800">
                                        <i class="fas fa-clock mr-2"></i>
                                        <span class="font-medium">
                                            Promotion valable jusqu'au {{ $product->promotion->end_date->format('d/m/Y') }}
                                        </span>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Description -->
                        <div class="mb-8">
                            <h3 class="text-lg font-bold text-gray-900 mb-3">Description</h3>
                            <p class="text-gray-700 leading-relaxed">{{ $product->description }}</p>
                        </div>

                        <!-- Add to Cart -->
                        <form action="{{ route('user.cart.add', $product->id) }}" method="POST" class="mb-8">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            @if ($product->stock > 0)
                                <div class="flex items-center mb-4">
                                    <span class="text-gray-700 font-medium mr-4">Quantité :</span>
                                    <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden">
                                        <button type="button"
                                            class="px-4 py-2 text-gray-600 hover:text-gray-900 bg-gray-100 quantity-minus">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        <input type="number" name="quantity" value="1" min="1"
                                            max="{{ $product->stock }}"
                                            class="w-16 text-center border-0 focus:ring-0 quantity-input">
                                        <button type="button"
                                            class="px-4 py-2 text-gray-600 hover:text-gray-900 bg-gray-100 quantity-plus">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="flex flex-wrap gap-4">
                                    <button type="submit"
                                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-3 px-6 rounded-lg font-medium transition flex items-center justify-center">
                                        <i class="fas fa-cart-plus mr-2"></i> Ajouter au panier
                                    </button>
                                    <button type="button"
                                        class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-800 py-3 px-6 rounded-lg font-medium transition flex items-center justify-center">
                                        <i class="fas fa-heart mr-2"></i> Favoris
                                    </button>
                                </div>
                            @else
                                <div class="bg-gray-100 text-gray-800 p-4 rounded-lg text-center">
                                    <p class="font-medium">Ce produit n'est actuellement pas disponible</p>
                                    <button type="button" class="mt-2 text-blue-600 hover:text-blue-800 font-medium">
                                        <i class="fas fa-bell mr-1"></i> Me prévenir quand disponible
                                    </button>
                                </div>
                            @endif
                        </form>

                        <!-- Product Meta -->
                        <div class="border-t border-gray-200 pt-6">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <span class="text-gray-600 block">Référence :</span>
                                    <span
                                        class="font-medium">PROD-{{ str_pad($product->id, 5, '0', STR_PAD_LEFT) }}</span>
                                </div>
                                <div>
                                    <span class="text-gray-600 block">Catégorie :</span>
                                    <a href="{{ route('user.products.by_category', $product->category) }}"
                                        class="font-medium text-blue-600 hover:text-blue-800">
                                        {{ $product->category->name }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reviews Section -->
            <div class="mt-12 bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="p-8">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-900">Avis des clients</h2>
                        <div class="flex items-center">
                            <div class="mr-4">
                                <span
                                    class="text-3xl font-bold text-yellow-400">{{ number_format($product->reviews_avg_rating, 1) }}</span>
                                <span class="text-gray-500">/5</span>
                            </div>
                            <div class="text-right">
                                <div class="text-gray-700 font-medium">{{ $product->reviews_count }} avis</div>
                                <div class="flex items-center">
                                    @for ($i = 1; $i <= 5; $i++)
                                        @php
                                            $percentage =
                                                ($product->reviews->where('rating', $i)->count() /
                                                    max($product->reviews_count, 1)) *
                                                100;
                                        @endphp
                                        <div class="w-16 mr-2">
                                            <div class="flex items-center mb-1">
                                                <span class="text-sm text-gray-600 w-4 mr-1">{{ $i }}</span>
                                                <svg class="w-4 h-4 text-yellow-400" fill="currentColor"
                                                    viewBox="0 0 20 20">
                                                    <path
                                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                    </path>
                                                </svg>
                                            </div>
                                            <div class="w-full bg-gray-200 rounded-full h-2">
                                                <div class="bg-yellow-400 h-2 rounded-full"
                                                    style="width: {{ $percentage }}%"></div>
                                            </div>
                                        </div>
                                    @endfor
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Existing Reviews -->
                    @if ($product->reviews->count() > 0)
                        <div class="space-y-6 mb-12">
                            @foreach ($product->reviews as $review)
                                <div
                                    class="review-card border-b border-gray-200 pb-6 last:border-0 last:pb-0 group relative">
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0 mr-4">
                                            <div
                                                class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 font-bold">
                                                {{ substr($review->user->name, 0, 1) }}
                                            </div>
                                        </div>
                                        <div class="flex-grow">
                                            <div class="flex items-center mb-1">
                                                <h3 class="font-medium text-gray-900">{{ $review->user->name }}</h3>
                                                <span class="mx-2 text-gray-300">•</span>
                                                <span
                                                    class="text-gray-500 text-sm">{{ $review->created_at->diffForHumans() }}</span>
                                            </div>
                                            <div class="flex items-center mb-2">
                                                <div class="flex text-yellow-400 mr-2">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        @if ($i <= $review->rating)
                                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                                <path
                                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                </path>
                                                            </svg>
                                                        @else
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z">
                                                                </path>
                                                            </svg>
                                                        @endif
                                                    @endfor
                                                </div>
                                            </div>
                                            <p class="text-gray-700 whitespace-pre-line">{{ $review->comment }}</p>

                                            @if ($review->canBeModifiedBy(auth()->user()))
                                                <div
                                                    class="review-actions opacity-0 group-hover:opacity-100 transition-opacity absolute top-2 right-0">
                                                    <form action="{{ route('user.reviews.destroy', $review) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="text-gray-400 hover:text-red-500 transition"
                                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet avis ?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 mb-12">
                            <i class="fas fa-comment-slash text-4xl text-gray-400 mb-4"></i>
                            <h3 class="text-xl font-medium text-gray-700 mb-2">Aucun avis pour ce produit</h3>
                            <p class="text-gray-600">Soyez le premier à partager votre expérience !</p>
                        </div>
                    @endif

                    <!-- Add Review Form -->
                    <div class="border-t border-gray-200 pt-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">Donnez votre avis</h3>

                        @auth
                            @if (!$product->reviews->where('user_id', auth()->id())->count())
                                <form action="{{ route('user.reviews.store', $product) }}" method="POST">
                                    @csrf

                                    <!-- Rating -->
                                    <div class="mb-6">
                                        <label class="block text-gray-700 font-medium mb-2">Votre note</label>
                                        <div class="rating-stars flex space-x-1">
                                            @for ($i = 5; $i >= 1; $i--)
                                                <input type="radio" id="star{{ $i }}" name="rating"
                                                    value="{{ $i }}" class="hidden"
                                                    {{ old('rating') == $i ? 'checked' : '' }}>
                                                <label for="star{{ $i }}"
                                                    class="cursor-pointer text-gray-300 hover:text-yellow-400 transition">
                                                    <svg class="w-8 h-8" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z">
                                                        </path>
                                                    </svg>
                                                </label>
                                            @endfor
                                        </div>
                                        @error('rating')
                                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Comment -->
                                    <div class="mb-6">
                                        <label for="comment" class="block text-gray-700 font-medium mb-2">Votre
                                            commentaire</label>
                                        <textarea name="comment" id="comment" rows="5"
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                            placeholder="Décrivez votre expérience avec ce produit...">{{ old('comment') }}</textarea>
                                        @error('comment')
                                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="flex justify-end">
                                        <button type="submit"
                                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition transform hover:-translate-y-0.5">
                                            <i class="fas fa-paper-plane mr-2"></i> Publier votre avis
                                        </button>
                                    </div>
                                </form>
                            @else
                                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-center">
                                    <i class="fas fa-check-circle text-blue-500 text-2xl mb-2"></i>
                                    <p class="text-blue-700">Vous avez déjà donné votre avis sur ce produit</p>
                                </div>
                            @endif
                        @else
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 text-center">
                                <h3 class="text-lg font-medium text-blue-800 mb-2">Connectez-vous pour laisser un avis</h3>
                                <p class="text-blue-700 mb-4">Partagez votre expérience avec la communauté</p>
                                <div class="flex justify-center space-x-4">
                                    <a href="{{ route('login') }}"
                                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition">
                                        Se connecter
                                    </a>
                                    <a href="{{ route('register') }}"
                                        class="border border-blue-600 text-blue-600 hover:bg-blue-50 px-6 py-2 rounded-lg font-medium transition">
                                        Créer un compte
                                    </a>
                                </div>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>


            <!-- Related Products -->
            @if ($relatedProducts->count() > 0)
                <div class="mt-12">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Produits similaires</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach ($relatedProducts as $product)
                            <div
                                class="bg-white rounded-xl shadow-md overflow-hidden transition transform hover:-translate-y-2 h-full flex flex-col">
                                <a href="{{ route('user.products.show', $product) }}" class="block">
                                    <div class="relative overflow-hidden h-48">
                                        <img src="{{ $product->main_image_url }}" alt="{{ $product->name }}"
                                            class="w-full h-full object-cover transition duration-500 hover:scale-110">
                                        @if ($product->promotion && $product->promotion->isActive())
                                            <span
                                                class="absolute top-2 right-2 bg-red-600 text-white px-2 py-1 rounded-full text-xs font-bold shadow-lg">
                                                -{{ $product->promotion->discount }}%
                                            </span>
                                        @endif
                                    </div>
                                </a>
                                <div class="p-4 flex-grow">
                                    <a href="{{ route('user.products.show', $product) }}" class="block">
                                        <h3 class="text-md font-bold text-gray-900 mb-1 hover:text-blue-600 transition">
                                            {{ $product->name }}</h3>
                                    </a>
                                    <div class="flex items-center justify-between mt-2">
                                        <span class="text-lg font-bold text-blue-600">
                                            {{ number_format($product->discounted_price, 2) }} €
                                        </span>
                                        <button
                                            class="bg-blue-600 hover:bg-blue-700 text-white p-1.5 rounded-full transition transform hover:scale-110">
                                            <i class="fa-solid fa-cart-plus text-sm"></i>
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

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize main swiper
            const productSwiper = new Swiper('.product-images-swiper', {
                slidesPerView: 1,
                spaceBetween: 0,
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
            });

            // Initialize thumbs swiper if exists
            const thumbsSwiper = document.querySelector('.product-thumbs-swiper');
            if (thumbsSwiper) {
                new Swiper('.product-thumbs-swiper', {
                    slidesPerView: 'auto',
                    spaceBetween: 10,
                    freeMode: true,
                    watchSlidesProgress: true,
                });

                productSwiper.controller.control = thumbsSwiper.swiper;
                thumbsSwiper.swiper.controller.control = productSwiper;
            }

            // Quantity selector
            const minusBtn = document.querySelector('.quantity-minus');
            const plusBtn = document.querySelector('.quantity-plus');
            const quantityInput = document.querySelector('.quantity-input');

            minusBtn.addEventListener('click', () => {
                let value = parseInt(quantityInput.value);
                if (value > 1) {
                    quantityInput.value = value - 1;
                }
            });

            plusBtn.addEventListener('click', () => {
                let value = parseInt(quantityInput.value);
                let max = parseInt(quantityInput.max);
                if (value < max) {
                    quantityInput.value = value + 1;
                }
            });
        });
    </script>
@endpush

<style>
    .product-images-swiper .swiper-slide {
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff;
    }

    .product-thumbs-swiper .swiper-slide {
        opacity: 0.6;
        transition: opacity 0.3s;
    }

    .product-thumbs-swiper .swiper-slide-thumb-active {
        opacity: 1;
        border-color: # !important;
    }
</style>
            @push('styles')
                <style>
                    .rating-stars input:checked+label svg,
                    .rating-stars label:hover svg,
                    .rating-stars label:hover~label svg {
                        fill: #f59e0b;
                        stroke: #f59e0b;
                    }

                    .rating-stars input:checked+label svg {
                        fill: #f59e0b;
                        stroke: #f59e0b;
                    }

                    .review-car3b82f6d {
                        transition: all 0.3s ease;
                        padding: 1rem;
                        border-radius: 0.5rem;
                    }

                    .review-card:hover {
                        background-color: #f9fafb;
                    }

                    .review-actions {
                        transition: all 0.2s ease;
                    }

                    .review-card:hover .review-actions {
                        opacity: 1;
                        transform: translateY(0);
                    }
                </style>
            @endpush

            @push('scripts')
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        // Rating stars interaction
                        const stars = document.querySelectorAll('.rating-stars input');
                        stars.forEach(star => {
                            star.addEventListener('change', function() {
                                const rating = this.value;
                                // Update all stars
                                document.querySelectorAll('.rating-stars label').forEach((label, index) => {
                                    const svg = label.querySelector('svg');
                                    if (index >= (5 - rating)) {
                                        svg.classList.add('text-yellow-400');
                                        svg.style.fill = 'currentColor';
                                        svg.style.stroke = 'currentColor';
                                    } else {
                                        svg.classList.remove('text-yellow-400');
                                        svg.style.fill = 'none';
                                        svg.style.stroke = 'currentColor';
                                    }
                                });
                            });
                        });

                        // Initialize stars if there's a previously selected value
                        const initialChecked = document.querySelector('.rating-stars input:checked');
                        if (initialChecked) {
                            initialChecked.dispatchEvent(new Event('change'));
                        }
                    });
                </script>
            @endpush

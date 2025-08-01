@extends('layouts.app')

@section('title', 'Votre Panier')

@section('content')
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">Votre Panier</h1>

            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Cart Items -->
                <div class="lg:w-2/3">
                    @if (count($cart) > 0)
                        <div class="bg-white rounded-xl shadow-md overflow-hidden">
                            <div class="p-6 border-b border-gray-200">
                                <h2 class="text-xl font-bold text-gray-900">{{ count($cart) }} articles dans votre panier
                                </h2>
                            </div>

                            <div class="divide-y divide-gray-200">
                                @foreach ($cart as $id => $item)
                                    <div class="p-6 flex flex-col sm:flex-row items-start sm:items-center cart-item"
                                        data-price="{{ $item['price'] }}">
                                        <div class="flex-shrink-0 w-32 h-32 bg-gray-200 rounded-lg overflow-hidden">
                                            <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}"
                                                class="w-full h-full object-cover">
                                        </div>

                                        <div class="mt-4 sm:mt-0 sm:ml-6 flex-grow">
                                            <h3 class="text-lg font-bold text-gray-900">{{ $item['name'] }}</h3>
                                            <p class="text-gray-600 mt-1">Prix unitaire:
                                                {{ number_format($item['price'], 2) }} frnc</p>

                                            <div class="mt-4 flex flex-wrap items-center justify-between">
                                                <form action="{{ route('user.cart.update', $id) }}" method="POST"
                                                    class="flex items-center">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="button"
                                                        class="quantity-btn decrease bg-gray-200 text-gray-700 rounded-l-lg px-3 py-2 hover:bg-gray-300">
                                                        <i class="fas fa-minus"></i>
                                                    </button>
                                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}"
                                                        min="1"
                                                        class="quantity-input w-16 text-center border-y border-gray-200 py-2 focus:outline-none">
                                                    <button type="button"
                                                        class="quantity-btn increase bg-gray-200 text-gray-700 rounded-r-lg px-3 py-2 hover:bg-gray-300">
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                </form>

                                                <div class="mt-4 sm:mt-0">
                                                    <span
                                                        class="text-xl font-bold text-gray-900 item-total">{{ number_format($item['price'] * $item['quantity'], 2) }}
                                                        frnc</span>
                                                </div>
                                            </div>
                                        </div>

                                        <form action="{{ route('user.cart.remove', $id) }}" method="POST"
                                            class="mt-4 sm:mt-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 p-2">
                                                <i class="fas fa-trash text-xl"></i>
                                            </button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="mt-6 flex justify-between">
                            <a href="{{ route('home') }}" class="flex items-center text-blue-600 hover:text-blue-800">
                                <i class="fas fa-arrow-left mr-2"></i> Continuer vos achats
                            </a>
                            <button id="update-cart"
                                class="bg-gray-800 hover:bg-gray-900 text-white px-6 py-3 rounded-lg font-medium transition">
                                Mettre à jour le panier
                            </button>
                        </div>
                    @else
                        <div class="bg-white rounded-xl shadow-md p-8 text-center">
                            <div
                                class="bg-gray-200 border-2 border-dashed rounded-xl w-32 h-32 mx-auto mb-6 flex items-center justify-center">
                                <i class="fas fa-shopping-cart text-4xl text-gray-400"></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Votre panier est vide</h3>
                            <p class="text-gray-600 mb-6">Commencez par ajouter quelques produits à votre panier</p>
                            <a href="{{ route('home') }}"
                                class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition">
                                Découvrir nos produits
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Order Summary -->
                @if (count($cart) > 0)
                    <div class="lg:w-1/3">
                        <div class="bg-white rounded-xl shadow-md sticky top-6">
                            <div class="p-6 border-b border-gray-200">
                                <h2 class="text-xl font-bold text-gray-900">Récapitulatif de commande</h2>
                            </div>

                            <div class="p-6">
                                <div class="space-y-4">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Sous-total</span>
                                        <span class="text-gray-900 font-medium" id="subtotal">
                                            {{ number_format(array_sum(array_map(function ($item) {return $item['price'] * $item['quantity'];}, $cart)),2) }}
                                            frnc
                                        </span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Livraison</span>
                                        <span class="text-gray-900 font-medium">Gratuite</span>
                                    </div>
                                </div>

                                <div class="flex justify-between mt-6 pt-6 border-t border-gray-200">
                                    <span class="text-lg font-bold text-gray-900">Total</span>
                                    <span class="text-2xl font-bold text-gray-900" id="total">
                                        {{ number_format(array_sum(array_map(function ($item) {return $item['price'] * $item['quantity'];}, $cart)),2) }}
                                        frnc
                                    </span>
                                </div>

                                <a href="{{ route('user.cart.checkout') }}"
                                    class="mt-8 w-full bg-blue-600 hover:bg-blue-700 text-white py-3 px-4 rounded-lg font-bold transition block text-center">
                                    Passer la commande
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Quantity buttons functionality
            document.querySelectorAll('.quantity-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const input = this.closest('.flex').querySelector('.quantity-input');
                    let quantity = parseInt(input.value);

                    if (this.classList.contains('increase')) {
                        quantity += 1;
                    } else if (this.classList.contains('decrease') && quantity > 1) {
                        quantity -= 1;
                    }

                    input.value = quantity;
                    updateCartTotal();
                });
            });

            // Update cart totals
            function updateCartTotal() {
                let subtotal = 0;

                document.querySelectorAll('.cart-item').forEach(item => {
                    const price = parseFloat(item.dataset.price);
                    const quantity = parseInt(item.querySelector('.quantity-input').value);
                    const itemTotal = price * quantity;

                    item.querySelector('.item-total').textContent = itemTotal.toFixed(2) + ' frnc';
                    subtotal += itemTotal;
                });

                document.getElementById('subtotal').textContent = subtotal.toFixed(2) + ' frnc';
                document.getElementById('total').textContent = subtotal.toFixed(2) + ' frnc';
            }

            // Update cart button
            document.getElementById('update-cart')?.addEventListener('click', function() {
                document.querySelectorAll('form[method="POST"]').forEach(form => {
                    if (form.querySelector('.quantity-input')) {
                        form.submit();
                    }
                });
            });

            // Auto-submit when quantity changes
            document.querySelectorAll('.quantity-input').forEach(input => {
                input.addEventListener('change', function() {
                    this.closest('form').submit();
                });
            });
        });
    </script>
@endsection

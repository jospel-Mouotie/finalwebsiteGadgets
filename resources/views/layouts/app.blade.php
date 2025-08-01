<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Votre Boutique en Ligne</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />

    <style>
        :root {
            --primary: #3B82F6;
            --primary-dark: #2563EB;
            --secondary: #1aee12ff;
            --dark: #1F2937;
            --light: #F9FAFB;
            --gray: #6B7280;
            --light-gray: #E5E7EB;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-gray);
            color: var(--dark);
        }

        .top-bar {
            background-color: var(--dark);
            color: white;
            font-size: 0.875rem;
            padding: 0.5rem 0;
        }

        .hero-bg {
            background-size: cover;
            background-position: center;
            background-image: linear-gradient(rgba(68, 10, 228, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1607082350899-7e105aa886ae?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
        }

        .category-card {
            transition: transform 0.3s ease;
            overflow: hidden;
            border-radius: 0.5rem;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .product-card {
            transition: all 0.3s ease;
            overflow: hidden;
            border-radius: 0.5rem;
            background: white;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .product-image {
            transition: transform 0.5s ease;
        }

        .product-card:hover .product-image {
            transform: scale(1.05);
        }

        .filter-section {
            transition: all 0.3s ease;
            border-radius: 0.5rem;
        }

        .floating-cart {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            z-index: 100;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .cart-count {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: #ef4444;
            color: white;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
        }

        .sale-badge {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            z-index: 10;
        }

        .dropdown-menu {
            transition: all 0.3s ease;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
        }

        .dropdown:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .mobile-menu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        .mobile-menu.open {
            max-height: 1000px;
        }
    </style>
</head>
<body class="font-sans antialiased">
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container mx-auto px-4 flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <span><i class="fas fa-phone-alt mr-2"></i> +237 6 23 45 67 89</span>
                <span><i class="fas fa-envelope mr-2"></i> gadgetsindustries@gmail.com</span>
            </div>
            <div class="flex items-center space-x-4">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    @include('layouts.navigation')

    <!-- Flash Messages Modal -->
    <div x-data="{ show: @if(session()->has('success') || session()->has('error')) true @else false @endif, message: '{{ session('success') ?? session('error') }}', type: '{{ session()->has('success') ? 'success' : 'error' }}' }"
         x-show="show"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50"
         x-cloak>
        <div class="bg-white rounded-xl shadow-2xl max-w-md w-full overflow-hidden transform transition-all duration-300 scale-95"
             x-bind:class="{
                 'scale-100': show,
                 'border-green-500': type === 'success',
                 'border-red-500': type === 'error'
             }">
            <div class="p-6 text-center">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4"
                     :class="{
                         'bg-green-100': type === 'success',
                         'bg-red-100': type === 'error'
                     }">
                    <i class="fa-solid text-2xl"
                       :class="{
                           'fa-check text-green-600': type === 'success',
                           'fa-exclamation text-red-600': type === 'error'
                       }"></i>
                </div>
                <h3 class="mt-2 text-xl font-medium text-gray-900" x-text="message"></h3>
                <div class="mt-6">
                    <button @click="show = false" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        Fermer
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Page Content -->
    <div class="container">
        <main>
            @yield('content')
        </main>
    </div>

    @yield('scripts')

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-2xl font-bold mb-4">Gadgets<span class="text-blue-500">Store</span></h3>
                    <p class="text-gray-400 mb-4">Votre destination pour les derniers gadgets électroniques et accessoires technologiques.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-pinterest"></i></a>
                    </div>
                </div>

                <div>
                    <h4 class="text-lg font-semibold mb-4">Liens Rapides</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white">Accueil</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">À propos</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Produits</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Blog</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-semibold mb-4">Catégories</h4>
                    <ul class="space-y-2">
                        @foreach($categories as $category)
                        <li><a href="#" class="text-gray-400 hover:text-white">{{ $category->name }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-semibold mb-4">Newsletter</h4>
                    <p class="text-gray-400 mb-4">Inscrivez-vous pour recevoir nos offres spéciales</p>
                    <form class="flex">
                        <input type="email" placeholder="Votre email" class="px-4 py-2 w-full rounded-l focus:outline-none">
                        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 rounded-r">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-400">&copy; {{ date('Y') }} GadgetsStore. Tous droits réservés.</p>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/b/b7/MasterCard_Logo.svg" alt="Mastercard" class="h-8">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/4/41/Visa_Logo.png" alt="Visa" class="h-8">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/f/f2/Logo_PayPal.png" alt="PayPal" class="h-8">
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating Cart -->
    <a href="{{ route('user.cart.index') }}" class="floating-cart bg-blue-600 hover:bg-blue-700 text-white relative">
        <i class="fa-solid fa-shopping-cart text-xl"></i>
        @auth
            @php
                $cartCount = Auth::user()->cart? Auth::user()->cart->items->sum('quantity') : 0;
            @endphp
            @if($cartCount > 0)
                <span class="cart-count">
                    {{ $cartCount }}
                </span>
            @endif
        @else
            @php
                $cartCount = array_sum(array_column(session('cart', []), 'quantity'));
            @endphp
            @if($cartCount > 0)
                <span class="cart-count">
                    {{ $cartCount }}
                </span>
            @endif
        @endauth
    </a>

    <script>
        // Initialize components
        document.addEventListener('DOMContentLoaded', function() {
            // Mobile menu toggle
            document.getElementById('mobile-menu-button').addEventListener('click', function() {
                const menu = document.getElementById('mobile-menu');
                menu.classList.toggle('open');
            });

            // Categories Swiper
            if (document.querySelector('.categories-swiper')) {
                new Swiper('.categories-swiper', {
                    slidesPerView: 1,
                    spaceBetween: 20,
                    navigation: {
                        nextEl: '.swiper-button-next',
                        prevEl: '.swiper-button-prev',
                    },
                    breakpoints: {
                        640: {
                            slidesPerView: 2,
                        },
                        1024: {
                            slidesPerView: 4,
                        },
                    },
                });
            }
        });
    </script>

    @stack('scripts')
</body>
</html>

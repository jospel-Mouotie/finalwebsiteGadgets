<nav class="bg-white shadow-md sticky top-0 z-40">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center h-20">
            <!-- Logo -->
            <div class="flex-shrink-0">
                <a href="{{ route('home') }}" class="text-2xl font-bold text-gray-900">
                    <span class="text-blue-600">Gadgets</span><span class="text-gray-900">Industries</span>
                </a>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-8">
                <div class="flex space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 font-medium transition {{ request()->routeIs('home') ? 'text-blue-600' : '' }}">Accueil</a>

                    <div class="dropdown relative group">
                        <button class="text-gray-700 hover:text-blue-600 font-medium flex items-center">
                            Catégories
                            <i class="fas fa-chevron-down ml-1 text-xs transition-transform group-hover:rotate-180"></i>
                        </button>
                        <div class="dropdown-menu absolute top-full left-0 mt-2 w-48 bg-white shadow-lg rounded-md py-2 z-50 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">
                            @foreach($categories as $category)
                            <a href="{{ route('user.products.by_category', $category) }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 hover:text-blue-600 transition">
                                {{ $category->name }}
                            </a>
                            @endforeach
                        </div>
                    </div>

                    <a href="{{ route('user.products.index') }}" class="text-gray-700 hover:text-blue-600 font-medium transition {{ request()->routeIs('user.products.index') ? 'text-blue-600' : '' }}">Tous les produits</a>
                    <a href="#" class="text-gray-700 hover:text-blue-600 font-medium transition">Promotions</a>
                    <a href="#" class="text-gray-700 hover:text-blue-600 font-medium transition">Contact</a>
                </div>
            </div>

            <!-- Icons -->
            <div class="flex items-center space-x-6">
                <!-- Search -->

                <!-- User -->
                @auth
                <div class="dropdown relative group">
                    <button class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-700 hover:bg-gray-300 transition">
                        <i class="fas fa-user"></i>
                    </button>
                    <div class="dropdown-menu absolute top-full right-0 mt-2 w-48 bg-white shadow-lg rounded-md py-2 z-50 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 transition">Mon compte</a>
                         <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100 border-t border-gray-100 mt-2 transition">
                                Déconnexion
                            </button>
                        </form>
                    </div>
                </div>
                @else
                <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 transition" title="Connexion">
                    <i class="fas fa-user"></i>
                </a>
                @endauth

                <!-- Wishlist -->

                <!-- Cart -->
                <a href="{{ route('user.cart.index') }}" class="text-gray-700 hover:text-blue-600 relative transition" title="Panier">
                    <i class="fas fa-shopping-cart"></i>
                    @php
                        $cartCount = Auth::check()
                            ? (Auth::user()->cart ? Auth::user()->cart->items->sum('quantity') : 0)
                            : array_sum(array_column(session('cart', []), 'quantity'));
                    @endphp
                    @if($cartCount > 0)
                        <span class="absolute top-0 right-0 bg-blue-600 text-white text-xs rounded-full h-4 w-4 flex items-center justify-center -mt-1 -mr-1 transform hover:scale-110 transition">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>

                <!-- Mobile menu button -->
                <button id="mobile-menu-button" class="md:hidden text-gray-700 hover:text-blue-600 transition" aria-label="Menu mobile">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation -->
        <div id="mobile-menu" class="mobile-menu md:hidden bg-white py-4 border-t">
            <div class="flex flex-col space-y-4">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 font-medium px-4 py-2 transition {{ request()->routeIs('home') ? 'text-blue-600' : '' }}">Accueil</a>

                <div class="px-4 py-2">
                    <button class="flex items-center justify-between w-full text-gray-700 font-medium mobile-categories-toggle">
                        <span>Catégories</span>
                        <i class="fas fa-chevron-down transition-transform"></i>
                    </button>
                    <div class="mobile-categories mt-2 pl-4 space-y-2 hidden">
                        @foreach($categories as $category)
                        <a href="{{ route('user.products.by_category', $category) }}" class="block text-gray-600 hover:text-blue-600 transition py-1">
                            {{ $category->name }}
                        </a>
                        @endforeach
                    </div>
                </div>

                <a href="{{ route('user.products.index') }}" class="text-gray-700 hover:text-blue-600 font-medium px-4 py-2 transition {{ request()->routeIs('user.products.index') ? 'text-blue-600' : '' }}">Tous les produits</a>
                
                <a href="#" class="text-gray-700 hover:text-blue-600 font-medium px-4 py-2 transition">a propos</a>

            </div>
        </div>
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Mobile menu toggle
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        mobileMenuButton.addEventListener('click', function() {
            mobileMenu.classList.toggle('open');
            mobileMenu.style.maxHeight = mobileMenu.classList.contains('open') ? mobileMenu.scrollHeight + 'px' : '0';
        });

        // Mobile categories toggle
        const mobileCategoriesToggle = document.querySelector('.mobile-categories-toggle');
        if (mobileCategoriesToggle) {
            mobileCategoriesToggle.addEventListener('click', function() {
                const categoriesMenu = document.querySelector('.mobile-categories');
                const icon = this.querySelector('i');

                categoriesMenu.classList.toggle('hidden');
                icon.classList.toggle('rotate-180');

                if (!categoriesMenu.classList.contains('hidden')) {
                    categoriesMenu.style.maxHeight = categoriesMenu.scrollHeight + 'px';
                } else {
                    categoriesMenu.style.maxHeight = '0';
                }
            });
        }

        // Close dropdowns when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown-menu').forEach(menu => {
                    menu.classList.remove('opacity-100', 'visible');
                    menu.classList.add('opacity-0', 'invisible');
                });
            }
        });
    });
</script>

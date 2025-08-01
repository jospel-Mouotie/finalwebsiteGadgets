footer class="bg-gray-900 text-white pt-16 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Column 1: Logo and description -->
            <div>
                <h3 class="text-2xl font-bold text-indigo-400">Gadgets<span class="text-white">Store</span></h3>
                <p class="mt-4 text-gray-400">
                    Votre destination pour les derniers gadgets électroniques et accessoires technologiques.
                </p>
                <div class="flex space-x-4 mt-6">
                    <a href="#" class="text-gray-400 hover:text-white">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                </div>
            </div>
            <!-- Column 2: Links -->
            <div>
                <h4 class="text-lg font-semibold mb-4">Liens Rapides</h4>
                <ul class="space-y-2">
                    <li><a href="{{ route('home') }}" class="text-gray-400 hover:text-white">Accueil</a></li>
                    <li><a href="{{ route('user.products.index') }}" class="text-gray-400 hover:text-white">Produits</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white">Catégories</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white">Promotions</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white">Nouveautés</a></li>
                </ul>
            </div>
            <!-- Column 3: Categories -->
            <div>
                <h4 class="text-lg font-semibold mb-4">Catégories</h4>
                <ul class="space-y-2">
                    @foreach($categories as $category)
                        <li><a href="{{ route('user.products.by_category', $category) }}" class="text-gray-400 hover:text-white">{{ $category->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <!-- Column 4: Contact -->
            <div>
                <h4 class="text-lg font-semibold mb-4">Contact</h4>
                <ul class="space-y-2 text-gray-400">
                    <li class="flex items-start">
                        <i class="fas fa-map-marker-alt mt-1 mr-3"></i>
                        <span>123 Rue de la Technologie, Paris, France</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-phone mt-1 mr-3"></i>
                        <span>+33 1 23 45 67 89</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-envelope mt-1 mr-3"></i>
                        <span>contact@gadgetsstore.fr</span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="border-t border-gray-800 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center">
            <p class="text-gray-400 text-sm">&copy; {{ date('Y') }} GadgetsStore. Tous droits réservés.</p>
            <div class="flex space-x-6 mt-4 md:mt-0">
                <a href="#" class="text-gray-400 hover:text-white text-sm">Conditions d'utilisation</a>
                <a href="#" class="text-gray-400 hover:text-white text-sm">Politique de confidentialité</a>
                <a href="#" class="text-gray-400 hover:text-white text-sm">Mentions légales</a>
            </div>
        </div>
    </div>
</footer>
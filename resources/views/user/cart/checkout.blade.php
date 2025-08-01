@extends('layouts.app')

@section('title', 'Passer la commande')

@section('content')
<div class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl shadow-md overflow-hidden p-6">
            <h1 class="text-2xl font-bold text-gray-900 mb-6">Passer la commande</h1>

            <form action="{{ route('user.cart.place-order') }}" method="POST">
                @csrf

                <div class="mb-6">
                    <label class="block text-gray-700 font-medium mb-2">Votre nom</label>
                    <input type="text" name="name" value="{{ Auth::user()->name }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" required>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-medium mb-2">Méthode de contact</label>
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <input id="whatsapp" name="contact_method" type="radio" value="whatsapp"
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500" checked>
                            <label for="whatsapp" class="ml-3 block text-gray-700">
                                <span class="font-medium">WhatsApp</span>
                                <p class="text-sm text-gray-500">Nous vous contacterons via WhatsApp pour confirmer votre commande</p>
                            </label>
                        </div>
                        <div class="flex items-center">
                            <input id="email" name="contact_method" type="radio" value="email"
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500">
                            <label for="email" class="ml-3 block text-gray-700">
                                <span class="font-medium">Email</span>
                                <p class="text-sm text-gray-500">Nous vous enverrons un email de confirmation</p>
                            </label>
                        </div>
                    </div>
                </div>

                <div id="whatsapp-fields" class="mb-6">
                    <label class="block text-gray-700 font-medium mb-2">Numéro WhatsApp</label>
                    <input type="tel" name="phone" value="{{ Auth::user()->phone ?? '' }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div id="email-fields" class="mb-6 hidden">
                    <label class="block text-gray-700 font-medium mb-2">Email</label>
                    <input type="email" name="email" value="{{ Auth::user()->email }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 px-4 rounded-lg font-bold transition">
                    Confirmer la commande
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const whatsappRadio = document.getElementById('whatsapp');
        const emailRadio = document.getElementById('email');
        const whatsappFields = document.getElementById('whatsapp-fields');
        const emailFields = document.getElementById('email-fields');

        function toggleFields() {
            if (whatsappRadio.checked) {
                whatsappFields.classList.remove('hidden');
                emailFields.classList.add('hidden');
            } else {
                whatsappFields.classList.add('hidden');
                emailFields.classList.remove('hidden');
            }
        }

        whatsappRadio.addEventListener('change', toggleFields);
        emailRadio.addEventListener('change', toggleFields);

        // Initial toggle
        toggleFields();
    });
</script>
@endsection

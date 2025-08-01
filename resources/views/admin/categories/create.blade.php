@extends('admin.layouts.app')

@section('title', 'Ajouter une catégorie')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Ajouter une catégorie</h1>
        <a href="{{ route('admin.categories.index') }}"
           class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition duration-300 flex items-center">
            <i class="fas fa-arrow-left mr-2"></i> Retour
        </a>
    </div>

    <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <div class="p-6">
                <!-- Nom de la catégorie -->
                <div class="mb-6">
                    <label for="name" class="block text-gray-700 text-sm font-bold mb-2">
                        Nom de la catégorie <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" id="name"
                           class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror"
                           value="{{ old('name') }}"
                           required
                           placeholder="Ex: Smartphones">
                    @error('name')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Image de la catégorie -->
                <div class="mb-6">
                    <label for="image" class="block text-gray-700 text-sm font-bold mb-2">
                        Image de la catégorie
                    </label>
                    <div class="flex items-center">
                        <div class="relative w-full">
                            <input type="file" name="image" id="image"
                                   class="opacity-0 absolute inset-0 w-full h-full cursor-pointer"
                                   accept="image/*">
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                                    <p class="text-gray-600">Cliquez pour télécharger ou glissez-déposez</p>
                                    <p class="text-gray-500 text-sm mt-1">Format: JPEG, PNG, JPG, GIF (Max: 2MB)</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="image-preview" class="mt-4 hidden">
                        <img id="preview" src="#" alt="Prévisualisation de l'image"
                             class="max-w-xs max-h-40 rounded-lg shadow-md">
                    </div>
                    @error('image')
                        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="bg-gray-50 px-6 py-4 flex justify-end">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition duration-300 flex items-center">
                    <i class="fas fa-save mr-2"></i> Enregistrer
                </button>
            </div>
        </div>
    </form>

    <script>
        // Prévisualisation de l'image
        document.getElementById('image').addEventListener('change', function(e) {
            const preview = document.getElementById('preview');
            const previewContainer = document.getElementById('image-preview');

            if (this.files && this.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewContainer.classList.remove('hidden');
                }

                reader.readAsDataURL(this.files[0]);
            }
        });
    </script>
@endsection

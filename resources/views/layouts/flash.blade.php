@if(session()->has('success') || session()->has('error'))
<div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" class="fixed top-4 right-4 z-50">
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert" x-show="show" x-transition>
        @if(session()->has('success'))
            <strong class="font-bold">Succès !</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        @elseif(session()->has('error'))
            <strong class="font-bold">Erreur !</strong>
            <span class="block sm:inline">{{ session('error') }}</span>
        @endif
        <span class="absolute top-0 bottom-0 right-0 px-4 py-3" @click="show = false">
            <i class="fa-solid fa-times"></i>
        </span>
    </div>
</div>
@endif

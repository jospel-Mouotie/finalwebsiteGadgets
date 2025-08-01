@extends('admin.layouts.app')
@section('title', 'Détail de la commande #' . $order->id)
@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Commande #{{ $order->id }}</h1>
        <a href="{{ route('admin.orders.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
            Retour
        </a>
    </div>
    <div class="bg-white shadow-md rounded p-6 mb-6">
        <h2 class="text-xl font-semibold mb-4">Informations client</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div>
                <p><strong>Nom:</strong> {{ $order->customer_name }}</p>
                <p><strong>Email:</strong> {{ $order->email }}</p>
                <p><strong>Téléphone:</strong> {{ $order->telephone }}</p>
            </div>
            <div>
                <p><strong>Adresse:</strong> {{ $order->address }}</p>
                <p><strong>Date:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                <p><strong>Statut:</strong>
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-{{
                        $order->status == 'completed' ? 'green' :
                        ($order->status == 'cancelled' ? 'red' : 'yellow')
                    }}-100 text-{{
                        $order->status == 'completed' ? 'green' :
                        ($order->status == 'cancelled' ? 'red' : 'yellow')
                    }}-800">
                        {{ $order->status }}
                    </span>
                </p>
            </div>
        </div>
        <h2 class="text-xl font-semibold mb-4">Articles</h2>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prix unitaire</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantité</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($order->items as $item)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        {{ $item->product->name }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        {{ number_format($item->price, 2) }} €
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        {{ $item->quantity }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        {{ number_format($item->price * $item->quantity, 2) }} €
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="px-6 py-4 text-right font-bold">Total:</td>
                    <td class="px-6 py-4 font-bold">{{ number_format($order->total, 2) }} €</td>
                </tr>
            </tfoot>
        </table>
    </div>
    <div class="bg-white shadow-md rounded p-6">
        <h2 class="text-xl font-semibold mb-4">Mettre à jour le statut</h2>
        <form action="{{ route('admin.orders.status', $order) }}" method="POST">
            @csrf
            <div class="flex items-center">
                <select name="status" class="block appearance-none w-full bg-gray-200 border border-gray-200 text-gray-700 py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-gray-500">
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>En attente</option>
                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>En traitement</option>
                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Terminée</option>
                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Annulée</option>
                </select>
                <button type="submit" class="ml-4 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>
@endsection

@extends('admin.layouts.app')

@section('title', 'Gestion des Commandes')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Commandes</h3>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped projects">
            <thead>
                <tr>
                    <th style="width: 5%">ID</th>
                    <th style="width: 20%">Client</th>
                    <th style="width: 15%">Total</th>
                    <th style="width: 15%">Date</th>
                    <th style="width: 15%">Statut</th>
                    <th style="width: 30%">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ number_format($order->total, 2) }} €</td>
                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <span class="badge badge-{{
                            $order->status == 'completed' ? 'success' :
                            ($order->status == 'cancelled' ? 'danger' : 'warning')
                        }}">
                            {{ $order->status }}
                        </span>
                    </td>
                    <td class="project-actions">
                        <a class="btn btn-primary btn-sm" href="{{ route('admin.orders.show', $order) }}">
                            <i class="fas fa-eye"></i> Voir
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $orders->links() }}
    </div>
</div>
@endsection

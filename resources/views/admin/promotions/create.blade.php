@extends('admin.layouts.app')

@section('title', @isset($promotion) ? 'Modifier Promotion' : 'Créer Promotion')

@section('content')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">{{ isset($promotion) ? 'Modifier' : 'Créer' }} Promotion</h3>
    </div>
    <form method="POST" action="{{ isset($promotion) ? route('admin.promotions.update', $promotion) : route('admin.promotions.store') }}">
        @csrf
        @if(isset($promotion)) @method('PUT') @endif

        <div class="card-body">
            <div class="form-group">
                <label for="product_id">Produit</label>
                <select class="form-control" id="product_id" name="product_id" required>
                    <option value="">Sélectionnez un produit</option>
                    @foreach($products as $product)
                    <option value="{{ $product->id }}"
                        {{ (isset($promotion) && $promotion->product_id == $product->id) || old('product_id') == $product->id ? 'selected' : '' }}
                        @if(isset($promotion) === false && $product->hasActivePromotion()) disabled @endif>
                        {{ $product->name }}
                        @if($product->hasActivePromotion())
                        (déjà en promotion)
                        @endif
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="discount">Réduction (%)</label>
                <input type="number" class="form-control" id="discount" name="discount"
                       value="{{ old('discount', $promotion->discount ?? '') }}"
                       min="1" max="100" placeholder="Ex: 15" required>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="start_date">Date de début</label>
                        <input type="datetime-local" class="form-control" id="start_date" name="start_date"
                               value="{{ old('start_date', isset($promotion) ? $promotion->start_date->format('Y-m-d\TH:i') : '') }}"
                               required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="end_date">Date de fin</label>
                        <input type="datetime-local" class="form-control" id="end_date" name="end_date"
                               value="{{ old('end_date', isset($promotion) ? $promotion->end_date->format('Y-m-d\TH:i') : '') }}"
                               required>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                {{ isset($promotion) ? 'Mettre à jour' : 'Créer' }}
            </button>
            <a href="{{ route('admin.promotions.index') }}" class="btn btn-default">Annuler</a>
        </div>
    </form>
</div>
@endsection

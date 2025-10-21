@extends('Frontend.master')

@section('title', $food->name)

@section('content')
<div class="container-width">
    <div class="food-details">
        <div class="food-img">
            <img src="{{ asset($food->image) }}" alt="{{ $food->name }}">
        </div>
        <div class="food-info">
            <h1>{{ $food->name }}</h1>
            <p class="description">{{ $food->description }}</p>
            <div class="ingredients">
                <strong>Ingredients:</strong> {{ implode(', ', $food->ingredients ?? []) }}
            </div>
            <div class="price-section">
                @if($food->offerPrice)
                    <span class="old-price">${{ $food->price }}</span>
                    <span class="new-price">${{ $food->offerPrice }}</span>
                @else
                    <span class="price">${{ $food->price }}</span>
                @endif
            </div>
            <a href="#" class="add-to-cart-btn" 
               data-id="{{ $food->id }}"
               data-name="{{ $food->name }}"
               data-price="{{ $food->offerPrice ?? $food->price }}"
               data-image="{{ asset($food->image) }}">
                Add to Cart
            </a>
        </div>
    </div>
</div>
@endsection

@extends('layout')

@section('body')
    <div class="mb-3"><a href="/" class="btn btn-sm btn-outline-secondary">Back to products</a></div>

    <div class="box p-4">
    <div class="row g-4">
        <div class="col-md-5">
            @if ($product->image)
                <img class="pic" src="/products/{{ $product->image }}" alt="{{ $product->name }}">
            @else
                <div class="pic">{{ $product->name[0] }}</div>
            @endif
        </div>
        <div class="col-md-7">
            <h1 class="h3">{{ $product->name }}</h1>
            <p class="text-secondary mb-1">{{ $product->category?->name }}</p>
            <p class="h4">৳{{ number_format($product->price, 2) }}</p>
            <p class="{{ $product->stock > 0 ? 'text-success' : 'text-danger' }}">
                {{ $product->stock > 0 ? "In stock: $product->stock" : 'Stock out' }}
            </p>

            <ul>
                {{-- One line in the description = one point --}}
                @foreach (array_filter(array_map('trim', explode("\n", $product->description ?? ''))) as $point)
                    <li>{{ $point }}</li>
                @endforeach
            </ul>

            <button class="btn btn-dark add" data-id="{{ $product->id }}" @disabled($product->stock <= 0)>Add to cart</button>
            <a href="/cart" class="btn btn-outline-secondary">View cart</a>
        </div>
    </div>
    </div>
@endsection

@push('js')
    @include('cart-script')
@endpush

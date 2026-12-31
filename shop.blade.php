@extends('layout')

@section('body')
    
    <form action="/" class="d-flex gap-2 mb-3">
        <input name="search" value="{{ request('search') }}" class="form-control" placeholder="Search products">
        <select name="category" class="form-select w-auto" onchange="this.form.submit()">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <button class="btn btn-dark">Search</button>
    </form>

    <div class="row row-cols-2 row-cols-md-4 g-3">
        @forelse ($products as $p)
            <div class="col">
                <div class="box product p-3 h-100 d-flex flex-column position-relative">
                    @if ($p->image)
                        <img class="pic" src="/products/{{ $p->image }}" alt="{{ $p->name }}">
                    @else
                        <div class="pic">{{ $p->name[0] }}</div>
                    @endif
                    {{-- stretched-link makes the whole card clickable --}}
                    <a href="/product/{{ $p->id }}" class="stretched-link link-dark text-decoration-none mt-2">{{ $p->name }}</a>
                    <div class="price mb-2">৳{{ number_format($p->price) }}</div>
                    <button class="btn btn-dark btn-sm mt-auto position-relative z-2 add" data-id="{{ $p->id }}" @disabled($p->stock <= 0)>
                        {{ $p->stock > 0 ? 'Add to cart' : 'Stock out' }}
                    </button>
                </div>
            </div>
        @empty
            <p>No products found. <a href="/">Show all</a></p>
        @endforelse
    </div>
@endsection

@push('js')
    @include('cart-script')
@endpush

@extends('layout')

@section('body')
    <h1 class="h4">Your cart</h1>

    @if ($products->isEmpty())
        <div class="box text-center p-5">
            <p class="mt-2">Your cart is empty.</p>
            <a href="/" class="btn btn-dark">Product list</a>
        </div>
    @else
        <div class="box p-3 mb-3">
            @foreach ($products as $p)
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <span>
                        {{ $p->name }}<br>
                        <small>৳{{ $p->price }}</small>
                    </span>
                    <form method="post" action="/cart/{{ $p->id }}" class="d-flex gap-2">
                        @csrf
                        <input type="number" name="qty" min="0" max="{{ $p->stock }}" value="{{ $cart[$p->id] }}"
                               class="form-control form-control-sm" style="width: 70px">
                        <button class="btn btn-sm btn-outline-secondary">Update</button>
                    </form>
                </div>
            @endforeach

            <div class="text-end fw-semibold pt-3">
                Total: ৳{{ number_format($products->sum(fn ($p) => $p->price * $cart[$p->id]), 2) }}
            </div>
        </div>

        @auth
            <form method="post" action="/checkout" class="box p-3">
                @csrf
                <h2 class="h5 mb-3">Delivery details</h2>
                <input name="customer_name" value="{{ old('customer_name', auth()->user()->name) }}" class="form-control mb-2" placeholder="Name" required>
                <input type="tel" name="phone" value="{{ old('phone') }}" class="form-control mb-2" placeholder="Phone number" required>
                <input type="tel" name="alt_phone" value="{{ old('alt_phone') }}" class="form-control mb-2" placeholder="Alternative phone number (optional)">
                <textarea name="address" class="form-control mb-2" placeholder="Home address" required>{{ old('address') }}</textarea>
                <button class="btn btn-dark w-100">Pay with SSLCommerz</button>
            </form>
        @else
            <a class="btn btn-dark" href="/login">Log in to checkout</a>
        @endauth
    @endif
@endsection

@extends('layout')

@section('body')
    <div class="box p-4 mx-auto text-center" style="max-width: 460px">
        <h1 class="h4">
            {{ $order->status === 'paid' ? 'Order placed successfully' : 'Payment '.$order->status }}
        </h1>
        <p class="mb-1">Order ID</p>
        <p class="h5">{{ $order->order_no }}</p>
        <p>Total: ৳{{ $order->total }}</p>

        @if ($order->status === 'paid')
            <p><a href="/order/{{ $order->order_no }}/pdf" target="_blank">Invoice PDF</a></p>
        @endif

        <a class="btn btn-dark" href="/">Continue shopping</a>
        <a class="btn btn-outline-secondary" href="/cart">Return to cart</a>
    </div>
@endsection

@extends('layout')

@section('body')
    @if (session('receipt'))
        <a class="btn btn-dark mb-3" target="_blank" href="/order/{{ session('receipt') }}/pdf">Print receipt</a>
    @endif

    {{-- Sales report download --}}
    <form action="/admin/report" class="box p-3 mb-3 d-flex flex-wrap gap-2 align-items-end">
        <label>
            From
            <input type="date" name="from" value="{{ now()->startOfMonth()->toDateString() }}" class="form-control" required>
        </label>
        <label>
            To
            <input type="date" name="to" value="{{ today()->toDateString() }}" class="form-control" required>
        </label>
        <button class="btn btn-dark">Download sales PDF</button>
    </form>
{{-- Sales summary --}}
    <div class="row g-3 mb-4">
        @foreach (['Today' => $today, 'This month' => $month, 'All time' => $all] as $label => $amount)
            <div class="col-md-4">
                <div class="box p-3">
                    {{ $label }} sales
                    <div class="h4 mb-0">৳{{ number_format($amount, 2) }}</div>
                </div>
            </div>
        @endforeach
    </div>
{{-- Stock and POS --}}
    <h2 class="h5">Stock and counter sale (POS)</h2>
    <form id="pos" method="post" action="/admin/pos">
        @csrf
    </form>
<div class="table-responsive">
        <table class="table box align-middle">
            <tr>
                <th>Product (name, price, stock, image)</th>
                <th>Status</th>
                <th>Sell qty</th>
            </tr>
            {{-- The extra null row is the "add new product" form --}}
            @foreach ($products->concat([null]) as $p)
                <tr>

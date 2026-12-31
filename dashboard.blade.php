@extends('admin.layout')

@section('content')
    <div class="row g-3 mb-3">
        @foreach (['Today' => $today, 'This month' => $month, 'All time' => $all] as $label => $amount)
            <div class="col-md-4">
                <div class="box p-3">{{ $label }} sales<div class="h4 mb-0">৳{{ number_format($amount, 2) }}</div></div>
            </div>
        @endforeach
    </div>

    <form action="/admin/report" class="box p-3 mb-4 d-flex flex-wrap gap-2 align-items-end">
        <label>From <input type="date" name="from" value="{{ now()->startOfMonth()->toDateString() }}" class="form-control" required></label>
        <label>To <input type="date" name="to" value="{{ today()->toDateString() }}" class="form-control" required></label>
        <button class="btn btn-dark">Download sales PDF</button>
    </form>

    <h2 class="h5">Low stock</h2>
    <table class="table box">
        @forelse ($lowStock as $p)
            <tr><td><a class="fw-semibold" href="/admin/products/{{ $p->id }}">{{ $p->name }}</a></td><td>{{ $p->stock }} left</td></tr>
        @empty
            <tr><td>All products have enough stock</td></tr>
        @endforelse
    </table>

    <h2 class="h5">Product sales report</h2>
    <table class="table box">
        <tr><th>Product</th><th>Sold</th><th>Amount</th></tr>
        @forelse ($report as $r)
            <tr><td>{{ $r->name }}</td><td>{{ $r->qty }}</td><td>৳{{ number_format($r->amount, 2) }}</td></tr>
        @empty
            <tr><td colspan="3">No sales yet</td></tr>
        @endforelse
    </table>
@endsection

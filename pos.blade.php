@extends('admin.layout')

@section('content')
    @if (session('receipt'))
        <a class="btn btn-dark mb-3" target="_blank" href="/order/{{ session('receipt') }}/pdf">Print receipt</a>
    @endif
    <form method="post" action="/admin/pos">
        @csrf
        <table class="table box align-middle">
            <tr><th>Product</th><th>Price</th><th>Stock</th><th>Sell qty</th></tr>
            @foreach ($products as $p)
                <tr>
                    <td>{{ $p->name }}</td>
                    <td>৳{{ $p->price }}</td>
                    <td>{{ $p->stock }}</td>
                    <td><input type="number" name="qty[{{ $p->id }}]" min="0" max="{{ $p->stock }}" class="form-control form-control-sm" style="width: 90px"></td>
                </tr>
            @endforeach
        </table>
        <button class="btn btn-dark">Complete cash sale</button>
    </form>
@endsection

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
                    <td>
                        <form method="post" action="/admin/products{{ $p ? '/'.$p->id : '' }}"
                              enctype="multipart/form-data" class="d-flex gap-2">
                            @csrf
                            <input name="name" value="{{ $p?->name }}" placeholder="New product"
                                   class="form-control form-control-sm" required>
                            <input name="price" type="number" step="0.01" value="{{ $p?->price }}" placeholder="Price"
                                   class="form-control form-control-sm" required>
                            <input name="stock" type="number" value="{{ $p?->stock }}" placeholder="Stock"
                                   class="form-control form-control-sm" required>
                            <input name="image" type="file" accept="image/*" class="form-control form-control-sm">
                            <button class="btn btn-sm btn-outline-secondary">{{ $p ? 'Save' : 'Add' }}</button>
                        </form>
                    </td>
                    <td>
                        @if ($p)
                            @if ($p->stock <= 0)
                                <span class="badge text-bg-danger">Stock out</span>
                            @elseif ($p->stock <= 5)
                                <span class="badge text-bg-warning">Low stock</span>
                            @else
                                <span class="badge text-bg-success">In stock</span>
                            @endif
                        @endif
                    </td>
                    <td>
                        @if ($p)
                            <input form="pos" name="qty[{{ $p->id }}]" type="number" min="0" max="{{ $p->stock }}"
                                   class="form-control form-control-sm" style="width: 80px">
                        @endif
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
    <button form="pos" class="btn btn-dark mb-4">Complete cash sale</button>

    {{-- Product report --}}
    <h2 class="h5">Product sales report</h2>
    <table class="table box">
        <tr>
            <th>Product</th>
            <th>Sold</th>
            <th>Amount</th>
        </tr>
        @forelse ($report as $r)
            <tr>
                <td>{{ $r->name }}</td>
                <td>{{ $r->qty }}</td>
                <td>৳{{ number_format($r->amount, 2) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="3">No sales yet</td>
            </tr>
        @endforelse
    </table>

    {{-- Orders --}}
    <h2 class="h5">Orders</h2>
    <div class="table-responsive">
        <table class="table box">
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Items</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
            @foreach ($orders as $o)
                <tr>
                    <td>
                        {{ $o->order_no }}<br>
                        <small>{{ $o->created_at->format('d M, h:i A') }}</small>
                    </td>
                    <td>
                        {{ $o->method === 'cash' ? 'Counter sale' : $o->user->name }}<br>
                        <small>{{ $o->phone }} {{ $o->address }}</small>
                    </td>
                    <td>
                        @foreach ($o->items as $item)
                            {{ $item->name }} × {{ $item->qty }}<br>
                        @endforeach
                    </td>
                    <td>৳{{ $o->total }}</td>
                    <td>
                        {{ $o->status }}
                        @if ($o->status === 'paid')
                            <br><a target="_blank" href="/order/{{ $o->order_no }}/pdf">Receipt</a>
                        @endif
                    </td>
                </tr>
            @endforeach
        </table>
    </div>

    {{ $orders->links() }}
@endsection

@extends('layout')

@section('body')
    <h1 class="h4">My orders</h1>
    <a class="btn btn-sm btn-outline-secondary mb-3" href="/my-orders/pdf">Download purchase history (PDF)</a>

    <table class="table box">
        <tr>
            <th>Order ID</th>
            <th>Total</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
        @forelse ($orders as $o)
            <tr>
                <td><a class="fw-semibold" href="/order/{{ $o->order_no }}">{{ $o->order_no }}</a></td>
                <td>৳{{ $o->total }}</td>
                <td><span class="badge {{ $o->status === 'paid' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ ucfirst($o->status) }}</span></td>
                <td>{{ $o->created_at->format('d M Y') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4">No orders yet</td>
            </tr>
        @endforelse
    </table>

    {{ $orders->links() }}
@endsection

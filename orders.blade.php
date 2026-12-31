@extends('admin.layout')

@section('content')
    <table class="table box">
        <tr><th>Order ID</th><th>Customer</th><th>Items</th><th>Total</th><th>Status</th></tr>
        @foreach ($orders as $o)
            <tr>
                <td>{{ $o->order_no }}<br><small>{{ $o->created_at->format('d M, h:i A') }}</small></td>
                <td>{{ $o->method === 'cash' ? 'Counter sale' : ($o->customer_name ?? $o->user->name) }}<br><small>{{ $o->phone }} {{ $o->alt_phone }}<br>{{ $o->address }}</small></td>
                <td>
                    @foreach ($o->items as $item)
                        {{ $item->name }} × {{ $item->qty }}<br>
                    @endforeach
                </td>
                <td>৳{{ $o->total }}</td>
                <td>
                    <span class="badge {{ $o->status === 'paid' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ ucfirst($o->status) }}</span>
                    @if ($o->status === 'paid')
                        <br><a target="_blank" href="/order/{{ $o->order_no }}/pdf">Receipt</a>
                    @endif
                </td>
            </tr>
        @endforeach
    </table>
    {{ $orders->links() }}
@endsection

<style>body{font-family:DejaVu Sans;font-size:11px}table{width:100%;border-collapse:collapse;margin-bottom:16px}th,td{border:1px solid #ccc;padding:4px;text-align:left}</style>
<h2>Akij Jute Shop</h2><p>{{ $title }}</p>
<p><b>Total: Tk {{ number_format($orders->sum('total'), 2) }}</b> ({{ $orders->count() }} orders)</p>
@if($products)<table><tr><th>Product</th><th>Sold</th><th>Amount (Tk)</th></tr>
@foreach($products as $p)<tr><td>{{ $p->name }}</td><td>{{ $p->qty }}</td><td>{{ number_format($p->amount, 2) }}</td></tr>@endforeach</table>@endif
<table><tr><th>Order ID</th><th>Date</th><th>Items</th><th>Total (Tk)</th></tr>
@forelse($orders as $o)<tr><td>{{ $o->order_no }}</td><td>{{ $o->created_at->format('d M Y') }}</td>
<td>@foreach($o->items as $i){{ $i->name }} × {{ $i->qty }}<br>@endforeach</td><td>{{ number_format($o->total, 2) }}</td></tr>
@empty<tr><td colspan="4">No paid orders</td></tr>@endforelse</table>

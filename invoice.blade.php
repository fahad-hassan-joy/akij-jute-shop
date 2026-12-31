<style>body{font-family:DejaVu Sans;font-size:11px}@page{margin:14px}table{width:100%;border-collapse:collapse}td{padding:3px 0;border-bottom:1px solid #ddd}.r{text-align:right}.c{text-align:center}</style>
<div class="c"><b style="font-size:15px">Akij Jute Shop</b><br>{{ $order->method === 'cash' ? 'Cash receipt' : 'Invoice' }}</div>
<p>Order ID: {{ $order->order_no }}<br>Date: {{ $order->created_at->format('d M Y, h:i A') }}
@if($order->method !== 'cash')<br>Customer: {{ $order->customer_name ?? $order->user->name }}<br>{{ $order->phone }} {{ $order->alt_phone }}<br>{{ $order->address }}@endif</p>
<table>@foreach($order->items as $i)<tr><td>{{ $i->name }}<br>{{ $i->qty }} × {{ number_format($i->price, 2) }}</td><td class="r">{{ number_format($i->qty * $i->price, 2) }}</td></tr>@endforeach
<tr><td><b>Total (Tk)</b></td><td class="r"><b>{{ number_format($order->total, 2) }}</b></td></tr></table>
<p class="c">Thank you for shopping with us.</p>

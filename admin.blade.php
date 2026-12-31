
 
             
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
       

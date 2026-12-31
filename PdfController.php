<?php
namespace App\Http\Controllers;
use App\Models\{Order, OrderItem};
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PdfController extends Controller {
    public function invoice(Order $order) {
        abort_unless($order->user_id === auth()->id() || auth()->user()->is_admin, 403);
        abort_unless($order->status === 'paid', 404);
        $pdf = Pdf::loadView('pdf.invoice', compact('order'));
        if ($order->method === 'cash') { // 80mm receipt printer
            $pdf->setPaper([0, 0, 226.77, 300 + $order->items->count() * 45]);
        }
        return $pdf->stream($order->order_no.'.pdf');
    }

    public function myPurchases() {
        $orders = Order::with('items')->where('user_id', auth()->id())->where('method', '!=', 'cash')
            ->where('status', 'paid')->latest()->get();
        return Pdf::loadView('pdf.report', ['title' => 'Purchase history: '.auth()->user()->name, 'orders' => $orders, 'products' => null])
            ->download('my-purchases.pdf');
    }

    public function sales(Request $r) {
        $d = $r->validate(['from' => 'required|date', 'to' => 'required|date|after_or_equal:from']);
        $query = Order::where('status', 'paid')->whereDate('created_at', '>=', $d['from'])->whereDate('created_at', '<=', $d['to']);
        $products = OrderItem::whereIn('order_id', (clone $query)->select('id'))
            ->selectRaw('name, sum(qty) as qty, sum(qty * price) as amount')->groupBy('name')->orderByDesc('qty')->get();
        return Pdf::loadView('pdf.report', ['title' => "Sales report: {$d['from']} to {$d['to']}",
            'orders' => $query->with('items')->oldest()->get(), 'products' => $products])->download('sales-report.pdf');
    }
}

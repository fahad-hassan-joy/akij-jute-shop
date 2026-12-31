<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Order extends Model {
    protected $guarded = [];
    public function items() { return $this->hasMany(OrderItem::class); }
    public function user() { return $this->belongsTo(User::class); }

    public static function place(array $cart, array $data): self {
        return DB::transaction(function () use ($cart, $data) {
            $order = self::create($data + ['order_no' => 'AJS-'.date('ymd').'-'.strtoupper(\Str::random(6)), 'total' => 0]);
            foreach ($cart as $id => $qty) {
                $p = Product::findOrFail($id);
                abort_if($p->stock < $qty, 422, "{$p->name}: only {$p->stock} left in stock");
                $order->items()->create(['product_id' => $p->id, 'name' => $p->name, 'price' => $p->price, 'qty' => $qty]);
                $order->total += $p->price * $qty;
            }
            $order->save();
            return $order;
        });
    }

    // Reduce stock once, after payment is confirmed
    public function markPaid(): void {
        DB::transaction(function () {
            $o = self::lockForUpdate()->find($this->id);
            if ($o->status === 'paid') return;
            foreach ($o->items as $i) Product::whereKey($i->product_id)->decrement('stock', $i->qty);
            $o->update(['status' => 'paid']);
        });
    }
}

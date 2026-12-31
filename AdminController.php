<?php
namespace App\Http\Controllers;

use App\Models\{Category, Order, OrderItem, Product};
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $paid = fn () => Order::where('status', 'paid');

        return view('admin.dashboard', [
            'today' => $paid()->whereDate('created_at', today())->sum('total'),
            'month' => $paid()->where('created_at', '>=', now()->startOfMonth())->sum('total'),
            'all' => $paid()->sum('total'),
            'lowStock' => Product::where('stock', '<=', 5)->orderBy('stock')->get(),
            'report' => OrderItem::whereIn('order_id', $paid()->select('id'))
                ->selectRaw('name, sum(qty) as qty, sum(qty * price) as amount')
                ->groupBy('name')->orderByDesc('qty')->get(),
        ]);
    }

    public function products()
    {
        return view('admin.products', ['products' => Product::with('category')->orderBy('name')->get()]);
    }

    public function form(?Product $product = null)
    {
        return view('admin.form', ['product' => $product, 'categories' => Category::orderBy('name')->get()]);
    }

    public function save(Request $request, ?Product $product = null)
    {
        $data = $request->validate([
            'name' => 'required', 'price' => 'required|numeric|min:1', 'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id', 'description' => 'nullable|max:2000',
            'image' => 'nullable|image|max:2048',
        ]);
        unset($data['image']);

        if ($request->hasFile('image')) {
            $name = $request->file('image')->hashName();
            $request->file('image')->move(public_path('products'), $name);
            $data['image'] = $name;
        }

        $product ? $product->update($data) : Product::create($data);

        return redirect('/admin/products')->with('ok', 'Product saved');
    }

    public function categories()
    {
        return view('admin.categories', ['categories' => Category::withCount('products')->orderBy('name')->get()]);
    }

    public function addCategory(Request $request)
    {
        Category::create($request->validate(['name' => 'required|max:50|unique:categories']));

        return back()->with('ok', 'Category added');
    }

    public function deleteCategory(Category $category)
    {
        if ($category->products()->exists()) {
            return back()->withErrors('Move the products to another category first');
        }
        $category->delete();

        return back()->with('ok', 'Category deleted');
    }

    public function posPage()
    {
        return view('admin.pos', ['products' => Product::where('stock', '>', 0)->orderBy('name')->get()]);
    }

    public function pos(Request $request)
    {
        $request->validate(['qty' => 'required|array', 'qty.*' => 'nullable|integer|min:0']);
        $cart = array_filter($request->qty);

        if (!$cart) {
            return back()->withErrors('Please select at least one product');
        }
        $order = Order::place($cart, ['user_id' => auth()->id(), 'method' => 'cash']);
        $order->markPaid();

        return back()->with('receipt', $order->order_no)->with('ok', "Sale complete: {$order->order_no}");
    }

    public function orders()
    {
        return view('admin.orders', ['orders' => Order::with('user', 'items')->latest()->paginate(10)]);
    }
}

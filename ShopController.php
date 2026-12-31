<?php
namespace App\Http\Controllers;

use App\Models\{Category, Order, Product, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Http};

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::orderBy('name');

        if ($request->search) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }
        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        return view('shop', ['products' => $query->get(), 'categories' => Category::orderBy('name')->get()]);
    }

    public function show(Product $product)
    {
        return view('product', ['product' => $product]);
    }

    public function addToCart(Request $request)
    {
        $product = Product::findOrFail($request->id);
        $cart = session('cart', []);
        $qty = ($cart[$product->id] ?? 0) + 1;

        if ($qty > $product->stock) {
            return response()->json(['message' => 'No more stock available'], 422);
        }

        $cart[$product->id] = $qty;
        session(['cart' => $cart]);

        return response()->json(['count' => array_sum($cart)]);
    }

    public function cart()
    {
        $cart = session('cart', []);

        return view('cart', ['cart' => $cart, 'products' => Product::findMany(array_keys($cart))]);
    }

    public function updateCart(Request $request, $id)
    {
        $request->validate(['qty' => 'required|integer|min:0']);
        $cart = session('cart', []);

        if ($request->qty > 0) {
            $cart[$id] = (int) $request->qty;
        } else {
            unset($cart[$id]);
        }
        session(['cart' => $cart]);

        return back();
    }

    public function register(Request $request)
    {
        $data = $request->validate(['name' => 'required', 'email' => 'required|email|unique:users', 'password' => 'required|min:8']);
        Auth::login(User::create($data));
        $request->session()->regenerate();

        return redirect('/');
    }

    public function login(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required']);

        if (!Auth::attempt($data)) {
            return back()->withErrors('Incorrect email or password');
        }
        $request->session()->regenerate();

        return redirect()->intended(Auth::user()->is_admin ? '/admin' : '/');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    private function sslUrl()
    {
        return env('SSLC_SANDBOX', true) ? 'https://sandbox.sslcommerz.com' : 'https://securepay.sslcommerz.com';
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|max:100',
            'phone' => 'required|max:20',
            'alt_phone' => 'nullable|max:20',
            'address' => 'required|max:250',
        ]);
        abort_unless(session('cart'), 422, 'Your cart is empty');

        $order = Order::place(session('cart'), $data + ['user_id' => Auth::id(), 'method' => 'sslcommerz']);

        $response = Http::asForm()->post($this->sslUrl().'/gwprocess/v4/api.php', [
            'store_id' => env('SSLC_STORE_ID'),
            'store_passwd' => env('SSLC_STORE_PASSWORD'),
            'total_amount' => $order->total,
            'currency' => 'BDT',
            'tran_id' => $order->order_no,
            'success_url' => url('/payment/success'),
            'fail_url' => url('/payment/fail'),
            'cancel_url' => url('/payment/cancel'),
            'cus_name' => $data['customer_name'],
            'cus_email' => Auth::user()->email,
            'cus_phone' => $data['phone'],
            'cus_add1' => $data['address'],
            'cus_city' => 'Dhaka',
            'cus_country' => 'Bangladesh',
            'shipping_method' => 'NO',
            'product_name' => 'Jute items',
            'product_category' => 'Jute',
            'product_profile' => 'general',
        ])->json();

        if (($response['status'] ?? '') !== 'SUCCESS') {
            return back()->withErrors('Payment could not start: '.($response['failedreason'] ?? 'please check the API key'));
        }

        return redirect()->away($response['GatewayPageURL']);
    }

    public function callback(Request $request, string $result)
    {
        $order = Order::where('order_no', $request->input('tran_id'))->firstOrFail();

        if ($result === 'success') {
            $check = Http::get($this->sslUrl().'/validator/api/validationserverAPI.php', [
                'val_id' => $request->input('val_id'),
                'store_id' => env('SSLC_STORE_ID'),
                'store_passwd' => env('SSLC_STORE_PASSWORD'),
                'format' => 'json',
            ])->json();

            if (in_array($check['status'] ?? '', ['VALID', 'VALIDATED'])
                && $check['tran_id'] === $order->order_no
                && $check['currency_type'] === 'BDT'
                && abs($check['currency_amount'] - $order->total) < 0.01) {
                $order->markPaid();
            }
        } elseif ($order->status === 'pending') {
            $order->update(['status' => $result === 'cancel' ? 'cancelled' : 'failed']);
        }

        return redirect('/order/'.$order->order_no);
    }

    public function result(Order $order)
    {
        abort_unless($order->user_id === Auth::id() || Auth::user()->is_admin, 403);
        if ($order->status === 'paid') {
            session()->forget('cart');
        }

        return view('result', ['order' => $order]);
    }

    public function myOrders()
    {
        return view('orders', ['orders' => Order::where('user_id', Auth::id())->latest()->paginate(10)]);
    }
}

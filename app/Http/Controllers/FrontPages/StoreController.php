<?php

namespace App\Http\Controllers\FrontPages;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\PaystackService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StoreController extends Controller
{
    protected PaystackService $paystack;

    public function __construct(PaystackService $paystack)
    {
        $this->paystack = $paystack;
    }

    public function index(Request $request): View
    {
        $categories = Product::categories();
        $query = Product::published();

        if ($request->filled('category') && isset($categories[$request->input('category')])) {
            $query->where('category', $request->input('category'));
        }

        $products = $query->orderBy('id')->paginate(12);

        return view('frontpages.store.index', compact('products', 'categories'));
    }

    public function show($slug): View
    {
        $product = Product::published()->with('images')->where('slug', $slug)->firstOrFail();

        $relatedProducts = Product::published()
            ->where('id', '!=', $product->id)
            ->where('category', $product->category)
            ->take(4)
            ->get();

        return view('frontpages.store.show', compact('product', 'relatedProducts'));
    }

    public function cart(): View
    {
        $cartItems = $this->buildCartItems();
        $subtotal = $cartItems->sum('total');

        return view('frontpages.store.cart', compact('cartItems', 'subtotal'));
    }

    public function addToCart(Request $request): RedirectResponse
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $product = Product::published()->findOrFail($request->input('product_id'));
        $quantity = (int) ($request->input('quantity', 1) ?: 1);

        $cart = session('cart', []);
        $cart[$product->id] = ($cart[$product->id] ?? 0) + $quantity;
        session(['cart' => $cart]);

        return redirect()->route('frontpages.cart')->with('success', 'Product added to cart!');
    }

    public function updateCart(Request $request): RedirectResponse
    {
        $cart = session('cart', []);

        foreach ((array) $request->input('quantities', []) as $productId => $quantity) {
            $quantity = (int) $quantity;
            if ($quantity > 0) {
                $cart[$productId] = $quantity;
            } else {
                unset($cart[$productId]);
            }
        }

        session(['cart' => $cart]);

        return redirect()->route('frontpages.cart')->with('success', 'Cart updated.');
    }

    public function removeFromCart(Request $request): RedirectResponse
    {
        $cart = session('cart', []);
        unset($cart[$request->input('product_id')]);
        session(['cart' => $cart]);

        return redirect()->route('frontpages.cart')->with('success', 'Item removed from cart.');
    }
    public function checkout(): View|RedirectResponse
    {
        $cartItems = $this->buildCartItems();

        if ($cartItems->isEmpty()) {
            return redirect()->route('frontpages.products')->with('error', 'Your cart is empty.');
        }

        $subtotal = $cartItems->sum('total');

        return view('frontpages.store.checkout', compact('cartItems', 'subtotal'));
    }

    public function placeOrder(Request $request): RedirectResponse
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('frontpages.products')->with('error', 'Your cart is empty.');
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'address' => 'required|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        $products = Product::published()->whereIn('id', array_keys($cart))->get();
        $subtotal = $products->sum(fn ($p) => $p->display_price * $cart[$p->id]);

        $orderNumber = 'ORD-' . strtoupper(uniqid());
        $reference = 'PAY-' . strtoupper(uniqid());

        $order = DB::transaction(function () use ($validated, $products, $cart, $subtotal, $orderNumber, $reference) {
            $order = Order::create([
                'user_id' => auth()->id(),
                'order_number' => $orderNumber,
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'] ?? null,
                'address' => $validated['address'],
                'city' => $validated['city'] ?? null,
                'state' => $validated['state'] ?? null,
                'country' => 'Nigeria',
                'total_amount' => $subtotal,
                'status' => 'pending',
                'payment_reference' => $reference,
                'payment_method' => 'paystack',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($products as $product) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->display_price,
                    'quantity' => $cart[$product->id],
                    'total' => $product->display_price * $cart[$product->id],
                ]);
            }

            return $order;
        });

        $response = $this->paystack->initializeTransaction([
            'email' => $order->customer_email,
            'amount' => (int) round($subtotal * 100),
            'reference' => $reference,
            'callback_url' => route('frontpages.paystack.callback'),
            'metadata' => ['order_number' => $orderNumber],
        ]);

        if (($response['status'] ?? false) && isset($response['data']['authorization_url'])) {
            return redirect()->away($response['data']['authorization_url']);
        }

        $order->update(['status' => 'failed']);

        return redirect()->route('frontpages.checkout')->with('error', 'Unable to initialize payment. Please try again.');
    }

    public function paystackCallback(Request $request): RedirectResponse
    {
        $reference = $request->query('reference');

        if (!$reference) {
            return redirect()->route('frontpages.products')->with('error', 'Payment reference missing.');
        }

        $order = Order::where('payment_reference', $reference)->first();

        if (!$order) {
            return redirect()->route('frontpages.products')->with('error', 'Order not found.');
        }

        $response = $this->paystack->verifyTransaction($reference);

        if (($response['status'] ?? false) && ($response['data']['status'] ?? '') === 'success') {
            if ($order->status !== 'paid') {
                $order->update(['status' => 'paid', 'paid_at' => now()]);
            }
            session()->forget('cart');

            return redirect()->route('frontpages.order.confirmation', $order->order_number);
        }

        $order->update(['status' => 'failed']);

        return redirect()->route('frontpages.checkout')->with('error', 'Payment was not successful. Please try again.');
    }

    public function confirmation($orderNumber): View
    {
        $order = Order::with('items.product')->where('order_number', $orderNumber)->firstOrFail();

        return view('frontpages.store.confirmation', compact('order'));
    }

    private function buildCartItems()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return collect();
        }

        $products = Product::published()->whereIn('id', array_keys($cart))->get();

        return $products->map(function ($product) use ($cart) {
            $quantity = (int) ($cart[$product->id] ?? 1);

            return (object) [
                'product' => $product,
                'quantity' => $quantity,
                'total' => $product->display_price * $quantity,
            ];
        });
    }
}
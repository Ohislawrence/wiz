@extends('frontpages.layout')

@section('title', 'Shopping Cart - Wiz STEAM Store')
@section('meta_description', 'Review your shopping cart and proceed to secure checkout.')

@section('content')

<section class="pt-28 pb-16 bg-white min-h-screen">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-outfit font-bold text-3xl text-slate-800 mb-8">Your <span class="gradient-text">Cart</span></h1>

        @if(session('success'))
            <div class="bg-wiz-success/10 border-l-4 border-wiz-success text-wiz-success px-4 py-3 rounded-lg mb-6">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-lg mb-6">{{ session('error') }}</div>
        @endif

        @if($cartItems->isEmpty())
            <div class="text-center py-16">
                <div class="w-20 h-20 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-6">
                    <i data-lucide="shopping-cart" class="w-10 h-10 text-slate-400"></i>
                </div>
                <p class="text-slate-500 text-lg mb-6">Your cart is empty.</p>
                <a href="{{ route('frontpages.products') }}" class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-wiz-primary text-white font-semibold hover:shadow-lg transition-all">Continue Shopping</a>
            </div>
        @else
            <form action="{{ route('frontpages.cart.update') }}" method="POST">
                @csrf
                <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden mb-6">
                    <table class="w-full">
                        <thead class="bg-slate-50">
                            <tr class="text-left text-xs font-semibold text-slate-500 uppercase">
                                <th class="px-6 py-3">Product</th>
                                <th class="px-6 py-3">Price</th>
                                <th class="px-6 py-3">Quantity</th>
                                <th class="px-6 py-3">Total</th>
                                <th class="px-6 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($cartItems as $item)
                                <tr>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            @if($item->product->featured_image)
                                                <img src="{{ $item->product->featured_image }}" alt="{{ $item->product->name }}" class="w-14 h-14 rounded-lg object-cover">
                                            @else
                                                <div class="w-14 h-14 rounded-lg bg-slate-100 flex items-center justify-center"><i data-lucide="package" class="w-6 h-6 text-slate-400"></i></div>
                                            @endif
                                            <a href="{{ route('frontpages.products.show', $item->product->slug) }}" class="font-semibold text-slate-800 hover:text-wiz-primary">{{ $item->product->name }}</a>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">₦{{ number_format($item->product->display_price) }}</td>
                                    <td class="px-6 py-4">
                                        <input type="number" name="quantities[{{ $item->product->id }}]" value="{{ $item->quantity }}" min="0" class="w-16 px-2 py-1.5 rounded-lg border border-slate-300 text-center">
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-slate-800">₦{{ number_format($item->total) }}</td>
                                    <td class="px-6 py-4">
                                        <button type="submit" formaction="{{ route('frontpages.cart.remove') }}" name="product_id" value="{{ $item->product->id }}" class="text-red-500 hover:text-red-700 text-sm">Remove</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-6">
                    <a href="{{ route('frontpages.products') }}" class="text-wiz-primary font-semibold">← Continue Shopping</a>
                    <button type="submit" class="px-6 py-2.5 rounded-lg bg-slate-100 text-slate-700 font-semibold hover:bg-slate-200 transition">Update Cart</button>
                </div>
            </form>

            <div class="bg-slate-50 rounded-2xl p-6 border border-slate-100">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-slate-600">Subtotal</span>
                    <span class="font-outfit font-bold text-2xl text-slate-800">₦{{ number_format($subtotal) }}</span>
                </div>
                <a href="{{ route('frontpages.checkout') }}" class="w-full block text-center px-8 py-4 rounded-full bg-wiz-primary text-white font-bold hover:shadow-lg transition-all">Proceed to Checkout</a>
            </div>
        @endif
    </div>
</section>

@endsection

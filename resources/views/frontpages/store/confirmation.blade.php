@extends('frontpages.layout')

@section('title', 'Order Confirmation - Wiz STEAM Store')
@section('meta_description', 'Thank you for your order from Wiz STEAM.')
@section('meta_robots', 'noindex, nofollow')

@section('content')

<section class="pt-28 pb-16 bg-slate-50 min-h-screen">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="w-20 h-20 rounded-full bg-wiz-success/10 flex items-center justify-center mx-auto mb-6">
            <i data-lucide="check" class="w-10 h-10 text-wiz-success"></i>
        </div>
        <h1 class="font-outfit font-bold text-3xl sm:text-4xl text-slate-800 mb-4">Thank You for Your Order!</h1>
        <p class="text-slate-500 mb-6">Your order has been received and payment was successful.</p>

        <div class="bg-white rounded-2xl border border-slate-100 p-6 text-left mb-8">
            <div class="flex justify-between items-center mb-4">
                <span class="text-slate-600 text-sm">Order Number</span>
                <span class="font-bold text-slate-800">{{ $order->order_number }}</span>
            </div>
            <div class="flex justify-between items-center mb-4">
                <span class="text-slate-600 text-sm">Status</span>
                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-wiz-success/10 text-wiz-success">
                    <span class="w-1.5 h-1.5 rounded-full bg-wiz-success"></span>
                    {{ \App\Models\Order::statuses()[$order->status] ?? ucfirst($order->status) }}
                </span>
            </div>
            <div class="flex justify-between items-center mb-4">
                <span class="text-slate-600 text-sm">Total</span>
                <span class="font-bold text-wiz-primary">₦{{ number_format($order->total_amount) }}</span>
            </div>

            <div class="border-t border-slate-100 pt-4">
                <h3 class="font-semibold text-slate-800 mb-3">Items</h3>
                <div class="space-y-2">
                    @foreach($order->items as $item)
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-600">{{ $item->product_name }} × {{ $item->quantity }}</span>
                            <span class="font-semibold text-slate-800">₦{{ number_format($item->total) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <p class="text-slate-500 mb-8">We'll contact you at <strong>{{ $order->customer_email }}</strong> to confirm delivery details.</p>

        <a href="{{ route('frontpages.products') }}" class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-wiz-primary text-white font-semibold hover:shadow-lg transition-all">
            Continue Shopping
        </a>
    </div>
</section>

@endsection

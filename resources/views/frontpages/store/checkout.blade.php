@extends('frontpages.layout')

@section('title', 'Checkout - Wiz STEAM Store')
@section('meta_description', 'Complete your order securely via Paystack.')
@section('meta_robots', 'noindex, nofollow')

@section('content')

<section class="pt-28 pb-16 bg-slate-50 min-h-screen">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-outfit font-bold text-3xl text-slate-800 mb-8">Checkout</h1>

        @if(session('error'))
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-lg mb-6">{{ session('error') }}</div>
        @endif

        <div class="grid lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2">
                <form action="{{ route('frontpages.checkout.place-order') }}" method="POST" class="bg-white rounded-2xl border border-slate-100 p-6 space-y-5">
                    @csrf
                    <h2 class="font-outfit font-bold text-xl text-slate-800 mb-2">Shipping Information</h2>

                    <div>
                        <label for="customer_name" class="block text-sm font-medium text-slate-700 mb-1">Full Name <span class="text-red-500">*</span></label>
                        <input type="text" id="customer_name" name="customer_name" required value="{{ old('customer_name', auth()->user()->name ?? '') }}"
                            class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:border-wiz-primary focus:ring-1 focus:ring-wiz-primary outline-none transition text-sm">
                        @error('customer_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label for="customer_email" class="block text-sm font-medium text-slate-700 mb-1">Email <span class="text-red-500">*</span></label>
                            <input type="email" id="customer_email" name="customer_email" required value="{{ old('customer_email', auth()->user()->email ?? '') }}"
                                class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:border-wiz-primary focus:ring-1 focus:ring-wiz-primary outline-none transition text-sm">
                            @error('customer_email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="customer_phone" class="block text-sm font-medium text-slate-700 mb-1">Phone</label>
                            <input type="text" id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}"
                                class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:border-wiz-primary focus:ring-1 focus:ring-wiz-primary outline-none transition text-sm">
                            @error('customer_phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="address" class="block text-sm font-medium text-slate-700 mb-1">Delivery Address <span class="text-red-500">*</span></label>
                        <textarea id="address" name="address" rows="3" required
                            class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:border-wiz-primary focus:ring-1 focus:ring-wiz-primary outline-none transition text-sm">{{ old('address') }}</textarea>
                        @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label for="city" class="block text-sm font-medium text-slate-700 mb-1">City</label>
                            <input type="text" id="city" name="city" value="{{ old('city') }}"
                                class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:border-wiz-primary focus:ring-1 focus:ring-wiz-primary outline-none transition text-sm">
                        </div>
                        <div>
                            <label for="state" class="block text-sm font-medium text-slate-700 mb-1">State</label>
                            <input type="text" id="state" name="state" value="{{ old('state') }}"
                                class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:border-wiz-primary focus:ring-1 focus:ring-wiz-primary outline-none transition text-sm">
                        </div>
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-slate-700 mb-1">Order Notes (optional)</label>
                        <textarea id="notes" name="notes" rows="2"
                            class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:border-wiz-primary focus:ring-1 focus:ring-wiz-primary outline-none transition text-sm">{{ old('notes') }}</textarea>
                    </div>
                    <button type="submit" class="w-full px-8 py-4 rounded-full bg-wiz-primary text-white font-bold text-lg hover:shadow-lg transition-all flex items-center justify-center gap-2">
                        <i data-lucide="lock" class="w-5 h-5"></i>
                        Pay ₦{{ number_format($subtotal) }} with Paystack
                    </button>
                </form>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-slate-100 p-6 sticky top-24">
                    <h2 class="font-outfit font-bold text-lg text-slate-800 mb-4">Order Summary</h2>
                    <div class="space-y-3 mb-4">
                        @foreach($cartItems as $item)
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-600">{{ $item->product->name }} × {{ $item->quantity }}</span>
                                <span class="font-semibold text-slate-800">₦{{ number_format($item->total) }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="border-t border-slate-100 pt-4 flex justify-between">
                        <span class="font-semibold text-slate-800">Total</span>
                        <span class="font-outfit font-bold text-xl text-wiz-primary">₦{{ number_format($subtotal) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

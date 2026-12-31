<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Order {{ $order->order_number }}</h2>
            <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-600 hover:text-gray-900 bg-white px-4 py-2 rounded-lg border border-gray-200 hover:border-gray-300 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to Orders
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 px-4 py-3 rounded-lg mb-6 flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div class="bg-white rounded-lg border border-gray-200 p-6">
                    <h3 class="font-semibold text-gray-800 mb-4">Customer Details</h3>
                    <dl class="space-y-2 text-sm">
                        <div class="flex justify-between"><dt class="text-gray-500">Name</dt><dd class="text-gray-900 font-medium">{{ $order->customer_name }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Email</dt><dd class="text-gray-900">{{ $order->customer_email }}</dd></div>
                        @if($order->customer_phone)<div class="flex justify-between"><dt class="text-gray-500">Phone</dt><dd class="text-gray-900">{{ $order->customer_phone }}</dd></div>@endif
                        <div class="flex justify-between"><dt class="text-gray-500">Address</dt><dd class="text-gray-900 text-right">{{ $order->address }}{{ $order->city ? ', ' . $order->city : '' }}{{ $order->state ? ', ' . $order->state : '' }}</dd></div>
                    </dl>
                </div>

                <div class="bg-white rounded-lg border border-gray-200 p-6">
                    <h3 class="font-semibold text-gray-800 mb-4">Order Details</h3>
                    <dl class="space-y-2 text-sm">
                        <div class="flex justify-between"><dt class="text-gray-500">Total</dt><dd class="text-gray-900 font-bold">₦{{ number_format($order->total_amount) }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Payment Reference</dt><dd class="text-gray-900">{{ $order->payment_reference ?? '—' }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Method</dt><dd class="text-gray-900">{{ ucfirst($order->payment_method) }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-500">Placed</dt><dd class="text-gray-900">{{ $order->created_at->format('M d, Y H:i') }}</dd></div>
                        @if($order->notes)<div class="flex justify-between"><dt class="text-gray-500">Notes</dt><dd class="text-gray-900 text-right">{{ $order->notes }}</dd></div>@endif
                    </dl>

                    <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="mt-4 flex items-center gap-2">
                        @csrf
                        <select name="status" class="flex-1 px-3 py-2 rounded-lg border border-gray-300 text-sm">
                            @foreach(\App\Models\Order::statuses() as $key => $label)
                                <option value="{{ $key }}" {{ $order->status == $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition">Update Status</button>
                    </form>
                </div>
            </div>

            <div class="bg-white rounded-lg border border-gray-200 p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Items</h3>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Product</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Price</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Qty</th>
                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($order->items as $item)
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ $item->product_name }}</td>
                                <td class="px-4 py-3 text-sm text-gray-600">₦{{ number_format($item->price) }}</td>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $item->quantity }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900 font-semibold">₦{{ number_format($item->total) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

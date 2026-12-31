@extends('frontpages.layout')

@section('title', $product->name . ' - Wiz STEAM Store')
@section('meta_description', Str::limit(strip_tags($product->description ?? ''), 160) ?: 'Shop ' . $product->name . ' from Wiz STEAM.')
@section('meta_keywords', $product->name . ', STEAM product, robotics kit, Wiz STEAM store, Nigeria')
@section('og_title', $product->name)
@section('og_description', Str::limit(strip_tags($product->description ?? ''), 200))
@if($product->featured_image)
    @section('og_image', $product->featured_image)
@endif

@push('structured-data')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@type": "Product",
    "name": "{{ $product->name }}",
    "description": "{{ Str::limit(strip_tags($product->description ?? ''), 300) }}",
    "image": @if($product->featured_image)"{{ $product->featured_image }}"@else"{{ asset('images/logo/og-image.png') }}"@endif,
    "sku": "{{ $product->sku ?? $product->slug }}",
    "brand": { "@type": "Brand", "name": "Wiz STEAM" },
    "offers": {
        "@type": "Offer",
        "url": "{{ route('frontpages.products.show', $product->slug) }}",
        "priceCurrency": "NGN",
        "price": "{{ $product->display_price }}",
        "availability": "{{ $product->stock > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock' }}"
    }
}
</script>
@endpush

@section('content')

<section class="pt-28 pb-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('frontpages.products') }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-wiz-primary text-sm font-medium mb-8 transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Back to Store
        </a>

        <div class="grid lg:grid-cols-2 gap-12">
            <div class="scroll-reveal">
                <div class="aspect-square rounded-2xl overflow-hidden bg-slate-100 border border-slate-100">
                    @if($product->featured_image)
                        <img src="{{ $product->featured_image }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-300">
                            <i data-lucide="package" class="w-24 h-24"></i>
                        </div>
                    @endif
                </div>
                @if($product->images->count())
                    <div class="grid grid-cols-4 gap-3 mt-4">
                        @foreach($product->images as $image)
                            <div class="aspect-square rounded-lg overflow-hidden bg-slate-100">
                                <img src="{{ $image->url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="scroll-reveal">
                <span class="inline-block px-3 py-1 rounded-full bg-wiz-primary/10 text-wiz-primary text-xs font-semibold mb-3">{{ \App\Models\Product::categories()[$product->category] ?? $product->category }}</span>
                <h1 class="font-outfit font-bold text-3xl sm:text-4xl text-slate-800 mb-4">{{ $product->name }}</h1>

                <div class="flex items-center gap-3 mb-6">
                    @if($product->has_discount)
                        <span class="text-slate-400 line-through text-xl">₦{{ number_format($product->price) }}</span>
                    @endif
                    <span class="font-outfit font-bold text-3xl text-wiz-primary">₦{{ number_format($product->display_price) }}</span>
                </div>

                <div class="prose prose-slate max-w-none mb-8">
                    <div class="text-slate-600 leading-relaxed whitespace-pre-line">{{ $product->description }}</div>
                </div>

                @if($product->stock > 0)
                    <form action="{{ route('frontpages.cart.add') }}" method="POST" class="flex items-center gap-4 mb-8">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-20 px-3 py-3 rounded-lg border border-slate-300 text-center">
                        <button type="submit" class="flex-1 sm:flex-none px-8 py-3 rounded-full bg-wiz-primary text-white font-semibold hover:shadow-lg transition-all duration-300 flex items-center justify-center gap-2">
                            <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                            Add to Cart
                        </button>
                    </form>
                @else
                    <p class="text-wiz-accent font-semibold mb-8">Out of Stock</p>
                @endif

                <div class="border-t border-slate-100 pt-6">
                    <p class="text-slate-500 text-sm">
                        <i data-lucide="shield-check" class="w-4 h-4 text-wiz-success inline"></i>
                        Secure checkout via Paystack
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@if($relatedProducts->count())
<section class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="font-outfit font-bold text-2xl text-slate-800 mb-8">Related <span class="gradient-text">Products</span></h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($relatedProducts as $related)
                <a href="{{ route('frontpages.products.show', $related->slug) }}" class="scroll-reveal group bg-white rounded-2xl overflow-hidden border border-slate-100 hover:shadow-xl transition-all duration-300">
                    <div class="aspect-square bg-slate-100 relative overflow-hidden">
                        @if($related->featured_image)
                            <img src="{{ $related->featured_image }}" alt="{{ $related->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="absolute inset-0 flex items-center justify-center text-slate-300">
                                <i data-lucide="package" class="w-12 h-12"></i>
                            </div>
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-outfit font-bold text-slate-800 group-hover:text-wiz-primary transition-colors line-clamp-1">{{ $related->name }}</h3>
                        <span class="font-outfit font-bold text-wiz-primary text-sm">₦{{ number_format($related->display_price) }}</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection

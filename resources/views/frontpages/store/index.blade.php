@extends('frontpages.layout')

@section('title', 'Store - Wiz STEAM | Robotics Kits & Educational Resources')
@section('meta_description', 'Shop Wiz STEAM products: Chim:bit robotics kits, STEAM activity books, teacher guides, and curriculum resources for K-12 education.')
@section('meta_keywords', 'STEAM store, robotics kits Nigeria, activity books, teacher guide, curriculum resources, buy STEAM products')
@section('og_title', 'Wiz STEAM Store - Robotics Kits & Educational Resources')
@section('og_description', 'Shop robotics kits and educational STEAM resources for K-12 students and teachers.')

@section('content')

<!-- Hero -->
<section class="relative pt-32 pb-20 mesh-bg overflow-hidden">
    <div class="hero-blob w-96 h-96 bg-wiz-primary/20 top-0 -right-20"></div>
    <div class="hero-blob w-80 h-80 bg-wiz-secondary/20 bottom-0 left-20 animation-delay-2000"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white/90 text-sm font-medium mb-6">
                <span class="w-2 h-2 rounded-full bg-wiz-success animate-pulse"></span>
                Store
            </div>
            <h1 class="font-outfit font-bold text-4xl sm:text-5xl lg:text-6xl text-white leading-tight mb-6">Shop <span class="gradient-text">STEAM</span> Products</h1>
            <p class="text-white/70 text-lg">Robotics kits, activity books, and curriculum resources for the next generation of innovators.</p>
        </div>
    </div>
</section>

<!-- Store -->
<section class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap gap-2 mb-10 scroll-reveal">
            <a href="{{ route('frontpages.products') }}" class="px-4 py-2 rounded-full text-sm font-medium {{ !request('category') ? 'bg-wiz-primary text-white' : 'bg-white text-slate-600 border border-slate-200' }}">All</a>
            @foreach($categories as $key => $label)
                <a href="{{ route('frontpages.products', ['category' => $key]) }}" class="px-4 py-2 rounded-full text-sm font-medium {{ request('category') == $key ? 'bg-wiz-primary text-white' : 'bg-white text-slate-600 border border-slate-200' }}">{{ $label }}</a>
            @endforeach
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($products as $product)
                <a href="{{ route('frontpages.products.show', $product->slug) }}" class="scroll-reveal group bg-white rounded-2xl overflow-hidden border border-slate-100 hover:shadow-xl transition-all duration-300">
                    <div class="aspect-square bg-slate-100 relative overflow-hidden">
                        @if($product->featured_image)
                            <img src="{{ $product->featured_image }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="absolute inset-0 flex items-center justify-center text-slate-300">
                                <i data-lucide="package" class="w-16 h-16"></i>
                            </div>
                        @endif
                        @if($product->has_discount)
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-wiz-accent text-white text-xs font-semibold">Sale</span>
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-outfit font-bold text-slate-800 group-hover:text-wiz-primary transition-colors line-clamp-2">{{ $product->name }}</h3>
                        <p class="text-slate-500 text-xs mb-3">{{ \App\Models\Product::categories()[$product->category] ?? $product->category }}</p>
                        <div class="flex items-center justify-between">
                            <div>
                                @if($product->has_discount)
                                    <span class="text-slate-400 line-through text-sm">₦{{ number_format($product->price) }}</span>
                                @endif
                                <span class="font-outfit font-bold text-wiz-primary">₦{{ number_format($product->display_price) }}</span>
                            </div>
                            <span class="text-wiz-primary font-semibold text-sm">View</span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-4 text-center py-16 text-slate-500">No products found.</div>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $products->links() }}
        </div>
    </div>
</section>

@endsection

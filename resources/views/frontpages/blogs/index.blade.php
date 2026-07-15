@extends('frontpages.layout')

@section('title', 'Blog - Wiz STEAM | STEAM Education Insights & Tips for Teachers & Parents')

@section('meta_description', 'Explore the Wiz STEAM blog for expert insights on STEAM education, robotics for kids, coding tips, teacher training strategies, and 21st-century skills development in Nigeria.')

@section('meta_keywords', 'STEAM education blog, robotics blog Nigeria, coding for children, teacher training tips, Wiz STEAM blog, education articles Nigeria, 21st century skills')

@section('og_title', 'Wiz STEAM Blog - STEAM Education Insights & Tips')
@section('og_description', 'Expert insights on STEAM education, robotics for kids, coding tips, teacher training strategies, and 21st-century skills development in Nigeria.')

@push('structured-data')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@type": "CollectionPage",
    "@id": "{{ route('frontpages.blogs.index') }}#collection",
    "headline": "Wiz STEAM Blog - STEAM Education Insights & Tips",
    "description": "Expert insights on STEAM education, robotics for kids, coding tips, teacher training strategies, and 21st-century skills development in Nigeria.",
    "url": "{{ route('frontpages.blogs.index') }}",
    "about": { "@type": "Thing", "name": "STEAM Education" },
    "publisher": { "@type": "Organization", "name": "Wiz STEAM" }
}
</script>
@endpush

@section('content')

<!-- Hero Section -->
<section class="relative pt-32 pb-20 mesh-bg overflow-hidden">
    <!-- Background Blobs -->
    <div class="hero-blob w-96 h-96 bg-wiz-primary/20 top-0 -left-20"></div>
    <div class="hero-blob w-80 h-80 bg-wiz-secondary/20 top-20 right-10 animation-delay-2000"></div>
    <div class="hero-blob w-72 h-72 bg-wiz-accent/20 bottom-0 left-1/3 animation-delay-4000"></div>
    
    <!-- Grid Pattern -->
    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.03\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-50"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center max-w-4xl mx-auto">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white/90 text-sm font-medium mb-6">
                <span class="w-2 h-2 rounded-full bg-wiz-success animate-pulse"></span>
                Our Blog
            </div>
            
            <h1 class="font-outfit font-bold text-4xl sm:text-5xl lg:text-6xl text-white leading-tight mb-6">
                Insights on <span class="gradient-text">STEAM</span> <span class="gradient-text">Education</span>
            </h1>
            
            <p class="text-slate-300 text-lg sm:text-xl leading-relaxed max-w-3xl mx-auto">
                Stay updated with the latest trends, tips, and stories from the world of STEAM education, robotics, coding, and innovation.
            </p>
        </div>
    </div>
</section>

@if($blogs->count() > 0)
    <!-- Category Filter -->
    <section class="py-8 bg-white border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center gap-3 scroll-reveal">
            <span class="text-slate-500 text-sm font-medium mr-2">Filter by:</span>
            <button class="category-filter px-5 py-2 rounded-full bg-wiz-primary text-white text-sm font-medium transition-all" data-category="all">All</button>
            @foreach($categories as $key => $label)
                <button class="category-filter px-5 py-2 rounded-full bg-slate-100 text-slate-600 text-sm font-medium hover:bg-slate-200 transition-all" data-category="{{ $key }}">{{ $label }}</button>
            @endforeach
        </div>
    </div>
</section>

<!-- Blog Grid -->
<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8" id="blog-grid">
            
            @forelse($blogs as $blog)
                <article class="blog-card scroll-reveal bg-white rounded-2xl overflow-hidden border border-slate-100 hover:shadow-xl transition-all duration-300 group" data-category="{{ $blog->category ?? 'uncategorized' }}">
                    <a href="{{ route('frontpages.blogs.show', $blog->slug) }}">
                        <div class="h-48 bg-gradient-to-br from-wiz-primary to-wiz-secondary relative overflow-hidden">
                            @if($blog->featured_image)
                                <img src="{{ $blog->featured_image }}" alt="{{ $blog->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'20\' height=\'20\' viewBox=\'0 0 20 20\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.1\' fill-rule=\'evenodd\'%3E%3Ccircle cx=\'3\' cy=\'3\' r=\'3\'/%3E%3Ccircle cx=\'13\' cy=\'13\' r=\'3\'/%3E%3C/g%3E%3C/svg%3E')]"></div>
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <div class="w-16 h-16 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                        <i data-lucide="flask-conical" class="w-8 h-8 text-white"></i>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="p-6">
                            <div class="flex items-center gap-3 mb-3 flex-wrap">
                                @if($blog->category)
                                    <span class="px-3 py-1 rounded-full bg-wiz-primary/10 text-wiz-primary text-xs font-medium">{{ $categories[$blog->category] ?? $blog->category }}</span>
                                @endif
                                <span class="text-slate-400 text-xs flex items-center gap-1">
                                    <i data-lucide="clock" class="w-3 h-3"></i>
                                    {{ $blog->published_at->diffForHumans() }}
                                </span>
                            </div>
                            <h3 class="font-outfit font-bold text-xl text-slate-800 mb-3 group-hover:text-wiz-primary transition-colors line-clamp-2">
                                {{ $blog->title }}
                            </h3>
                            <p class="text-slate-500 text-sm leading-relaxed mb-4 line-clamp-3">
                                {{ $blog->excerpt ?: strip_tags($blog->content) }}
                            </p>
                            <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                                <span class="text-slate-400 text-xs">{{ $blog->published_at->format('M d, Y') }}</span>
                                <span class="flex items-center gap-1 text-wiz-primary text-sm font-medium group-hover:gap-2 transition-all">
                                    Read <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                </span>
                            </div>
                        </div>
                    </a>
                </article>
            @empty
                <div class="col-span-3 text-center py-16">
                    <div class="text-6xl mb-4">📝</div>
                    <h3 class="font-outfit font-bold text-xl text-slate-800">No more blog posts</h3>
                    <p class="text-slate-500 mt-2">Check back later for new content!</p>
                </div>
            @endforelse

        </div>

        @if($blogs->hasPages())
            <div class="mt-12">
                {{ $blogs->links() }}
            </div>
        @endif
    </div>
</section>
@else
<section class="py-32 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="text-6xl mb-4">📝</div>
        <h2 class="font-outfit font-bold text-3xl text-slate-800 mb-4">No Blog Posts Yet</h2>
        <p class="text-slate-500 max-w-md mx-auto">Check back later for new content from our team.</p>
    </div>
</section>
@endif

<!-- Newsletter -->
<section class="py-24 relative overflow-hidden">
    <div class="absolute inset-0 gradient-bg animate-gradient"></div>
    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.05\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 scroll-reveal">
        <div class="w-20 h-20 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center mx-auto mb-8">
            <i data-lucide="mail" class="w-10 h-10 text-white"></i>
        </div>
        <h2 class="font-outfit font-bold text-3xl sm:text-4xl text-white mb-4">Stay in the Loop</h2>
        <p class="text-white/80 text-lg mb-8 max-w-2xl mx-auto">
            Subscribe to our newsletter for the latest STEAM education insights, program updates, and exclusive resources.
        </p>
        
        <form class="flex flex-col sm:flex-row gap-4 max-w-lg mx-auto">
            <input type="email" placeholder="Enter your email address" 
                class="flex-1 px-6 py-4 rounded-full bg-white/10 backdrop-blur-sm border border-white/30 text-white placeholder-white/60 outline-none focus:bg-white/20 transition-all">
            <button type="submit" class="px-8 py-4 rounded-full bg-white text-wiz-primary font-bold hover:shadow-xl hover:scale-105 transition-all duration-300 flex items-center justify-center gap-2">
                Subscribe
                <i data-lucide="send" class="w-5 h-5"></i>
            </button>
        </form>
    </div>
</section>

@endsection

@push('scripts')
<script>
    // Re-initialize icons
    lucide.createIcons();

    // Hero entrance animation
    gsap.from('.mesh-bg h1', {
        opacity: 0,
        y: 50,
        duration: 1,
        ease: 'power3.out',
        delay: 0.2
    });

    gsap.from('.mesh-bg p', {
        opacity: 0,
        y: 30,
        duration: 1,
        ease: 'power3.out',
        delay: 0.4
    });

    // Category filter functionality
    document.querySelectorAll('.category-filter').forEach(button => {
        button.addEventListener('click', function() {
            const category = this.dataset.category;
            
            // Update button styles
            document.querySelectorAll('.category-filter').forEach(btn => {
                btn.classList.remove('bg-wiz-primary', 'text-white');
                btn.classList.add('bg-slate-100', 'text-slate-600');
            });
            this.classList.remove('bg-slate-100', 'text-slate-600');
            this.classList.add('bg-wiz-primary', 'text-white');
            
            // Filter cards
            document.querySelectorAll('.blog-card').forEach(card => {
                // Kill any ongoing GSAP animations on this card
                gsap.killTweensOf(card);
                
                const matches = category === 'all' || card.dataset.category === category;
                
                // Reset display before animating
                card.style.display = '';
                gsap.set(card, { clearProps: 'all' }); // clear any previous inline styles
                
                if (matches) {
                    gsap.fromTo(card, 
                        { opacity: 0, scale: 0.95 },
                        { opacity: 1, scale: 1, duration: 0.3, ease: 'power2.out', clearProps: 'scale' }
                    );
                } else {
                    gsap.to(card, { 
                        opacity: 0, 
                        duration: 0.2,
                        onComplete: () => { card.style.display = 'none'; }
                    });
                }
            });
            
            if (typeof ScrollTrigger !== 'undefined') {
                ScrollTrigger.refresh();
            }
        });
    });
</script>
@endpush
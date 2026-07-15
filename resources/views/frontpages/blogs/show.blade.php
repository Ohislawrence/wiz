@extends('frontpages.layout')

@section('title', $blog->title . ' | Wiz STEAM Blog - STEAM Education in Nigeria')

@section('meta_description', Str::limit(strip_tags($blog->excerpt ?? $blog->content ?? 'Read about STEAM education tips, robotics, coding for kids, and teacher training from Wiz STEAM.'), 160))

@section('meta_keywords', 'STEAM education, robotics for kids, coding for children, ' . $blog->title . ', Wiz STEAM, education Nigeria, teacher training, 21st century skills')

@section('og_type', 'article')
@section('og_title', $blog->title . ' | Wiz STEAM Blog')
@section('og_description', Str::limit(strip_tags($blog->excerpt ?? $blog->content ?? ''), 160))
@if($blog->featured_image)
    @section('og_image', $blog->featured_image)
@endif
@section('twitter_card', 'summary_large_image')
@section('canonical_url', route('frontpages.blogs.show', $blog->slug))

@push('structured-data')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@type": "Article",
    "@id": "{{ route('frontpages.blogs.show', $blog->slug) }}#article",
    "headline": "{{ $blog->title }}",
    "description": "{{ Str::limit(strip_tags($blog->excerpt ?? $blog->content ?? ''), 160) }}",
    "image": "{{ $blog->featured_image ?? asset('images/logo/og-image.png') }}",
    "author": {
        "@type": "Person",
        "name": "{{ $blog->author->name ?? 'Wiz STEAM' }}"
    },
    "publisher": {
        "@type": "Organization",
        "name": "Wiz STEAM",
        "logo": {
            "@type": "ImageObject",
            "url": "{{ asset('images/logo/favicon.png') }}"
        }
    },
    "datePublished": "{{ $blog->published_at->toIso8601String() }}",
    "dateModified": "{{ ($blog->updated_at ?? $blog->published_at)->toIso8601String() }}",
    "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": "{{ route('frontpages.blogs.show', $blog->slug) }}"
    },
    "wordCount": "{{ str_word_count(strip_tags($blog->content ?? '')) }}",
    "inLanguage": "en",
    "isAccessibleForFree": "True"
}
</script>

<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "@id": "{{ route('frontpages.blogs.show', $blog->slug) }}#breadcrumb",
    "itemListElement": [
        {
            "@type": "ListItem",
            "position": 1,
            "name": "Home",
            "item": "{{ route('frontpages.home') }}"
        },
        {
            "@type": "ListItem",
            "position": 2,
            "name": "Blog",
            "item": "{{ route('frontpages.blogs.index') }}"
        },
        {
            "@type": "ListItem",
            "position": 3,
            "name": "{{ $blog->title }}",
            "item": "{{ route('frontpages.blogs.show', $blog->slug) }}"
        }
    ]
}
</script>
@endpush

@section('content')

<!-- Article Header -->
<section class="relative pt-32 pb-16 mesh-bg overflow-hidden">
    <div class="hero-blob w-96 h-96 bg-wiz-primary/20 top-0 -left-20"></div>
    <div class="hero-blob w-80 h-80 bg-wiz-secondary/20 top-20 right-10 animation-delay-2000"></div>
    
    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.03\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-50"></div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="scroll-reveal">
            <a href="{{ route('frontpages.blogs.index') }}" class="inline-flex items-center gap-2 text-white/70 hover:text-white text-sm mb-6 transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Back to Blog
            </a>
            
            <div class="flex items-center gap-3 mb-4">
                <span class="px-3 py-1 rounded-full bg-white/20 text-white text-xs font-medium backdrop-blur-sm">{{ \App\Models\Blog::categories()[$blog->category] ?? 'STEAM Education' }}</span>
                <span class="text-white/60 text-sm flex items-center gap-1">
                    <i data-lucide="calendar" class="w-4 h-4"></i>
                    {{ $blog->published_at->format('F d, Y') }}
                </span>
                <span class="text-white/60 text-sm flex items-center gap-1">
                    <i data-lucide="clock" class="w-4 h-4"></i>
                    {{ $blog->published_at->diffForHumans() }}
                </span>
            </div>
            
            <h1 class="font-outfit font-bold text-3xl sm:text-4xl lg:text-5xl text-white leading-tight mb-6">
                {{ $blog->title }}
            </h1>
            
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-wiz-primary to-wiz-secondary flex items-center justify-center text-white font-bold">{{ substr($blog->author->name, 0, 1) }}</div>
                <div>
                    <p class="text-white font-medium">{{ $blog->author->name }}</p>
                    <p class="text-white/60 text-sm">Author</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Article Content -->
<section class="py-16 bg-white">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="scroll-reveal prose prose-lg max-w-none">
            @if($blog->featured_image)
                <div class="h-64 sm:h-80 rounded-2xl mb-10 overflow-hidden">
                    <img src="{{ $blog->featured_image }}" alt="{{ $blog->title }}" class="w-full h-full object-cover">
                </div>
            @else
                <div class="h-64 sm:h-80 rounded-2xl bg-gradient-to-br from-wiz-primary to-wiz-secondary mb-10 flex items-center justify-center relative overflow-hidden">
                    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'20\' height=\'20\' viewBox=\'0 0 20 20\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.1\' fill-rule=\'evenodd\'%3E%3Ccircle cx=\'3\' cy=\'3\' r=\'3\'/%3E%3Ccircle cx=\'13\' cy=\'13\' r=\'3\'/%3E%3C/g%3E%3C/svg%3E')]"></div>
                    <div class="relative text-center text-white">
                        <i data-lucide="lightbulb" class="w-16 h-16 mx-auto mb-4"></i>
                        <p class="font-outfit font-bold text-xl">{{ $blog->title }}</p>
                    </div>
                </div>
            @endif

            @if($blog->excerpt)
                <p class="text-slate-600 leading-relaxed mb-8 text-lg italic border-l-4 border-wiz-primary pl-4">
                    {{ $blog->excerpt }}
                </p>
            @endif

            {!! $blog->content !!}
        </div>

        <!-- Share -->
        <div class="mt-12 pt-8 border-t border-slate-100 scroll-reveal">
            <p class="text-slate-500 font-medium mb-4">Share this article:</p>
            <div class="flex gap-3">
                <button class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 hover:bg-wiz-primary hover:text-white transition-all">
                    <i data-lucide="twitter" class="w-5 h-5"></i>
                </button>
                <button class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 hover:bg-blue-600 hover:text-white transition-all">
                    <i data-lucide="facebook" class="w-5 h-5"></i>
                </button>
                <button class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 hover:bg-green-500 hover:text-white transition-all">
                    <i data-lucide="share-2" class="w-5 h-5"></i>
                </button>
                <button class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 hover:bg-slate-800 hover:text-white transition-all">
                    <i data-lucide="link" class="w-5 h-5"></i>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Related Posts -->
<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="font-outfit font-bold text-2xl text-slate-800 mb-8 scroll-reveal">Related Articles</h2>
        
        <div class="grid md:grid-cols-3 gap-8">
            @forelse($relatedBlogs as $related)
                <a href="{{ route('frontpages.blogs.show', $related->slug) }}" class="scroll-reveal bg-white rounded-2xl overflow-hidden border border-slate-100 hover:shadow-lg transition-all duration-300 group">
                    <div class="h-40 bg-gradient-to-br from-wiz-primary to-wiz-secondary relative overflow-hidden">
                        @if($related->featured_image)
                            <img src="{{ $related->featured_image }}" alt="{{ $related->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="w-12 h-12 rounded-lg bg-white/20 flex items-center justify-center">
                                    <i data-lucide="flask-conical" class="w-6 h-6 text-white"></i>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="p-5">
                        <span class="text-wiz-primary text-xs font-medium">{{ $related->published_at->format('M d, Y') }}</span>
                        <h3 class="font-outfit font-bold text-lg text-slate-800 mt-2 group-hover:text-wiz-primary transition-colors line-clamp-2">{{ $related->title }}</h3>
                    </div>
                </a>
            @empty
                <div class="col-span-3 text-center py-8 text-slate-500">
                    No related articles found.
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-24 relative overflow-hidden">
    <div class="absolute inset-0 gradient-bg animate-gradient"></div>
    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.05\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 scroll-reveal">
        <h2 class="font-outfit font-bold text-3xl sm:text-4xl text-white mb-6">Ready to Bring STEAM to Your School?</h2>
        <p class="text-white/80 text-lg mb-10">Let's discuss how Wiz STEAM can transform your students' learning experience.</p>
        <a href="{{ route('frontpages.contact') }}" class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-white text-wiz-primary font-bold text-lg hover:shadow-xl hover:scale-105 transition-all duration-300">
            Get in Touch
            <i data-lucide="arrow-right" class="w-5 h-5"></i>
        </a>
    </div>
</section>

@endsection

@push('scripts')
<script>
    lucide.createIcons();
    
    gsap.from('.mesh-bg h1', {
        opacity: 0,
        y: 50,
        duration: 1,
        ease: 'power3.out',
        delay: 0.2
    });
</script>
@endpush
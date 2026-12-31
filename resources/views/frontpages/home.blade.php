@extends('frontpages.layout')

@section('title', 'Wiz STEAM - Nurturing 21st Century Skills in Young Minds | STEAM Education Nigeria')

@section('meta_description', 'Wiz STEAM provides cutting-edge STEAM Education training, robotics programs, coding classes, and innovative products for K-12 teachers and students across Nigeria. Transform your school with our certified programs.')

@section('meta_keywords', 'STEAM education Nigeria, Wiz STEAM, robotics for kids Nigeria, coding for children, teacher training Nigeria, K-12 STEM education, 21st century skills, educational technology, smart start STEAM, chimbit robotics')

@section('og_title', 'Wiz STEAM - Nurturing 21st Century Skills in Young Minds')
@section('og_description', 'Cutting-edge STEAM Education training and products for K-12 teachers and students across Nigeria. Robotics, coding, AI, and 21st-century skills development.')

@push('structured-data')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@type": "WebPage",
    "@id": "{{ route('frontpages.home') }}#webpage",
    "url": "{{ route('frontpages.home') }}",
    "name": "Wiz STEAM - Home",
    "description": "Wiz STEAM provides cutting-edge STEAM Education training and products for K-12 teachers and students across Nigeria.",
    "about": { "@type": "Thing", "name": "STEAM Education" },
    "publisher": { "@id": "{{ url('/') }}#organization" },
    "breadcrumb": {
        "@type": "BreadcrumbList",
        "itemListElement": [
            { "@type": "ListItem", "position": 1, "name": "Home", "item": "{{ route('frontpages.home') }}" }
        ]
    },
    "mainEntity": {
        "@type": "ItemList",
        "itemListElement": [
            { "@type": "ListItem", "position": 1, "name": "Smart Start - School Partnership Program" },
            { "@type": "ListItem", "position": 2, "name": "STEAM Now - Holiday Camp" },
            { "@type": "ListItem", "position": 3, "name": "Teacher Training Program" }
        ]
    }
}
</script>
@endpush

@section('content')

<!-- Hero Section -->
<section class="relative min-h-screen flex items-center overflow-hidden pt-20" id="hero-section">
    <!-- Sliding Background Images -->
    <div class="absolute inset-0" id="hero-slider">
        @if($heroBackgroundImage)
            <div class="absolute inset-0 hero-slide active" style="background-image: url('{{ asset('storage/' . $heroBackgroundImage) }}'); background-size: cover; background-position: center; background-repeat: no-repeat;">
                <!-- Dark overlay for readability -->
                <div class="absolute inset-0 bg-black/50"></div>
            </div>
        @else
            @foreach(['image1.JPG', 'image2.JPG', 'image4.jpg'] as $index => $heroImage)
                @if(file_exists(public_path('images/others/' . $heroImage)))
                    <div class="absolute inset-0 hero-slide {{ $index === 0 ? 'active' : '' }}" data-index="{{ $index }}" style="background-image: url('{{ asset('images/others/' . $heroImage) }}'); background-size: cover; background-position: center; background-repeat: no-repeat;">
                        <!-- Dark overlay for readability -->
                        <div class="absolute inset-0 bg-black/50"></div>
                    </div>
                @endif
            @endforeach
        @endif
    </div>

    <!-- Grid Pattern Overlay -->
    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.03\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-50"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <!-- Left Content -->
            <div class="text-center lg:text-left">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white/90 text-sm font-medium mb-6 animate-pulse-slow">
                    <span class="w-2 h-2 rounded-full bg-wiz-success animate-pulse"></span>
                    Empowering the Next Generation of Innovators
                </div>
                
                <h1 class="font-outfit font-bold text-4xl sm:text-5xl lg:text-7xl text-white leading-tight mb-6">
                    Transform Young Minds into <span class="gradient-text">Inventors</span> & <span class="gradient-text">Innovators</span>
                </h1>
                
                <p class="text-slate-300 text-lg sm:text-xl leading-relaxed mb-8 max-w-xl mx-auto lg:mx-0">
                    Wiz STEAM provides cutting-edge STEAM education training and products for K-12 teachers and students, nurturing the 21st century skills needed for the Fourth Industrial Revolution.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="{{ route('frontpages.programs') }}" class="group px-8 py-4 rounded-full gradient-bg text-white font-semibold text-lg hover:shadow-lg hover:shadow-wiz-primary/30 transition-all duration-300 flex items-center justify-center gap-2">
                        Explore Programs
                        <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                    <a href="{{ route('frontpages.about') }}" class="px-8 py-4 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white font-semibold text-lg hover:bg-white/20 transition-all duration-300 flex items-center justify-center gap-2">
                        <i data-lucide="play-circle" class="w-5 h-5"></i>
                        Learn More
                    </a>
                </div>

                <!-- Trust Badges -->
                <div class="mt-12 flex flex-wrap items-center gap-6 justify-center lg:justify-start">
                    <div class="flex items-center gap-2 text-slate-400 text-sm">
                        <i data-lucide="shield-check" class="w-5 h-5 text-wiz-success"></i>
                        Certified Programs
                    </div>
                    <div class="flex items-center gap-2 text-slate-400 text-sm">
                        <i data-lucide="users" class="w-5 h-5 text-wiz-primary"></i>
                        Expert Instructors
                    </div>
                    <div class="flex items-center gap-2 text-slate-400 text-sm">
                        <i data-lucide="award" class="w-5 h-5 text-wiz-warning"></i>
                        Award Winning
                    </div>
                </div>
            </div>

            <!-- Right Visual -->
            <div class="relative hidden lg:block">
                <div class="relative w-full aspect-square max-w-lg mx-auto">
                    <!-- Main Circle -->
                    <div class="absolute inset-0 rounded-full border-2 border-dashed border-white/10 animate-spin-slow" style="animation-duration: 30s;"></div>
                    
                    <!-- Floating Cards -->
                    <div class="absolute top-10 right-10 glass-card rounded-2xl p-4 animate-float shadow-xl">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-wiz-primary/20 flex items-center justify-center">
                                <i data-lucide="cpu" class="w-6 h-6 text-wiz-primary"></i>
                            </div>
                            <div>
                                <p class="text-slate-800 font-semibold text-sm">Robotics</p>
                                <p class="text-slate-500 text-xs">Build & Program</p>
                            </div>
                        </div>
                    </div>

                    <div class="absolute bottom-20 left-0 glass-card rounded-2xl p-4 animate-float-delayed shadow-xl">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-wiz-accent/20 flex items-center justify-center">
                                <i data-lucide="code-2" class="w-6 h-6 text-wiz-accent"></i>
                            </div>
                            <div>
                                <p class="text-slate-800 font-semibold text-sm">Coding</p>
                                <p class="text-slate-500 text-xs">Learn to Code</p>
                            </div>
                        </div>
                    </div>

                    <div class="absolute top-1/2 right-0 translate-x-1/2 -translate-y-1/2 glass-card rounded-2xl p-4 animate-float shadow-xl">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-wiz-success/20 flex items-center justify-center">
                                <i data-lucide="lightbulb" class="w-6 h-6 text-wiz-success"></i>
                            </div>
                            <div>
                                <p class="text-slate-800 font-semibold text-sm">Innovation</p>
                                <p class="text-slate-500 text-xs">Create Solutions</p>
                            </div>
                        </div>
                    </div>

                    <!-- Center Element -->
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-48 h-48 rounded-full gradient-bg flex items-center justify-center shadow-2xl shadow-wiz-primary/30">
                        <div class="text-center text-white">
                            <i data-lucide="sparkles" class="w-12 h-12 mx-auto mb-2"></i>
                            <p class="font-outfit font-bold text-lg">Wiz STEAM</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce">
        <div class="w-8 h-12 rounded-full border-2 border-white/30 flex items-start justify-center p-2">
            <div class="w-1.5 h-3 rounded-full bg-white/60 animate-pulse"></div>
        </div>
    </div>
</section>



<!-- Why STEAM Section -->
<section class="py-24 bg-slate-50 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-1/3 h-full bg-wiz-primary/5"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16 scroll-reveal">
            <span class="inline-block px-4 py-1.5 rounded-full bg-wiz-primary/10 text-wiz-primary font-medium text-sm mb-4">Why STEAM?</span>
            <h2 class="font-outfit font-bold text-3xl sm:text-4xl lg:text-5xl text-slate-800 mb-4">Prepare for the <span class="gradient-text">Future</span></h2>
            <p class="text-slate-500 text-lg max-w-2xl mx-auto">STEAM education equips students with the skills they need to thrive in the 21st century and the Fourth Industrial Revolution.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="scroll-reveal bg-white rounded-2xl p-8 shadow-sm border border-slate-100 hover:shadow-xl hover:border-wiz-primary/20 transition-all duration-300 group">
                <div class="w-16 h-16 rounded-2xl bg-wiz-primary/10 flex items-center justify-center mb-6 group-hover:bg-wiz-primary group-hover:scale-110 transition-all duration-300">
                    <i data-lucide="brain" class="w-8 h-8 text-wiz-primary group-hover:text-white transition-colors"></i>
                </div>
                <h3 class="font-outfit font-bold text-xl text-slate-800 mb-3">21st Century Skills</h3>
                <p class="text-slate-500 leading-relaxed">Develop and foster critical thinking, creativity, collaboration, and communication skills inherent in every child.</p>
            </div>

            <div class="scroll-reveal bg-white rounded-2xl p-8 shadow-sm border border-slate-100 hover:shadow-xl hover:border-wiz-secondary/20 transition-all duration-300 group">
                <div class="w-16 h-16 rounded-2xl bg-wiz-secondary/10 flex items-center justify-center mb-6 group-hover:bg-wiz-secondary group-hover:scale-110 transition-all duration-300">
                    <i data-lucide="rocket" class="w-8 h-8 text-wiz-secondary group-hover:text-white transition-colors"></i>
                </div>
                <h3 class="font-outfit font-bold text-xl text-slate-800 mb-3">Inventors & Innovators</h3>
                <p class="text-slate-500 leading-relaxed">Transform young minds into creators who can engineer solutions to real-world problems and bring imagination to life.</p>
            </div>

            <div class="scroll-reveal bg-white rounded-2xl p-8 shadow-sm border border-slate-100 hover:shadow-xl hover:border-wiz-accent/20 transition-all duration-300 group">
                <div class="w-16 h-16 rounded-2xl bg-wiz-accent/10 flex items-center justify-center mb-6 group-hover:bg-wiz-accent group-hover:scale-110 transition-all duration-300">
                    <i data-lucide="globe" class="w-8 h-8 text-wiz-accent group-hover:text-white transition-colors"></i>
                </div>
                <h3 class="font-outfit font-bold text-xl text-slate-800 mb-3">4th Industrial Revolution</h3>
                <p class="text-slate-500 leading-relaxed">Guarantee full preparation for the digital future with hands-on experience in robotics, coding, AI, and more.</p>
            </div>
        </div>
    </div>
</section>

<!-- Programs Section -->
<section class="py-24 bg-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 scroll-reveal">
            <span class="inline-block px-4 py-1.5 rounded-full bg-wiz-secondary/10 text-wiz-secondary font-medium text-sm mb-4">What We Offer</span>
            <h2 class="font-outfit font-bold text-3xl sm:text-4xl lg:text-5xl text-slate-800 mb-4">Our <span class="gradient-text">Programs</span></h2>
            <p class="text-slate-500 text-lg max-w-2xl mx-auto">Comprehensive STEAM education solutions tailored for schools, teachers, and students.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($programs as $program)
                <a href="{{ route('frontpages.programs.show', $program->slug) }}" class="service-card scroll-reveal bg-slate-50 rounded-2xl overflow-hidden border border-slate-100 block">
                    <div class="h-48 relative overflow-hidden">
                        @if($program->featured_image)
                            <img src="{{ $program->featured_image }}" alt="{{ $program->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-wiz-primary"></div>
                        @endif
                    </div>
                    <div class="p-6">
                        <h3 class="font-outfit font-bold text-xl text-slate-800 mb-2">{{ $program->title }}</h3>
                        <p class="text-slate-500 text-sm mb-4 leading-relaxed">{{ $program->excerpt ?: Str::limit(strip_tags($program->description ?? ''), 120) }}</p>
                        @if(!empty($program->highlights))
                            <ul class="space-y-2 mb-6">
                                @foreach(array_slice($program->highlights, 0, 3) as $highlight)
                                    <li class="flex items-center gap-2 text-sm text-slate-600">
                                        <i data-lucide="check-circle-2" class="w-4 h-4 text-wiz-success"></i>
                                        {{ $highlight }}
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                        <span class="inline-flex items-center gap-2 text-wiz-primary font-semibold text-sm hover:gap-3 transition-all">
                            Learn More <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </span>
                    </div>
                </a>

            @empty
                <div class="col-span-3 text-center py-12 text-slate-500">
                    Our programs are coming soon. Check back later!
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Products Section -->
<section class="py-24 bg-slate-50 relative overflow-hidden">
    <div class="absolute inset-0 bg-wiz-primary/5"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16 scroll-reveal">
            <span class="inline-block px-4 py-1.5 rounded-full bg-wiz-success/10 text-wiz-success font-medium text-sm mb-4">Our Products</span>
            <h2 class="font-outfit font-bold text-3xl sm:text-4xl lg:text-5xl text-slate-800 mb-4">STEAM <span class="gradient-text">Products</span></h2>
            <p class="text-slate-500 text-lg max-w-2xl mx-auto">Tools and resources designed to make STEAM education accessible and engaging.</p>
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
                        <h3 class="font-outfit font-bold text-slate-800 group-hover:text-wiz-primary transition-colors line-clamp-1">{{ $product->name }}</h3>
                        <p class="text-slate-500 text-xs mb-2">{{ \App\Models\Product::categories()[$product->category] ?? $product->category }}</p>
                        <div class="flex items-center justify-between">
                            <div>
                                @if($product->has_discount)
                                    <span class="text-slate-400 line-through text-sm">₦{{ number_format($product->price) }}</span>
                                @endif
                                <span class="font-outfit font-bold text-wiz-primary">₦{{ number_format($product->display_price) }}</span>
                            </div>
                            <span class="text-wiz-primary font-semibold text-sm">Shop</span>
                        </div>
                    </div>
                </a>

            @empty
                <div class="col-span-4 text-center py-12 text-slate-500">Our products are coming soon. Check back later!</div>
            @endforelse
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('frontpages.products') }}" class="inline-flex items-center gap-2 text-wiz-primary font-semibold hover:gap-3 transition-all group">
                View All Products
                <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
            </a>
        </div>
    </div>
</section>

<!-- Events Section -->
@if($events->count() > 0)
<section class="py-24 bg-slate-50 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-1/3 h-full bg-wiz-accent/5"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16 scroll-reveal">
            <span class="inline-block px-4 py-1.5 rounded-full bg-wiz-accent/10 text-wiz-accent font-medium text-sm mb-4">Our Events</span>
            <h2 class="font-outfit font-bold text-3xl sm:text-4xl lg:text-5xl text-slate-800 mb-4">Join Our <span class="gradient-text">Events</span></h2>
            <p class="text-slate-500 text-lg max-w-2xl mx-auto">Explore our workshops, STEAM camps, and competitions designed to inspire the next generation of innovators.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            @foreach($events as $event)
                <a href="{{ route('frontpages.events.show', $event->slug) }}" class="scroll-reveal group bg-white rounded-2xl overflow-hidden border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="h-44 bg-wiz-accent relative overflow-hidden">
                        @if($event->featured_image)
                            <img src="{{ $event->featured_image }}" alt="{{ $event->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'20\' height=\'20\' viewBox=\'0 0 20 20\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.1\' fill-rule=\'evenodd\'%3E%3Ccircle cx=\'3\' cy=\'3\' r=\'3\'/%3E%3Ccircle cx=\'13\' cy=\'13\' r=\'3\'/%3E%3C/g%3E%3C/svg%3E')]"></div>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <i data-lucide="calendar" class="w-10 h-10 text-white/40"></i>
                            </div>
                        @endif
                        <div class="absolute top-3 left-3">
                            <span class="px-2.5 py-1 rounded-lg bg-white/20 backdrop-blur-sm text-white text-xs font-semibold border border-white/30">
                                {{ \App\Models\Event::categories()[$event->category] ?? $event->category }}
                            </span>
                        </div>
                    </div>
                    <div class="p-5">
                        <div class="flex items-center gap-1.5 text-slate-400 text-xs mb-2">
                            <i data-lucide="calendar" class="w-3 h-3"></i>
                            <span>{{ $event->start_date->format('M d, Y') }}</span>
                        </div>
                        <h3 class="font-outfit font-bold text-base text-slate-800 mb-1 group-hover:text-wiz-accent transition-colors line-clamp-2">
                            {{ $event->title }}
                        </h3>
                        @if($event->location)
                            <p class="text-slate-500 text-xs flex items-center gap-1">
                                <i data-lucide="map-pin" class="w-3 h-3"></i>
                                {{ $event->location }}
                            </p>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('frontpages.events') }}" class="inline-flex items-center gap-2 text-wiz-accent font-semibold hover:gap-3 transition-all group">
                View All Events
                <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
            </a>
        </div>
    </div>
</section>
@endif

<!-- Blog Section -->
<section class="py-24 bg-white relative overflow-hidden">
    <div class="absolute top-0 left-0 w-1/3 h-full bg-wiz-primary/5"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Section Header -->
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-12 scroll-reveal">
            <div>
                <span class="inline-block px-4 py-1.5 rounded-full bg-wiz-primary/10 text-wiz-primary font-medium text-sm mb-4">From the Blog</span>
                <h2 class="font-outfit font-bold text-3xl sm:text-4xl text-slate-800">Latest <span class="gradient-text">Insights</span></h2>
            </div>
            <a href="{{ route('frontpages.blogs.index') }}" class="inline-flex items-center gap-2 text-wiz-primary font-semibold hover:gap-3 transition-all group">
                View All Articles
                <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
            </a>
        </div>

        <!-- Post Grid -->
        <div class="grid md:grid-cols-3 gap-6">
            @forelse($latestBlogs as $blog)
                <a href="{{ route('frontpages.blogs.show', $blog->slug) }}" class="blog-card scroll-reveal group bg-slate-50 rounded-2xl overflow-hidden border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="h-44 bg-wiz-secondary relative overflow-hidden">
                        @if($blog->featured_image)
                            <img src="{{ $blog->featured_image }}" alt="{{ $blog->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'20\' height=\'20\' viewBox=\'0 0 20 20\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.1\' fill-rule=\'evenodd\'%3E%3Ccircle cx=\'3\' cy=\'3\' r=\'3\'/%3E%3Ccircle cx=\'13\' cy=\'13\' r=\'3\'/%3E%3C/g%3E%3C/svg%3E')]"></div>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                    <i data-lucide="flask-conical" class="w-6 h-6 text-white"></i>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="px-2.5 py-0.5 rounded-full {{ $blog->category ? 'bg-wiz-secondary/10 text-wiz-secondary' : 'bg-wiz-secondary/10 text-wiz-secondary' }} text-xs font-medium">{{ $blog->category ? (\App\Models\Blog::categories()[$blog->category] ?? 'STEAM') : 'STEAM' }}</span>
                            <span class="text-slate-400 text-xs">{{ $blog->published_at->diffForHumans() }}</span>
                        </div>
                        <h3 class="font-outfit font-bold text-lg text-slate-800 mb-2 group-hover:text-wiz-secondary transition-colors line-clamp-2">
                            {{ $blog->title }}
                        </h3>
                        <p class="text-slate-500 text-sm line-clamp-2">
                            {{ $blog->excerpt ?: strip_tags($blog->content) }}
                        </p>
                    </div>
                </a>
            @empty
                <div class="col-span-3 text-center py-8 text-slate-500">
                    No blog posts yet. Check back later!
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section id="testimonials" class="py-24 bg-slate-50 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 scroll-reveal">
            <span class="inline-block px-4 py-1.5 rounded-full bg-wiz-warning/10 text-wiz-warning font-medium text-sm mb-4">Testimonials</span>
            <h2 class="font-outfit font-bold text-3xl sm:text-4xl lg:text-5xl text-slate-800 mb-4">What People <span class="gradient-text">Say</span></h2>
            <p class="text-slate-500 text-lg max-w-2xl mx-auto">Hear from schools, teachers, and parents who trust Wiz STEAM.</p>
        </div>

        @if($testimonialVideoId)
            <div class="max-w-3xl mx-auto mb-16 scroll-reveal">
                <div class="relative aspect-video rounded-2xl overflow-hidden shadow-xl bg-slate-900">
                    <div id="testimonial-video" class="absolute inset-0" data-video-id="{{ $testimonialVideoId }}"></div>
                </div>
            </div>
        @endif

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($testimonials as $testimonial)
                <a href="{{ $testimonial->link ?: '#' }}" target="_blank" rel="noopener noreferrer" class="scroll-reveal block bg-white rounded-2xl p-6 border border-slate-100 hover:shadow-lg transition-all duration-300">
                    <p class="text-slate-600 leading-relaxed mb-4">"{{ $testimonial->content }}"</p>
                    <div class="flex items-center gap-3">
                        @if($testimonial->featured_image)
                            <img src="{{ $testimonial->featured_image }}" alt="{{ $testimonial->name }}" class="w-12 h-12 rounded-full object-cover flex-shrink-0">
                        @else
                            <div class="w-12 h-12 rounded-full bg-wiz-primary/10 flex items-center justify-center flex-shrink-0">
                                <i data-lucide="user" class="w-6 h-6 text-wiz-primary"></i>
                            </div>
                        @endif
                        <div>
                            <h4 class="font-outfit font-bold text-slate-800">{{ $testimonial->name }}</h4>
                            @if($testimonial->role)
                                <p class="text-slate-500 text-sm">{{ $testimonial->role }}</p>
                            @endif
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-3 text-center py-12 text-slate-500">
                    Testimonials coming soon.
                </div>
            @endforelse
        </div>
    </div>
</section>

<style>
    #testimonial-video iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('testimonial-video');
        const section = document.getElementById('testimonials');
        if (!container || !section || !container.dataset.videoId) return;

        let player = null;
        let ready = false;

        function createPlayer() {
            player = new YT.Player(container, {
                width: '100%',
                height: '100%',
                videoId: container.dataset.videoId,
                playerVars: {
                    autoplay: 0,
                    mute: 1,
                    controls: 1,
                    loop: 1,
                    playlist: container.dataset.videoId,
                    playsinline: 1,
                    rel: 0
                },
                events: {
                    onReady: function() { ready = true; }
                }
            });
        }

        if (typeof YT !== 'undefined' && typeof YT.Player !== 'undefined') {
            createPlayer();
        } else {
            if (!document.getElementById('yt-iframe-api')) {
                const tag = document.createElement('script');
                tag.id = 'yt-iframe-api';
                tag.src = 'https://www.youtube.com/iframe_api';
                document.head.appendChild(tag);
            }
            window.onYouTubeIframeAPIReady = createPlayer;
        }

        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (!ready || !player) return;
                    if (entry.isIntersecting) {
                        player.mute();
                        player.playVideo();
                    } else {
                        player.pauseVideo();
                    }
                });
            }, { threshold: 0.25 });

            observer.observe(section);
        }
    });
</script>

<!-- CTA Section -->
<section class="py-24 relative overflow-hidden">
    <div class="absolute inset-0 gradient-bg animate-gradient"></div>
    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.05\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 scroll-reveal">
        <div class="w-20 h-20 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center mx-auto mb-8">
            <i data-lucide="zap" class="w-10 h-10 text-white"></i>
        </div>
        <h2 class="font-outfit font-bold text-3xl sm:text-4xl lg:text-5xl text-white mb-6">Ready to Transform Your School?</h2>
        <p class="text-white/80 text-lg mb-10 max-w-2xl mx-auto">Partner with Wiz STEAM today and give your students the competitive edge they need for the future. From curriculum development to lab setup, we've got you covered.</p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('frontpages.contact') }}" class="px-8 py-4 rounded-full bg-white text-wiz-primary font-bold text-lg hover:shadow-xl hover:scale-105 transition-all duration-300 flex items-center justify-center gap-2">
                Partner With Us
                <i data-lucide="arrow-right" class="w-5 h-5"></i>
            </a>
            <a href="{{ route('frontpages.programs') }}" class="px-8 py-4 rounded-full bg-white/10 backdrop-blur-sm border border-white/30 text-white font-bold text-lg hover:bg-white/20 transition-all duration-300">
                View All Programs
            </a>
        </div>
    </div>
</section>

<!-- Testimonials / Why Us -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 scroll-reveal">
            <span class="inline-block px-4 py-1.5 rounded-full bg-wiz-warning/10 text-wiz-warning font-medium text-sm mb-4">Why Choose Us</span>
            <h2 class="font-outfit font-bold text-3xl sm:text-4xl lg:text-5xl text-slate-800 mb-4">The Wiz STEAM <span class="gradient-text">Advantage</span></h2>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="scroll-reveal text-center p-6">
                <div class="w-16 h-16 rounded-2xl bg-wiz-primary/10 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="award" class="w-8 h-8 text-wiz-primary"></i>
                </div>
                <h4 class="font-outfit font-bold text-lg text-slate-800 mb-2">Certified Programs</h4>
                <p class="text-slate-500 text-sm">Industry-recognized certifications for students and teachers.</p>
            </div>

            <div class="scroll-reveal text-center p-6">
                <div class="w-16 h-16 rounded-2xl bg-wiz-secondary/10 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="heart-handshake" class="w-8 h-8 text-wiz-secondary"></i>
                </div>
                <h4 class="font-outfit font-bold text-lg text-slate-800 mb-2">Mentorship</h4>
                <p class="text-slate-500 text-sm">Ongoing guidance and support from industry experts.</p>
            </div>

            <div class="scroll-reveal text-center p-6">
                <div class="w-16 h-16 rounded-2xl bg-wiz-accent/10 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="trophy" class="w-8 h-8 text-wiz-accent"></i>
                </div>
                <h4 class="font-outfit font-bold text-lg text-slate-800 mb-2">Competitions</h4>
                <p class="text-slate-500 text-sm">Regular STEAM competitions to showcase and reward talent.</p>
            </div>

            <div class="scroll-reveal text-center p-6">
                <div class="w-16 h-16 rounded-2xl bg-wiz-success/10 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="headphones" class="w-8 h-8 text-wiz-success"></i>
                </div>
                <h4 class="font-outfit font-bold text-lg text-slate-800 mb-2">After-Sale Support</h4>
                <p class="text-slate-500 text-sm">Dedicated support team for all products and services.</p>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section id="stats-section" class="py-20 bg-white relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div class="stat-card bg-slate-50 rounded-2xl p-6 text-center border border-slate-100">
                <div class="w-14 h-14 rounded-2xl bg-wiz-primary/10 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="school" class="w-7 h-7 text-wiz-primary"></i>
                </div>
                <div class="counter font-outfit font-bold text-3xl text-slate-800 mb-1" data-target="50">0</div>
                <p class="text-slate-500 text-sm font-medium">Partner Schools</p>
            </div>

            <div class="stat-card bg-slate-50 rounded-2xl p-6 text-center border border-slate-100">
                <div class="w-14 h-14 rounded-2xl bg-wiz-secondary/10 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="smile" class="w-7 h-7 text-wiz-secondary"></i>
                </div>
                <div class="counter font-outfit font-bold text-3xl text-slate-800 mb-1" data-target="5000">0</div>
                <p class="text-slate-500 text-sm font-medium">Happy Students</p>
            </div>

            <div class="stat-card bg-slate-50 rounded-2xl p-6 text-center border border-slate-100">
                <div class="w-14 h-14 rounded-2xl bg-wiz-accent/10 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="graduation-cap" class="w-7 h-7 text-wiz-accent"></i>
                </div>
                <div class="counter font-outfit font-bold text-3xl text-slate-800 mb-1" data-target="120">0</div>
                <p class="text-slate-500 text-sm font-medium">Expert Instructors</p>
            </div>

            <div class="stat-card bg-slate-50 rounded-2xl p-6 text-center border border-slate-100">
                <div class="w-14 h-14 rounded-2xl bg-wiz-success/10 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="book-open" class="w-7 h-7 text-wiz-success"></i>
                </div>
                <div class="counter font-outfit font-bold text-3xl text-slate-800 mb-1" data-target="25">0</div>
                <p class="text-slate-500 text-sm font-medium">STEAM Modules</p>
            </div>
        </div>
    </div>
</section>

<!-- Partner Logos Section -->
<section class="py-16 bg-white border-y border-slate-100 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10 scroll-reveal">
            <p class="text-slate-400 text-sm font-medium uppercase tracking-wider">Partners Who Trust Us</p>
        </div>
    </div>

    <div class="marquee">
        <div class="marquee-track flex w-max">
            <div class="flex items-center gap-8 md:gap-12 pr-8 md:pr-12 shrink-0">
                @foreach(['image1.PNG','image2.PNG','image3.PNG','image4.PNG','image5.PNG','image6.PNG','image7.PNG','image8.PNG','image9.PNG','image10.PNG','image11.PNG','image12.PNG'] as $partnerImage)
                    @if(file_exists(public_path('images/partners/' . $partnerImage)))
                        <div class="h-12 md:h-16 w-auto grayscale hover:grayscale-0 opacity-50 hover:opacity-100 transition-all duration-300 flex items-center shrink-0">
                            <img src="{{ asset('images/partners/' . $partnerImage) }}" alt="Partner" class="h-full w-auto max-w-[120px] object-contain">
                        </div>
                    @endif
                @endforeach
            </div>
            <div class="flex items-center gap-8 md:gap-12 pr-8 md:pr-12 shrink-0" aria-hidden="true">
                @foreach(['image1.PNG','image2.PNG','image3.PNG','image4.PNG','image5.PNG','image6.PNG','image7.PNG','image8.PNG','image9.PNG','image10.PNG','image11.PNG','image12.PNG'] as $partnerImage)
                    @if(file_exists(public_path('images/partners/' . $partnerImage)))
                        <div class="h-12 md:h-16 w-auto grayscale hover:grayscale-0 opacity-50 hover:opacity-100 transition-all duration-300 flex items-center shrink-0">
                            <img src="{{ asset('images/partners/' . $partnerImage) }}" alt="" class="h-full w-auto max-w-[120px] object-contain">
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    // Re-initialize icons after page load
    lucide.createIcons();

    // Hero Slider - slides every 2 seconds
    (function() {
        const slides = document.querySelectorAll('.hero-slide');
        if (slides.length === 0) return;
        
        let currentIndex = 0;
        const totalSlides = slides.length;
        
        function showSlide(index) {
            slides.forEach((slide, i) => {
                if (i === index) {
                    slide.classList.add('active');
                    slide.style.opacity = '1';
                } else {
                    slide.classList.remove('active');
                    slide.style.opacity = '0';
                }
            });
        }
        
        // Start with first slide visible
        showSlide(0);
        
        // Change slide every 2 seconds
        setInterval(() => {
            currentIndex = (currentIndex + 1) % totalSlides;
            showSlide(currentIndex);
        }, 2000);
    })();

    // Hero entrance animation
    gsap.from('#hero-section h1', {
        opacity: 0,
        y: 50,
        duration: 1,
        ease: 'power3.out',
        delay: 0.2
    });

    gsap.from('#hero-section p', {
        opacity: 0,
        y: 30,
        duration: 1,
        ease: 'power3.out',
        delay: 0.4
    });

    gsap.from('#hero-section .flex', {
        opacity: 0,
        y: 20,
        duration: 1,
        ease: 'power3.out',
        delay: 0.6
    });
</script>

<style>
    /* Hero slider transitions */
    .hero-slide {
        opacity: 0;
        transition: opacity 0.8s ease-in-out;
    }
    .hero-slide.active {
        opacity: 1;
    }
</style>
@endpush

@push('styles')
<style>
    .marquee { overflow: hidden; }
    .marquee-track { animation: marquee-scroll 30s linear infinite; }
    @keyframes marquee-scroll {
        from { transform: translateX(0); }
        to { transform: translateX(-50%); }
    }
</style>
@endpush

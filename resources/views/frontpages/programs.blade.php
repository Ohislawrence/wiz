@extends('frontpages.layout')

@section('title', 'Programs - Wiz STEAM | STEAM Education Programs in Nigeria')
@section('meta_description', 'Explore Wiz STEAM programs: STEAM education, robotics, coding, and teacher training for schools and students across Nigeria.')
@section('meta_keywords', 'STEAM programs Nigeria, robotics for kids, coding classes, teacher training Nigeria, Wiz STEAM programs')
@section('og_title', 'Wiz STEAM Programs')
@section('og_description', 'Explore Wiz STEAM programs for schools, teachers, and students across Nigeria.')

@section('content')

<!-- Hero Section -->
<section class="relative pt-32 pb-20 mesh-bg overflow-hidden">
    <div class="hero-blob w-96 h-96 bg-wiz-primary/20 top-0 -right-20"></div>
    <div class="hero-blob w-80 h-80 bg-wiz-secondary/20 bottom-0 left-20 animation-delay-2000"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-4xl">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white/90 text-sm font-medium mb-6">
                <span class="w-2 h-2 rounded-full bg-wiz-success animate-pulse"></span>
                Our Programs
            </div>
            <h1 class="font-outfit font-bold text-4xl sm:text-5xl lg:text-6xl text-white leading-tight mb-6">
                STEAM <span class="gradient-text">Programs</span> for Every Stage
            </h1>
            <p class="text-white/70 text-lg max-w-2xl">Comprehensive STEAM education solutions tailored for schools, teachers, and students of all ages.</p>
        </div>
    </div>
</section>

<!-- Programs Grid -->
<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @forelse($programs as $program)
            <div class="scroll-reveal group bg-white rounded-2xl overflow-hidden border border-slate-100 hover:shadow-xl transition-all duration-300 mb-10">
                <div class="grid md:grid-cols-2">
                    <div class="h-64 md:h-auto relative overflow-hidden">
                        @if($program->featured_image)
                            <img src="{{ $program->featured_image }}" alt="{{ $program->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full bg-wiz-primary"></div>
                        @endif
                    </div>
                    <div class="p-8">
                        <h2 class="font-outfit font-bold text-2xl text-slate-800 mb-3">{{ $program->title }}</h2>
                        <p class="text-slate-500 mb-4 leading-relaxed">{{ $program->excerpt ?: Str::limit(strip_tags($program->description ?? ''), 200) }}</p>
                        @if(!empty($program->highlights))
                            <ul class="space-y-2 mb-6">
                                @foreach($program->highlights as $highlight)
                                    <li class="flex items-center gap-2 text-sm text-slate-600">
                                        <i data-lucide="check-circle-2" class="w-4 h-4 text-wiz-success"></i>
                                        {{ $highlight }}
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                        <a href="{{ route('frontpages.programs.show', $program->slug) }}" class="inline-flex items-center gap-2 text-wiz-primary font-semibold hover:gap-3 transition-all">
                            Learn More <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-16 text-slate-500">
                Our programs are coming soon. Check back later!
            </div>
        @endforelse
    </div>
</section>

<!-- CTA Section -->
<section class="py-24 relative overflow-hidden">
    <div class="absolute inset-0 bg-wiz-primary"></div>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 scroll-reveal">
        <h2 class="font-outfit font-bold text-3xl sm:text-4xl lg:text-5xl text-white mb-6">Ready to Get Started?</h2>
        <p class="text-white/80 text-lg mb-10 max-w-2xl mx-auto">Bring STEAM education to your school or enroll your child in our programs today.</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('frontpages.contact') }}" class="px-8 py-4 rounded-full bg-white text-wiz-primary font-bold text-lg hover:shadow-xl transition-all duration-300">Contact Us</a>
            <a href="{{ route('frontpages.products') }}" class="px-8 py-4 rounded-full bg-white/10 backdrop-blur-sm border border-white/30 text-white font-bold text-lg hover:bg-white/20 transition-all duration-300">Explore Products</a>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    lucide.createIcons();
    gsap.from('.mesh-bg h1', { opacity: 0, y: 50, duration: 1, ease: 'power3.out', delay: 0.2 });
    gsap.from('.mesh-bg p, .mesh-bg .inline-flex', { opacity: 0, y: 30, duration: 1, ease: 'power3.out', delay: 0.4 });
</script>
@endpush

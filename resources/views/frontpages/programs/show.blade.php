@extends('frontpages.layout')

@section('title', $program->title . ' - Wiz STEAM Programs')
@section('meta_description', Str::limit($program->excerpt ?? $program->description ?? 'Explore this STEAM program by Wiz STEAM.', 160))
@section('meta_keywords', 'STEAM program, ' . $program->title . ', Wiz STEAM, Nigeria')
@section('og_title', $program->title)
@section('og_description', Str::limit($program->excerpt ?? $program->description ?? '', 200))
@if($program->featured_image)
    @section('og_image', $program->featured_image)
@endif

@push('structured-data')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@type": "Service",
    "@id": "{{ route('frontpages.programs.show', $program->slug) }}#program",
    "name": "{{ $program->title }}",
    "description": "{{ Str::limit(strip_tags($program->description ?? $program->excerpt ?? ''), 200) }}",
    "provider": {
        "@type": "Organization",
        "@id": "{{ url('/') }}#organization",
        "name": "Wiz STEAM"
    },
    "image": @if($program->featured_image)"{{ $program->featured_image }}"@else"{{ asset('images/logo/og-image.png') }}"@endif
}
</script>
@endpush

@section('content')

<!-- Hero Section -->
<section class="relative pt-32 pb-20 mesh-bg overflow-hidden">
    <div class="hero-blob w-96 h-96 bg-wiz-primary/20 top-0 -left-20"></div>
    <div class="hero-blob w-80 h-80 bg-wiz-secondary/20 bottom-0 right-20 animation-delay-2000"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-4xl">
            <a href="{{ route('frontpages.programs') }}" class="inline-flex items-center gap-2 text-white/70 hover:text-white text-sm font-medium mb-6 transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                All Programs
            </a>

            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white/90 text-sm font-medium mb-6">
                <span class="w-2 h-2 rounded-full bg-wiz-success animate-pulse"></span>
                Wiz STEAM Program
            </div>

            <h1 class="font-outfit font-bold text-3xl sm:text-4xl lg:text-5xl text-white leading-tight mb-6">
                {{ $program->title }}
            </h1>

            @if($program->excerpt)
                <p class="text-white/70 text-lg max-w-2xl">{{ $program->excerpt }}</p>
            @endif
        </div>
    </div>
</section>

<!-- Program Content -->
<section class="py-16 bg-white relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-3 gap-12">
            <!-- Main Content -->
            <div class="lg:col-span-2 scroll-reveal">
                @if($program->featured_image)
                    <div class="rounded-2xl overflow-hidden mb-8 shadow-lg border border-slate-100">
                        <img src="{{ $program->featured_image }}" alt="{{ $program->title }}" class="w-full h-auto object-cover">
                    </div>
                @endif

                @if($program->description)
                    <div class="prose prose-slate max-w-none">
                        <div class="text-slate-600 leading-relaxed whitespace-pre-line">
                            {{ $program->description }}
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                @if(!empty($program->highlights))
                    <div class="scroll-reveal bg-slate-50 rounded-2xl p-6 border border-slate-100">
                        <h3 class="font-outfit font-bold text-lg text-slate-800 mb-4">What's Included</h3>
                        <ul class="space-y-3">
                            @foreach($program->highlights as $highlight)
                                <li class="flex items-start gap-3">
                                    <div class="w-7 h-7 rounded-lg bg-wiz-success/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <i data-lucide="check" class="w-4 h-4 text-wiz-success"></i>
                                    </div>
                                    <span class="text-sm text-slate-600">{{ $highlight }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Contact Card -->
                <div class="scroll-reveal bg-wiz-primary rounded-2xl p-6 text-white">
                    <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center mb-4">
                        <i data-lucide="help-circle" class="w-5 h-5"></i>
                    </div>
                    <h4 class="font-outfit font-bold text-lg mb-2">Interested in this program?</h4>
                    <p class="text-white/80 text-sm mb-4 leading-relaxed">
                        Reach out to us for more details or to enroll.
                    </p>
                    <a href="{{ route('frontpages.contact') }}" class="inline-flex items-center gap-2 text-white font-semibold text-sm hover:gap-3 transition-all">
                        Contact Us <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Programs -->
@if($relatedPrograms->count() > 0)
<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-10 scroll-reveal">
            <div>
                <span class="inline-block px-4 py-1.5 rounded-full bg-wiz-primary/10 text-wiz-primary font-medium text-sm mb-3">Related Programs</span>
                <h2 class="font-outfit font-bold text-2xl text-slate-800">More <span class="gradient-text">Programs</span></h2>
            </div>
            <a href="{{ route('frontpages.programs') }}" class="text-wiz-primary font-medium text-sm hover:underline flex items-center gap-1">
                View All <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            @foreach($relatedPrograms as $related)
                <a href="{{ route('frontpages.programs.show', $related->slug) }}" class="scroll-reveal group bg-white rounded-2xl overflow-hidden border border-slate-100 hover:shadow-xl transition-all duration-300">
                    <div class="h-40 bg-wiz-primary relative overflow-hidden">
                        @if($related->featured_image)
                            <img src="{{ $related->featured_image }}" alt="{{ $related->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="absolute inset-0 flex items-center justify-center">
                                <i data-lucide="book-open" class="w-10 h-10 text-white/30"></i>
                            </div>
                        @endif
                    </div>
                    <div class="p-5">
                        <h3 class="font-outfit font-bold text-base text-slate-800 group-hover:text-wiz-primary transition-colors line-clamp-2">
                            {{ $related->title }}
                        </h3>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- CTA -->
<section class="py-24 relative overflow-hidden">
    <div class="absolute inset-0 bg-wiz-primary"></div>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 scroll-reveal">
        <div class="w-20 h-20 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center mx-auto mb-8">
            <i data-lucide="zap" class="w-10 h-10 text-white"></i>
        </div>
        <h2 class="font-outfit font-bold text-3xl sm:text-4xl lg:text-5xl text-white mb-6">Start Your STEAM Journey</h2>
        <p class="text-white/80 text-lg mb-10 max-w-2xl mx-auto">Get in touch with us to learn more about this program and how to get started.</p>
        <a href="{{ route('frontpages.contact') }}" class="px-8 py-4 rounded-full bg-white text-wiz-primary font-bold text-lg hover:shadow-xl hover:scale-105 transition-all duration-300 inline-flex items-center gap-2">
            Contact Us <i data-lucide="arrow-right" class="w-5 h-5"></i>
        </a>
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

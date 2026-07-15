@extends('frontpages.layout')

@section('title', 'Events - Wiz STEAM | STEAM Workshops, Camps & Competitions')
@section('meta_description', 'Explore upcoming STEAM events by Wiz STEAM — workshops, holiday camps, robotics competitions, and teacher training programs across Nigeria.')
@section('meta_keywords', 'STEAM events Nigeria, robotics competition, coding camp, holiday camp Nigeria, Wiz STEAM events, teacher training workshop')
@section('og_title', 'Wiz STEAM Events - Workshops, Camps & Competitions')
@section('og_description', 'Join us at upcoming STEAM workshops, holiday camps, robotics competitions, and teacher training events across Nigeria.')

@push('structured-data')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@type": "CollectionPage",
    "@id": "{{ route('frontpages.events') }}#collection",
    "headline": "Wiz STEAM Events",
    "description": "Explore upcoming STEAM events by Wiz STEAM — workshops, holiday camps, robotics competitions, and teacher training programs.",
    "url": "{{ route('frontpages.events') }}",
    "about": { "@type": "Thing", "name": "STEAM Events" },
    "publisher": { "@id": "{{ url('/') }}#organization" }
}
</script>
@endpush

@section('content')

<!-- Hero Section -->
<section class="relative pt-32 pb-20 mesh-bg overflow-hidden">
    <div class="hero-blob w-96 h-96 bg-wiz-primary/20 top-0 -right-20"></div>
    <div class="hero-blob w-80 h-80 bg-wiz-accent/20 bottom-0 left-20 animation-delay-2000"></div>
    <div class="hero-blob w-72 h-72 bg-wiz-secondary/20 top-40 right-1/3 animation-delay-4000"></div>

    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.03\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-50"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center max-w-4xl mx-auto">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white/90 text-sm font-medium mb-6">
                <span class="w-2 h-2 rounded-full bg-wiz-success animate-pulse"></span>
                Events & Activities
            </div>
            <h1 class="font-outfit font-bold text-4xl sm:text-5xl lg:text-6xl text-white leading-tight mb-6">
                Upcoming <span class="gradient-text">STEAM</span> Events
            </h1>
            <p class="text-slate-300 text-lg sm:text-xl leading-relaxed max-w-3xl mx-auto">
                Join us for exciting workshops, holiday camps, competitions, and training programs designed to inspire the next generation of inventors and innovators.
            </p>
        </div>
    </div>
</section>

<!-- Upcoming Events Spotlight -->
@if($upcomingEvents->count() > 0)
<section class="py-20 bg-white relative -mt-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-3 mb-10 scroll-reveal">
            <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center">
                <i data-lucide="sparkles" class="w-5 h-5 text-emerald-600"></i>
            </div>
            <div>
                <h2 class="font-outfit font-bold text-2xl text-slate-800">Upcoming Events</h2>
                <p class="text-slate-500 text-sm">Don't miss out — register today!</p>
            </div>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            @foreach($upcomingEvents as $event)
                <a href="{{ route('frontpages.events.show', $event->slug) }}" class="scroll-reveal group bg-slate-50 rounded-2xl overflow-hidden border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="h-48 bg-gradient-to-br from-wiz-primary to-wiz-secondary relative overflow-hidden">
                        @if($event->featured_image)
                            <img src="{{ $event->featured_image }}" alt="{{ $event->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'20\' height=\'20\' viewBox=\'0 0 20 20\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.1\' fill-rule=\'evenodd\'%3E%3Ccircle cx=\'3\' cy=\'3\' r=\'3\'/%3E%3Ccircle cx=\'13\' cy=\'13\' r=\'3\'/%3E%3C/g%3E%3C/svg%3E')]"></div>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <i data-lucide="calendar" class="w-12 h-12 text-white/40"></i>
                            </div>
                        @endif
                        <div class="absolute top-4 left-4">
                            <span class="px-3 py-1.5 rounded-lg bg-white/20 backdrop-blur-sm text-white text-xs font-semibold border border-white/30">
                                {{ \App\Models\Event::categories()[$event->category] ?? $event->category }}
                            </span>
                        </div>
                        @if($event->event_type !== 'in-person')
                            <div class="absolute top-4 right-4">
                                <span class="px-3 py-1.5 rounded-lg bg-wiz-accent/80 backdrop-blur-sm text-white text-xs font-semibold">
                                    {{ \App\Models\Event::eventTypes()[$event->event_type] ?? $event->event_type }}
                                </span>
                            </div>
                        @endif
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-2 text-slate-400 text-xs mb-3">
                            <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                            <span>{{ $event->start_date->format('M d, Y') }}</span>
                            @if($event->end_date)
                                <span>- {{ $event->end_date->format('M d, Y') }}</span>
                            @endif
                        </div>
                        <h3 class="font-outfit font-bold text-lg text-slate-800 mb-2 group-hover:text-wiz-primary transition-colors line-clamp-2">
                            {{ $event->title }}
                        </h3>
                        @if($event->location)
                            <p class="text-slate-500 text-sm flex items-center gap-1.5">
                                <i data-lucide="map-pin" class="w-3.5 h-3.5 flex-shrink-0"></i>
                                <span class="truncate">{{ $event->location }}</span>
                            </p>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- All Events with Category Filter -->
<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 scroll-reveal">
            <span class="inline-block px-4 py-1.5 rounded-full bg-wiz-primary/10 text-wiz-primary font-medium text-sm mb-4">All Events</span>
            <h2 class="font-outfit font-bold text-3xl sm:text-4xl text-slate-800">Browse <span class="gradient-text">Events</span></h2>
        </div>

        <!-- Category Filters -->
        <div class="flex flex-wrap items-center justify-center gap-3 mb-10 scroll-reveal">
            <button class="category-filter px-5 py-2 rounded-full bg-wiz-primary text-white text-sm font-medium transition-all" data-category="all">All</button>
            @foreach($categories as $key => $label)
                <button class="category-filter px-5 py-2 rounded-full bg-white text-slate-600 text-sm font-medium hover:bg-slate-100 border border-slate-200 transition-all" data-category="{{ $key }}">{{ $label }}</button>
            @endforeach
        </div>

        <!-- Events Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8" id="events-grid">
            @forelse($events as $event)
                <article class="event-card scroll-reveal bg-white rounded-2xl overflow-hidden border border-slate-100 hover:shadow-xl transition-all duration-300 group" data-category="{{ $event->category }}">
                    <a href="{{ route('frontpages.events.show', $event->slug) }}">
                        <div class="h-48 bg-gradient-to-br from-wiz-secondary to-wiz-accent relative overflow-hidden">
                            @if($event->featured_image)
                                <img src="{{ $event->featured_image }}" alt="{{ $event->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'20\' height=\'20\' viewBox=\'0 0 20 20\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.1\' fill-rule=\'evenodd\'%3E%3Ccircle cx=\'3\' cy=\'3\' r=\'3\'/%3E%3Ccircle cx=\'13\' cy=\'13\' r=\'3\'/%3E%3C/g%3E%3C/svg%3E')]"></div>
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <i data-lucide="calendar" class="w-12 h-12 text-white/40"></i>
                                </div>
                            @endif
                            <div class="absolute top-3 left-3">
                                <span class="px-3 py-1 rounded-lg bg-white/20 backdrop-blur-sm text-white text-xs font-semibold border border-white/30">
                                    {{ \App\Models\Event::categories()[$event->category] ?? $event->category }}
                                </span>
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center gap-2 text-slate-400 text-xs mb-2">
                                <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                                <span>{{ $event->start_date->format('M d, Y') }}</span>
                                @if($event->end_date && $event->end_date->format('Y-m-d') !== $event->start_date->format('Y-m-d'))
                                    <span>- {{ $event->end_date->format('M d') }}</span>
                                @endif
                            </div>
                            <h3 class="font-outfit font-bold text-lg text-slate-800 mb-2 group-hover:text-wiz-primary transition-colors line-clamp-2">
                                {{ $event->title }}
                            </h3>
                            @if($event->description)
                                <p class="text-slate-500 text-sm leading-relaxed line-clamp-2 mb-3">
                                    {{ strip_tags($event->description) }}
                                </p>
                            @endif
                            <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                                <div class="flex items-center gap-1.5 text-xs text-slate-400">
                                    @if($event->location)
                                        <i data-lucide="map-pin" class="w-3 h-3"></i>
                                        <span class="truncate max-w-[120px]">{{ $event->location }}</span>
                                    @else
                                        <i data-lucide="globe" class="w-3 h-3"></i>
                                        <span>{{ \App\Models\Event::eventTypes()[$event->event_type] ?? $event->event_type }}</span>
                                    @endif
                                </div>
                                <span class="flex items-center gap-1 text-wiz-primary text-sm font-medium group-hover:gap-2 transition-all">
                                    Details <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                </span>
                            </div>
                        </div>
                    </a>
                </article>
            @empty
                <div class="col-span-3 text-center py-16">
                    <div class="w-20 h-20 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="calendar-x" class="w-10 h-10 text-slate-400"></i>
                    </div>
                    <h3 class="font-outfit font-bold text-xl text-slate-800">No Events Found</h3>
                    <p class="text-slate-500 mt-2">Check back later for upcoming events!</p>
                </div>
            @endforelse
        </div>

        @if($events->hasPages())
            <div class="mt-12">
                {{ $events->links() }}
            </div>
        @endif
    </div>
</section>

<!-- CTA Section -->
<section class="py-24 relative overflow-hidden">
    <div class="absolute inset-0 gradient-bg animate-gradient"></div>
    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.05\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 scroll-reveal">
        <div class="w-20 h-20 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center mx-auto mb-8">
            <i data-lucide="calendar-check" class="w-10 h-10 text-white"></i>
        </div>
        <h2 class="font-outfit font-bold text-3xl sm:text-4xl lg:text-5xl text-white mb-6">Want to Host a STEAM Event?</h2>
        <p class="text-white/80 text-lg mb-10 max-w-2xl mx-auto">
            Partner with us to bring STEAM workshops, camps, and competitions to your school or community. Let's inspire the next generation together.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('frontpages.contact') }}?subject=school-partnership" class="px-8 py-4 rounded-full bg-white text-wiz-primary font-bold text-lg hover:shadow-xl hover:scale-105 transition-all duration-300 flex items-center justify-center gap-2">
                Partner With Us
                <i data-lucide="arrow-right" class="w-5 h-5"></i>
            </a>
            <a href="{{ route('frontpages.programs') }}" class="px-8 py-4 rounded-full bg-white/10 backdrop-blur-sm border border-white/30 text-white font-bold text-lg hover:bg-white/20 transition-all duration-300">
                View Programs
            </a>
        </div>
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
                btn.classList.add('bg-white', 'text-slate-600', 'border', 'border-slate-200');
            });
            this.classList.remove('bg-white', 'text-slate-600', 'border', 'border-slate-200');
            this.classList.add('bg-wiz-primary', 'text-white');

            // Filter cards
            document.querySelectorAll('.event-card').forEach(card => {
                if (category === 'all' || card.dataset.category === category) {
                    gsap.to(card, { opacity: 1, scale: 1, duration: 0.4, display: 'block' });
                } else {
                    gsap.to(card, { opacity: 0, scale: 0.9, duration: 0.4, onComplete: () => {
                        card.style.display = 'none';
                    }});
                }
            });

            ScrollTrigger.refresh();
        });
    });
</script>
@endpush

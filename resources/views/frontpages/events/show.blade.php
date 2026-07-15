@extends('frontpages.layout')

@section('title', $event->title . ' - Wiz STEAM Events')
@section('meta_description', Str::limit($event->description ?? 'Join us for this exciting STEAM event by Wiz STEAM.', 160))
@section('meta_keywords', 'STEAM event, ' . ($event->category) . ', Wiz STEAM, Nigeria')
@section('og_title', $event->title)
@section('og_description', Str::limit($event->description ?? '', 200))
@if($event->featured_image)
    @section('og_image', $event->featured_image)
@endif

@push('structured-data')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@type": "Event",
    "@id": "{{ route('frontpages.events.show', $event->slug) }}#event",
    "name": "{{ $event->title }}",
    "description": "{{ Str::limit(strip_tags($event->description ?? ''), 200) }}",
    "startDate": "{{ $event->start_date->format('c') }}",
    @if($event->end_date)"endDate": "{{ $event->end_date->format('c') }}",@endif
    "eventStatus": "https://schema.org/EventScheduled",
    "eventAttendanceMode": "{{ $event->event_type === 'online' ? 'https://schema.org/OnlineEventAttendanceMode' : ($event->event_type === 'hybrid' ? 'https://schema.org/MixedEventAttendanceMode' : 'https://schema.org/OfflineEventAttendanceMode') }}",
    @if($event->location && $event->event_type !== 'online')
    "location": {
        "@type": "Place",
        "name": "{{ $event->location }}",
        "address": { "@type": "PostalAddress", "addressCountry": "NG" }
    },
    @endif
    "organizer": {
        "@type": "Organization",
        "@id": "{{ url('/') }}#organization",
        "name": "Wiz STEAM",
        "url": "{{ url('/') }}"
    },
    "image": @if($event->featured_image)"{{ $event->featured_image }}"@else"{{ asset('images/logo/og-image.png') }}"@endif
}
</script>
@endpush

@section('content')

<!-- Hero Section -->
<section class="relative pt-32 pb-20 mesh-bg overflow-hidden">
    <div class="hero-blob w-96 h-96 bg-wiz-primary/20 top-0 -left-20"></div>
    <div class="hero-blob w-80 h-80 bg-wiz-secondary/20 bottom-0 right-20 animation-delay-2000"></div>

    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.03\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-50"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-4xl mx-auto">
            <a href="{{ route('frontpages.events') }}" class="inline-flex items-center gap-2 text-white/70 hover:text-white text-sm font-medium mb-6 transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Back to Events
            </a>

            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white/90 text-sm font-medium mb-6">
                <span class="w-2 h-2 rounded-full bg-wiz-success animate-pulse"></span>
                {{ \App\Models\Event::categories()[$event->category] ?? $event->category }}
                @if($event->event_type !== 'in-person')
                    <span class="w-1 h-1 rounded-full bg-white/30"></span>
                    <span>{{ \App\Models\Event::eventTypes()[$event->event_type] ?? $event->event_type }}</span>
                @endif
            </div>

            <h1 class="font-outfit font-bold text-3xl sm:text-4xl lg:text-5xl text-white leading-tight mb-6">
                {{ $event->title }}
            </h1>

            <div class="flex flex-wrap items-center gap-6 text-white/70 text-sm">
                <div class="flex items-center gap-2">
                    <i data-lucide="calendar" class="w-5 h-5 text-wiz-primary"></i>
                    <span>{{ $event->start_date->format('l, F d, Y') }}</span>
                    @if($event->end_date && $event->end_date->format('Y-m-d') !== $event->start_date->format('Y-m-d'))
                        <span>— {{ $event->end_date->format('l, F d, Y') }}</span>
                    @endif
                </div>
                @if($event->location)
                    <div class="flex items-center gap-2">
                        <i data-lucide="map-pin" class="w-5 h-5 text-wiz-secondary"></i>
                        <span>{{ $event->location }}</span>
                    </div>
                @endif
                @if($event->start_date->isFuture())
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-semibold border border-emerald-500/30">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        Upcoming
                    </span>
                @elseif($event->start_date->isToday())
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-wiz-accent/20 text-wiz-accent text-xs font-semibold border border-wiz-accent/30">
                        <span class="w-1.5 h-1.5 rounded-full bg-wiz-accent animate-pulse"></span>
                        Happening Today
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-white/10 text-white/60 text-xs font-semibold border border-white/20">
                        Past Event
                    </span>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Event Content -->
<section class="py-16 bg-white relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-3 gap-12">
            <!-- Main Content -->
            <div class="lg:col-span-2 scroll-reveal">
                @if($event->featured_image)
                    <div class="rounded-2xl overflow-hidden mb-8 shadow-lg border border-slate-100">
                        <img src="{{ $event->featured_image }}" alt="{{ $event->title }}" class="w-full h-auto object-cover">
                    </div>
                @endif

                <div class="prose prose-slate max-w-none">
                    @if($event->description)
                        <div class="text-slate-600 leading-relaxed whitespace-pre-line">
                            {{ $event->description }}
                        </div>
                    @else
                        <p class="text-slate-400 italic">No additional details provided for this event. Contact us for more information.</p>
                    @endif
                </div>

                @if($event->registration_link)
                    <div class="mt-10 p-6 bg-gradient-to-br from-wiz-primary/5 to-wiz-secondary/5 rounded-xl border border-wiz-primary/10">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-wiz-primary/10 flex items-center justify-center flex-shrink-0">
                                <i data-lucide="clipboard-list" class="w-6 h-6 text-wiz-primary"></i>
                            </div>
                            <div>
                                <h4 class="font-outfit font-bold text-lg text-slate-800">Interested in Attending?</h4>
                                <p class="text-slate-500 text-sm">Secure your spot by registering through the link below.</p>
                            </div>
                            <a href="{{ $event->registration_link }}" target="_blank" rel="noopener noreferrer"
                               class="ml-auto px-6 py-3 rounded-full gradient-bg text-white font-semibold text-sm hover:shadow-lg hover:scale-105 transition-all duration-300 whitespace-nowrap flex items-center gap-2">
                                Register Now
                                <i data-lucide="external-link" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Share -->
                <div class="mt-10 pt-8 border-t border-slate-100">
                    <div class="flex items-center gap-4">
                        <span class="text-slate-500 text-sm font-medium">Share this event:</span>
                        <a href="https://wa.me/?text={{ urlencode($event->title . ' - ' . route('frontpages.events.show', $event->slug)) }}"
                           target="_blank" rel="noopener noreferrer"
                           class="w-9 h-9 rounded-full bg-emerald-50 flex items-center justify-center text-emerald-600 hover:bg-emerald-100 transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('frontpages.events.show', $event->slug)) }}"
                           target="_blank" rel="noopener noreferrer"
                           class="w-9 h-9 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 hover:bg-blue-100 transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="https://twitter.com/intent/tweet?text={{ urlencode($event->title) }}&url={{ urlencode(route('frontpages.events.show', $event->slug)) }}"
                           target="_blank" rel="noopener noreferrer"
                           class="w-9 h-9 rounded-full bg-sky-50 flex items-center justify-center text-sky-600 hover:bg-sky-100 transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Event Details Card -->
                <div class="scroll-reveal bg-slate-50 rounded-2xl p-6 border border-slate-100">
                    <h3 class="font-outfit font-bold text-lg text-slate-800 mb-4">Event Details</h3>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-lg bg-wiz-primary/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i data-lucide="calendar" class="w-4 h-4 text-wiz-primary"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 font-medium">Date</p>
                                <p class="text-sm text-slate-800 font-medium">{{ $event->start_date->format('l, F d, Y') }}</p>
                                @if($event->end_date && $event->end_date->format('Y-m-d') !== $event->start_date->format('Y-m-d'))
                                    <p class="text-sm text-slate-600">to {{ $event->end_date->format('l, F d, Y') }}</p>
                                @endif
                            </div>
                        </li>

                        <li class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-lg bg-wiz-secondary/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i data-lucide="clock" class="w-4 h-4 text-wiz-secondary"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 font-medium">Time</p>
                                <p class="text-sm text-slate-800 font-medium">
                                    {{ $event->start_date->format('g:i A') }}
                                    @if($event->end_date)
                                        — {{ $event->end_date->format('g:i A') }}
                                    @endif
                                </p>
                            </div>
                        </li>

                        @if($event->location)
                        <li class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-lg bg-wiz-accent/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i data-lucide="map-pin" class="w-4 h-4 text-wiz-accent"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 font-medium">Location</p>
                                <p class="text-sm text-slate-800 font-medium">{{ $event->location }}</p>
                            </div>
                        </li>
                        @endif

                        <li class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-lg bg-wiz-success/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i data-lucide="tag" class="w-4 h-4 text-wiz-success"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 font-medium">Category</p>
                                <p class="text-sm text-slate-800 font-medium">{{ \App\Models\Event::categories()[$event->category] ?? $event->category }}</p>
                            </div>
                        </li>

                        <li class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-lg bg-wiz-warning/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i data-lucide="wifi" class="w-4 h-4 text-wiz-warning"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 font-medium">Event Type</p>
                                <p class="text-sm text-slate-800 font-medium">{{ \App\Models\Event::eventTypes()[$event->event_type] ?? $event->event_type }}</p>
                            </div>
                        </li>
                    </ul>

                    @if($event->registration_link)
                        <div class="mt-6 pt-4 border-t border-slate-200">
                            <a href="{{ $event->registration_link }}" target="_blank" rel="noopener noreferrer"
                               class="w-full px-6 py-3 rounded-xl gradient-bg text-white font-semibold text-sm hover:shadow-lg hover:scale-[1.02] transition-all duration-300 flex items-center justify-center gap-2">
                                <i data-lucide="clipboard-list" class="w-4 h-4"></i>
                                Register Now
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Contact Card -->
                <div class="scroll-reveal bg-gradient-to-br from-wiz-primary to-wiz-secondary rounded-2xl p-6 text-white">
                    <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center mb-4">
                        <i data-lucide="help-circle" class="w-5 h-5"></i>
                    </div>
                    <h4 class="font-outfit font-bold text-lg mb-2">Have Questions?</h4>
                    <p class="text-white/80 text-sm mb-4 leading-relaxed">
                        Reach out to us for more details about this event.
                    </p>
                    <a href="{{ route('frontpages.contact') }}" class="inline-flex items-center gap-2 text-white font-semibold text-sm hover:gap-3 transition-all">
                        Contact Us <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Events -->
@if($relatedEvents->count() > 0)
<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-10 scroll-reveal">
            <div>
                <span class="inline-block px-4 py-1.5 rounded-full bg-wiz-primary/10 text-wiz-primary font-medium text-sm mb-3">Related Events</span>
                <h2 class="font-outfit font-bold text-2xl text-slate-800">More <span class="gradient-text">Events</span> Like This</h2>
            </div>
            <a href="{{ route('frontpages.events') }}" class="text-wiz-primary font-medium text-sm hover:underline flex items-center gap-1">
                View All <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            @foreach($relatedEvents as $related)
                <a href="{{ route('frontpages.events.show', $related->slug) }}" class="scroll-reveal group bg-white rounded-2xl overflow-hidden border border-slate-100 hover:shadow-xl transition-all duration-300">
                    <div class="h-40 bg-gradient-to-br from-wiz-primary to-wiz-secondary relative overflow-hidden">
                        @if($related->featured_image)
                            <img src="{{ $related->featured_image }}" alt="{{ $related->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="absolute inset-0 flex items-center justify-center">
                                <i data-lucide="calendar" class="w-10 h-10 text-white/30"></i>
                            </div>
                        @endif
                        <div class="absolute top-3 left-3">
                            <span class="px-2.5 py-1 rounded-lg bg-white/20 backdrop-blur-sm text-white text-xs font-semibold">
                                {{ \App\Models\Event::categories()[$related->category] ?? $related->category }}
                            </span>
                        </div>
                    </div>
                    <div class="p-5">
                        <div class="flex items-center gap-1.5 text-slate-400 text-xs mb-2">
                            <i data-lucide="calendar" class="w-3 h-3"></i>
                            <span>{{ $related->start_date->format('M d, Y') }}</span>
                        </div>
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
    <div class="absolute inset-0 gradient-bg animate-gradient"></div>
    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.05\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 scroll-reveal">
        <div class="w-20 h-20 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center mx-auto mb-8">
            <i data-lucide="zap" class="w-10 h-10 text-white"></i>
        </div>
        <h2 class="font-outfit font-bold text-3xl sm:text-4xl lg:text-5xl text-white mb-6">Stay Connected</h2>
        <p class="text-white/80 text-lg mb-10 max-w-2xl mx-auto">
            Follow us on social media for the latest event announcements, STEAM tips, and inspiration.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="https://instagram.com/wizsteam" target="_blank" rel="noopener noreferrer"
               class="px-8 py-4 rounded-full bg-white text-wiz-primary font-bold text-lg hover:shadow-xl hover:scale-105 transition-all duration-300 flex items-center justify-center gap-2">
                <i data-lucide="instagram" class="w-5 h-5"></i>
                Follow Us
            </a>
            <a href="mailto:wizsteamnigeria@gmail.com"
               class="px-8 py-4 rounded-full bg-white/10 backdrop-blur-sm border border-white/30 text-white font-bold text-lg hover:bg-white/20 transition-all duration-300 flex items-center justify-center gap-2">
                <i data-lucide="mail" class="w-5 h-5"></i>
                Email Us
            </a>
        </div>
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

    gsap.from('.mesh-bg p, .mesh-bg .inline-flex', {
        opacity: 0,
        y: 30,
        duration: 1,
        ease: 'power3.out',
        delay: 0.4
    });
</script>
@endpush

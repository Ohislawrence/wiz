@extends('frontpages.layout')
@section('title', 'Contact Us - Wiz STEAM | Get in Touch with Our Team')
@section('meta_description', 'Contact Wiz STEAM for inquiries about our STEAM education programs, products, partnerships, and teacher training. We serve schools and students across Nigeria.')
@section('meta_keywords', 'contact Wiz STEAM, STEAM education Nigeria, partner with us, STEAM programs inquiry, teacher training contact, Wiz STEAM email, phone Nigeria')
@section('og_title', 'Contact Wiz STEAM - Get in Touch')
@section('og_description', 'Contact Wiz STEAM for inquiries about STEAM education programs, products, and partnerships across Nigeria.')

@push('structured-data')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@type": "ContactPage",
    "@id": "{{ route('frontpages.contact') }}#contact",
    "name": "Contact Wiz STEAM",
    "description": "Contact Wiz STEAM for inquiries about STEAM education programs and products.",
    "publisher": { "@id": "{{ url('/') }}#organization" },
    "breadcrumb": {
        "@type": "BreadcrumbList",
        "itemListElement": [
            { "@type": "ListItem", "position": 1, "name": "Home", "item": "{{ route('frontpages.home') }}" },
            { "@type": "ListItem", "position": 2, "name": "Contact", "item": "{{ route('frontpages.contact') }}" }
        ]
    }
}
</script>
@endpush

@section('content')

<!-- Hero Section -->
<section class="relative pt-32 pb-20 mesh-bg overflow-hidden">
    <!-- Background Blobs -->
    <div class="hero-blob w-96 h-96 bg-wiz-primary/20 top-0 -right-20"></div>
    <div class="hero-blob w-80 h-80 bg-wiz-secondary/20 top-20 left-0 animation-delay-2000"></div>
    <div class="hero-blob w-72 h-72 bg-wiz-accent/20 bottom-0 right-1/3 animation-delay-4000"></div>
    
    <!-- Grid Pattern -->
    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.03\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-50"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center max-w-3xl mx-auto">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white/90 text-sm font-medium mb-6">
                <span class="w-2 h-2 rounded-full bg-wiz-success animate-pulse"></span>
                Get in Touch
            </div>
            
            <h1 class="font-outfit font-bold text-4xl sm:text-5xl lg:text-6xl text-white leading-tight mb-6">
                Let's Start a <span class="gradient-text">Conversation</span>
            </h1>
            
            <p class="text-slate-300 text-lg sm:text-xl leading-relaxed">
                Whether you're a school looking to partner, a teacher seeking training, or a parent exploring STEAM for your child — we'd love to hear from you.
            </p>
        </div>
    </div>
</section>

<!-- Contact Info Cards -->
<section class="py-20 bg-white relative -mt-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Email -->
            <div class="scroll-reveal group bg-slate-50 rounded-2xl p-8 border border-slate-100 hover:shadow-xl hover:border-wiz-primary/20 transition-all duration-300 text-center">
                <div class="w-16 h-16 rounded-2xl bg-wiz-primary/10 flex items-center justify-center mx-auto mb-6 group-hover:bg-wiz-primary group-hover:scale-110 transition-all duration-300">
                    <i data-lucide="mail" class="w-8 h-8 text-wiz-primary group-hover:text-white transition-colors"></i>
                </div>
                <h3 class="font-outfit font-bold text-xl text-slate-800 mb-2">Email Us</h3>
                <p class="text-slate-500 mb-4 text-sm">Send us an email and we'll respond within 24 hours.</p>
                <a href="mailto:wizsteamnigeria@gmail.com" class="text-wiz-primary font-semibold hover:underline text-sm break-all">
                    wizsteamnigeria@gmail.com
                </a>
                <a href="mailto:wizsteammanagement@gmail.com" class="text-wiz-primary font-semibold hover:underline text-sm break-all">
                    wizsteammanagement@gmail.com
                </a>
            </div>

            <!-- Phone -->
            <div class="scroll-reveal group bg-slate-50 rounded-2xl p-8 border border-slate-100 hover:shadow-xl hover:border-wiz-secondary/20 transition-all duration-300 text-center">
                <div class="w-16 h-16 rounded-2xl bg-wiz-secondary/10 flex items-center justify-center mx-auto mb-6 group-hover:bg-wiz-secondary group-hover:scale-110 transition-all duration-300">
                    <i data-lucide="phone" class="w-8 h-8 text-wiz-secondary group-hover:text-white transition-colors"></i>
                </div>
                <h3 class="font-outfit font-bold text-xl text-slate-800 mb-2">Call Us</h3>
                <p class="text-slate-500 mb-4 text-sm">Available Monday to Friday, 9am - 5pm WAT.</p>
                <a href="tel:+2349074022886" class="text-wiz-secondary font-semibold hover:underline text-sm">
                    +234 907 402 2886
                </a>
                <a href="tel:+2349159748589" class="text-wiz-secondary font-semibold hover:underline text-sm">
                    0915 974 8589
                </a>
            </div>

            <!-- Social -->
            <div class="scroll-reveal group bg-slate-50 rounded-2xl p-8 border border-slate-100 hover:shadow-xl hover:border-wiz-accent/20 transition-all duration-300 text-center">
                <div class="w-16 h-16 rounded-2xl bg-wiz-accent/10 flex items-center justify-center mx-auto mb-6 group-hover:bg-wiz-accent group-hover:scale-110 transition-all duration-300">
                    <i data-lucide="share-2" class="w-8 h-8 text-wiz-accent group-hover:text-white transition-colors"></i>
                </div>
                <h3 class="font-outfit font-bold text-xl text-slate-800 mb-2">Follow Us</h3>
                <p class="text-slate-500 mb-4 text-sm">Stay updated with our latest programs and events.</p>
                <div class="flex justify-center gap-4">
                    <a href="https://instagram.com/wizsteam" target="_blank" class="w-10 h-10 rounded-full bg-wiz-primary/10 flex items-center justify-center hover:bg-wiz-primary hover:text-white text-wiz-primary transition-all">
                        <i data-lucide="instagram" class="w-5 h-5"></i>
                    </a>
                    <a href="https://www.instagram.com/chim.bit_robotics_kits/" target="_blank" class="w-10 h-10 rounded-full bg-wiz-primary/10 flex items-center justify-center hover:bg-wiz-primary hover:text-white text-wiz-primary transition-all">
                        <i data-lucide="instagram" class="w-5 h-5"></i>
                    </a>
                    <a href="https://youtube.com/@WizSTEAMNigeria" target="_blank" class="w-10 h-10 rounded-full bg-red-500/10 flex items-center justify-center hover:bg-red-500 hover:text-white text-red-500 transition-all">
                        <i data-lucide="youtube" class="w-5 h-5"></i>
                    </a>
                    <a href="mailto:wizsteamnigeria@gmail.com" class="w-10 h-10 rounded-full bg-wiz-accent/10 flex items-center justify-center hover:bg-wiz-accent hover:text-white text-wiz-accent transition-all">
                        <i data-lucide="mail" class="w-5 h-5"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form + Info -->
<section class="py-24 bg-slate-50 relative overflow-hidden">
    <div class="absolute top-0 left-0 w-1/3 h-full bg-wiz-primary/5"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-5 gap-12">
            <!-- Form -->
            <div class="lg:col-span-3 scroll-reveal">
                <span class="inline-block px-4 py-1.5 rounded-full bg-wiz-primary/10 text-wiz-primary font-medium text-sm mb-4">Send a Message</span>
                <h2 class="font-outfit font-bold text-3xl sm:text-4xl text-slate-800 mb-2">Get in <span class="gradient-text">Touch</span></h2>
                <p class="text-slate-500 mb-8">Fill out the form below and our team will get back to you as soon as possible.</p>

                <form action="{{ route('frontpages.contact.submit') }}" method="POST" class="bg-white rounded-2xl p-8 shadow-sm border border-slate-100" id="contact-form">
                    @csrf
                    
                    <div class="grid sm:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="first_name" class="block text-sm font-medium text-slate-700 mb-2">First Name</label>
                            <input type="text" id="first_name" name="first_name" required value="{{ old('first_name') }}"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-wiz-primary focus:ring-2 focus:ring-wiz-primary/20 outline-none transition-all text-slate-800 placeholder-slate-400"
                                placeholder="John">
                        </div>
                        <div>
                            <label for="last_name" class="block text-sm font-medium text-slate-700 mb-2">Last Name</label>
                            <input type="text" id="last_name" name="last_name" required value="{{ old('last_name') }}"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-wiz-primary focus:ring-2 focus:ring-wiz-primary/20 outline-none transition-all text-slate-800 placeholder-slate-400"
                                placeholder="Doe">
                        </div>
                    </div>

                    <div class="mb-6">
                        <label for="email" class="block text-sm font-medium text-slate-700 mb-2">Email Address</label>
                        <input type="email" id="email" name="email" required value="{{ old('email') }}"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-wiz-primary focus:ring-2 focus:ring-wiz-primary/20 outline-none transition-all text-slate-800 placeholder-slate-400"
                            placeholder="john@school.edu.ng">
                    </div>

                    <div class="mb-6">
                        <label for="phone" class="block text-sm font-medium text-slate-700 mb-2">Phone Number</label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-wiz-primary focus:ring-2 focus:ring-wiz-primary/20 outline-none transition-all text-slate-800 placeholder-slate-400"
                            placeholder="+234 800 000 0000">
                    </div>

                    <div class="mb-6">
                        <label for="subject" class="block text-sm font-medium text-slate-700 mb-2">Subject</label>
                        <select id="subject" name="subject" required
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-wiz-primary focus:ring-2 focus:ring-wiz-primary/20 outline-none transition-all text-slate-800 bg-white">
                            <option value="" disabled {{ old('subject', request('subject')) ? '' : 'selected' }}>Select a subject</option>
                            <option value="school-partnership" {{ old('subject', request('subject')) == 'school-partnership' ? 'selected' : '' }}>School Partnership</option>
                            <option value="teacher-training" {{ old('subject', request('subject')) == 'teacher-training' ? 'selected' : '' }}>Teacher Training</option>
                            <option value="steam-camp" {{ old('subject', request('subject')) == 'steam-camp' ? 'selected' : '' }}>STEAM Camp Enrollment</option>
                            <option value="product-inquiry" {{ old('subject', request('subject')) == 'product-inquiry' ? 'selected' : '' }}>Product Inquiry</option>
                            <option value="competition" {{ old('subject', request('subject')) == 'competition' ? 'selected' : '' }}>Competition Registration</option>
                            <option value="general" {{ old('subject', request('subject')) == 'general' ? 'selected' : '' }}>General Inquiry</option>
                        </select>
                    </div>

                    <div class="mb-6">
                        <label for="message" class="block text-sm font-medium text-slate-700 mb-2">Message</label>
                        <textarea id="message" name="message" rows="5" required
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-wiz-primary focus:ring-2 focus:ring-wiz-primary/20 outline-none transition-all text-slate-800 placeholder-slate-400 resize-none"
                            placeholder="Tell us about your school, your needs, or how you'd like to partner with Wiz STEAM...">{{ old('message') }}</textarea>
                    </div>

                    <button type="submit" class="w-full px-8 py-4 rounded-xl gradient-bg text-white font-semibold text-lg hover:shadow-lg hover:shadow-wiz-primary/30 transition-all duration-300 flex items-center justify-center gap-2 group">
                        Send Message
                        <i data-lucide="send" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                    </button>
                </form>
            </div>

            <!-- Sidebar Info -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Working Hours -->
                <div class="scroll-reveal bg-white rounded-2xl p-8 shadow-sm border border-slate-100">
                    <div class="w-12 h-12 rounded-xl bg-wiz-warning/10 flex items-center justify-center mb-4">
                        <i data-lucide="clock" class="w-6 h-6 text-wiz-warning"></i>
                    </div>
                    <h3 class="font-outfit font-bold text-xl text-slate-800 mb-4">Working Hours</h3>
                    <ul class="space-y-3">
                        <li class="flex justify-between items-center text-sm">
                            <span class="text-slate-500">Monday - Friday</span>
                            <span class="text-slate-800 font-medium">9:00 AM - 5:00 PM</span>
                        </li>
                        <li class="flex justify-between items-center text-sm">
                            <span class="text-slate-500">Saturday</span>
                            <span class="text-slate-800 font-medium">10:00 AM - 2:00 PM</span>
                        </li>
                        <li class="flex justify-between items-center text-sm">
                            <span class="text-slate-500">Sunday</span>
                            <span class="text-slate-400">Closed</span>
                        </li>
                    </ul>
                </div>

                <!-- Quick Links -->
                <div class="scroll-reveal bg-white rounded-2xl p-8 shadow-sm border border-slate-100">
                    <div class="w-12 h-12 rounded-xl bg-wiz-success/10 flex items-center justify-center mb-4">
                        <i data-lucide="link" class="w-6 h-6 text-wiz-success"></i>
                    </div>
                    <h3 class="font-outfit font-bold text-xl text-slate-800 mb-4">Quick Links</h3>
                    <ul class="space-y-3">
                        <li>
                            <a href="{{ route('frontpages.programs') }}" class="flex items-center gap-3 text-slate-600 hover:text-wiz-primary transition-colors group">
                                <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 group-hover:text-wiz-primary transition-colors"></i>
                                <span class="text-sm">Explore Programs</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('frontpages.about') }}" class="flex items-center gap-3 text-slate-600 hover:text-wiz-primary transition-colors group">
                                <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 group-hover:text-wiz-primary transition-colors"></i>
                                <span class="text-sm">About Wiz STEAM</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('frontpages.blogs.index') }}" class="flex items-center gap-3 text-slate-600 hover:text-wiz-primary transition-colors group">
                                <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 group-hover:text-wiz-primary transition-colors"></i>
                                <span class="text-sm">Read Our Blog</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- FAQ Teaser -->
                <div class="scroll-reveal bg-wiz-primary rounded-2xl p-8 text-white">
                    <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center mb-4">
                        <i data-lucide="help-circle" class="w-6 h-6 text-white"></i>
                    </div>
                    <h3 class="font-outfit font-bold text-xl mb-2">Have Questions?</h3>
                    <p class="text-white/80 text-sm mb-4 leading-relaxed">
                        Check out our frequently asked questions or reach out directly. We're here to help!
                    </p>
                    <a href="#" class="inline-flex items-center gap-2 text-white font-semibold text-sm hover:gap-3 transition-all">
                        View FAQ <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-0 bg-white">
    <div class="relative h-96 w-full bg-slate-100 overflow-hidden">
        <!-- Decorative Map Placeholder -->
        <div class="absolute inset-0 bg-slate-200 flex items-center justify-center">
            <div class="text-center">
                <div class="w-16 h-16 rounded-full bg-wiz-primary/20 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="map-pin" class="w-8 h-8 text-wiz-primary"></i>
                </div>
                <h3 class="font-outfit font-bold text-xl text-slate-800 mb-2">Wiz STEAM Nigeria</h3>
                <p class="text-slate-500">Based in Nigeria, serving schools nationwide</p>
                <p class="text-slate-400 text-sm mt-2">Replace with Google Maps embed or Leaflet map</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-24 relative overflow-hidden">
    <div class="absolute inset-0 gradient-bg animate-gradient"></div>
    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.05\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 scroll-reveal">
        <div class="w-20 h-20 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center mx-auto mb-8">
            <i data-lucide="message-circle" class="w-10 h-10 text-white"></i>
        </div>
        <h2 class="font-outfit font-bold text-3xl sm:text-4xl lg:text-5xl text-white mb-6">Prefer to Email Directly?</h2>
        <p class="text-white/80 text-lg mb-10 max-w-2xl mx-auto">
            You can also reach us directly at <a href="mailto:wizsteamnigeria@gmail.com" class="underline hover:text-white transition-colors">wizsteamnigeria@gmail.com</a> or call <a href="tel:+2349074022886" class="underline hover:text-white transition-colors">+234 907 402 2886</a>
        </p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="mailto:wizsteamnigeria@gmail.com" class="px-8 py-4 rounded-full bg-white text-wiz-primary font-bold text-lg hover:shadow-xl hover:scale-105 transition-all duration-300 flex items-center justify-center gap-2">
                <i data-lucide="mail" class="w-5 h-5"></i>
                Send Email
            </a>
            <a href="tel:+2349074022886" class="px-8 py-4 rounded-full bg-white/10 backdrop-blur-sm border border-white/30 text-white font-bold text-lg hover:bg-white/20 transition-all duration-300 flex items-center justify-center gap-2">
                <i data-lucide="phone" class="w-5 h-5"></i>
                Call Now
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

    // Form input focus effects
    document.querySelectorAll('input, textarea, select').forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('scale-[1.02]');
        });
        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('scale-[1.02]');
        });
    });

    // Toast notification
    @if(session('success') || session('error') || $errors->any())
        document.addEventListener('DOMContentLoaded', function() {
            const toast = document.createElement('div');
            toast.id = 'toast-notification';
            
            @if(session('success'))
                toast.className = 'fixed top-24 right-6 z-[100] flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl px-5 py-4 shadow-lg shadow-emerald-200/50';
                toast.innerHTML = `
                    <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-sm">Message Sent!</p>
                        <p class="text-emerald-600 text-xs">{{ session('success') }}</p>
                    </div>
                    <button onclick="dismissToast()" class="ml-2 text-emerald-400 hover:text-emerald-600 transition-colors flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                `;
            @elseif(session('error'))
                toast.className = 'fixed top-24 right-6 z-[100] flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 rounded-xl px-5 py-4 shadow-lg shadow-red-200/50';
                toast.innerHTML = `
                    <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-sm">Something went wrong</p>
                        <p class="text-red-600 text-xs">{{ session('error') }}</p>
                    </div>
                    <button onclick="dismissToast()" class="ml-2 text-red-400 hover:text-red-600 transition-colors flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                `;
            @else
                toast.className = 'fixed top-24 right-6 z-[100] flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 rounded-xl px-5 py-4 shadow-lg shadow-red-200/50';
                let errorsHtml = '<ul class="list-disc list-inside text-xs space-y-0.5">';
                @foreach($errors->all() as $error)
                    errorsHtml += '<li>{{ $error }}</li>';
                @endforeach
                errorsHtml += '</ul>';
                toast.innerHTML = `
                    <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-sm">Please fix the following:</p>
                        ${errorsHtml}
                    </div>
                    <button onclick="dismissToast()" class="ml-2 text-red-400 hover:text-red-600 transition-colors flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                `;
            @endif

            document.body.appendChild(toast);

            // Animate in
            gsap.fromTo(toast, 
                { x: 100, opacity: 0 }, 
                { x: 0, opacity: 1, duration: 0.5, ease: 'power3.out' }
            );

            // Auto-dismiss after 5 seconds
            const autoDismiss = setTimeout(dismissToast, 5000);

            // Dismiss function
            window.dismissToast = function() {
                clearTimeout(autoDismiss);
                gsap.to(toast, { 
                    x: 100, opacity: 0, duration: 0.4, ease: 'power3.in',
                    onComplete: () => toast.remove() 
                });
            };

            // Dismiss on click outside
            toast.addEventListener('mouseenter', () => clearTimeout(autoDismiss));
            toast.addEventListener('mouseleave', () => setTimeout(dismissToast, 3000));
        });
    @endif
</script>
@endpush
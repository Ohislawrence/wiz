<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) ?? 'en' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Primary Meta Tags --}}
    <title>@yield('title', 'Wiz STEAM - Nurturing 21st Century Skills in Young Minds')</title>
    <meta name="description" content="@yield('meta_description', 'Wiz STEAM provides cutting-edge STEAM Education training and products for K-12 teachers and students across Nigeria. We offer robotics, coding, AI, and 21st-century skills development programs for schools and educators.')">
    <meta name="keywords" content="@yield('meta_keywords', 'STEAM education Nigeria, robotics for kids Nigeria, coding for children, teacher training Nigeria, Wiz STEAM, 21st century skills, K-12 STEM education, educational technology Nigeria, smart start STEAM, chimbit robotics kit')">
    <meta name="author" content="Wiz STEAM by Educational Resource Concept">
    <meta name="robots" content="@yield('meta_robots', 'index, follow')">
    <meta name="theme-color" content="#0EA5E9">
    <meta name="application-name" content="Wiz STEAM">
    <meta name="generator" content="Wiz STEAM CMS">

    {{-- Canonical URL --}}
    <link rel="canonical" href="@yield('canonical_url', url()->current())">

    {{-- Open Graph / Facebook --}}
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('og_title', 'Wiz STEAM - Nurturing 21st Century Skills in Young Minds')">
    <meta property="og:description" content="@yield('og_description', 'Wiz STEAM provides cutting-edge STEAM Education training and products for K-12 teachers and students across Nigeria.')">
    <meta property="og:url" content="@yield('canonical_url', url()->current())">
    <meta property="og:site_name" content="Wiz STEAM">
    <meta property="og:locale" content="en_NG">
    <meta property="og:image" content="@yield('og_image', asset('images/logo/og-image.png'))">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Wiz STEAM - Nurturing 21st Century Skills">

    {{-- Twitter Cards --}}
    <meta name="twitter:card" content="@yield('twitter_card', 'summary_large_image')">
    <meta name="twitter:title" content="@yield('og_title', 'Wiz STEAM - Nurturing 21st Century Skills in Young Minds')">
    <meta name="twitter:description" content="@yield('og_description', 'Wiz STEAM provides cutting-edge STEAM Education training and products for K-12 teachers and students across Nigeria.')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/logo/og-image.png'))">
    <meta name="twitter:site" content="@WizSTEAM">
    <meta name="twitter:creator" content="@WizSTEAM">

    {{-- Hreflang Tags --}}
    <link rel="alternate" href="{{ url()->current() }}" hreflang="en">
    <link rel="alternate" href="{{ url()->current() }}" hreflang="x-default">

        {{-- JSON-LD Structured Data --}}
        <script type="application/ld+json">
        {
            "@@context": "https://schema.org",
            "@type": "Organization",
            "@id": "{{ url('/') }}#organization",
            "name": "Wiz STEAM",
            "alternateName": "Wiz STEAM by Educational Resource Concept",
            "url": "{{ url('/') }}",
            "logo": {
                "@type": "ImageObject",
                "url": "{{ asset('images/logo/favicon.png') }}",
                "width": 40,
                "height": 40
            },
            "description": "Wiz STEAM provides STEAM Education training and products for K-12 teachers and students to nurture 21st-century skills.",
            "foundingDate": "2019",
            "contactPoint": {
                "@type": "ContactPoint",
                "telephone": "+234-907-402-2886",
                "contactType": "customer service",
                "email": "wizsteamnigeria@gmail.com",
                "availableLanguage": ["English"]
            },
            "sameAs": [
                "https://instagram.com/wizsteam",
                "https://www.instagram.com/chim.bit_robotics_kits/",
                "https://youtube.com/@WizSTEAMNigeria"
            ],
            "address": {
                "@type": "PostalAddress",
                "addressCountry": "NG"
            }
        }
        </script>

        <script type="application/ld+json">
        {
            "@@context": "https://schema.org",
            "@type": "WebSite",
            "@id": "{{ url('/') }}#website",
            "url": "{{ url('/') }}",
            "name": "Wiz STEAM",
            "description": "STEAM Education training and products for K-12 teachers and students.",
            "publisher": { "@id": "{{ url('/') }}#organization" },
            "inLanguage": "en",
            "potentialAction": {
                "@type": "SearchAction",
                "target": {
                    "@type": "EntryPoint",
                    "urlTemplate": "{{ url('/') }}/search?q={search_term_string}"
                },
                "query-input": "required name=search_term_string"
            }
        }
        </script>

    @stack('structured-data')

    {{-- Favicon & App Icons --}}
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo/favicon.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/logo/favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo/favicon.png') }}">
    <meta name="msapplication-TileColor" content="#0EA5E9">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Lucide Icons (deferred) --}}
    <script src="https://unpkg.com/lucide@latest" defer></script>

    {{-- GSAP (deferred) --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js" defer></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'outfit': ['Outfit', 'sans-serif'],
                        'inter': ['Inter', 'sans-serif'],
                    },
                    colors: {
                        'wiz': {
                            primary: '#0EA5E9',
                            secondary: '#10B981',
                            accent: '#EC4899',
                            dark: '#0F172A',
                            light: '#F8FAFC',
                            success: '#22C55E',
                            warning: '#EAB308',
                        }
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'float-delayed': 'float 6s ease-in-out 3s infinite',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'gradient': 'gradient 8s ease infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-20px)' },
                        },
                        gradient: {
                            '0%, 100%': { backgroundPosition: '0% 50%' },
                            '50%': { backgroundPosition: '100% 50%' },
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Outfit', sans-serif; }

        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .glass-dark {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .gradient-text {
            color: #0EA5E9;
        }

        .gradient-bg {
            background: #0EA5E9;
        }

        .mesh-bg {
            background-color: #0F172A;
            background-image: url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%2338BDF8' stroke-opacity='0.07'%3E%3Cpath d='M40 0H0V40'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 40px 40px;
        }

        .hero-blob {
            position: absolute;
            border-radius: 50%;
            border: 1px solid rgba(56, 189, 248, 0.18);
            opacity: 0.5;
            animation: float 8s ease-in-out infinite;
        }

        .stat-card { transition: all 0.3s ease; }
        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(14, 165, 233, 0.22);
        }

        .service-card { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
        .service-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 25px 50px rgba(14, 165, 233, 0.18);
        }

        .nav-link { position: relative; }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: #0EA5E9;
            transition: width 0.3s ease;
        }
        .nav-link:hover::after { width: 100%; }

        .scroll-reveal {
            opacity: 0;
            transform: translateY(30px);
        }

        /* Skip to content link for accessibility */
        .skip-link {
            position: absolute;
            top: -100%;
            left: 0;
            z-index: 1000;
            padding: 8px 16px;
            background: #0EA5E9;
            color: white;
            text-decoration: none;
            transition: top 0.2s;
        }
        .skip-link:focus { top: 0; }

        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0F172A; }
        ::-webkit-scrollbar-thumb { background: #0EA5E9; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #10B981; }

        /* Respect reduced motion preferences */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
            .scroll-reveal { opacity: 1; transform: none; }
        }
    </style>

    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 antialiased overflow-x-hidden">

    {{-- Skip Navigation for Accessibility --}}
    <a href="#main-content" class="skip-link" aria-label="Skip to main content">Skip to main content</a>

    {{-- Navigation --}}
    <nav id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-500" role="navigation" aria-label="Main navigation">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                {{-- Logo --}}
                <a href="{{ route('frontpages.home') }}" class="flex items-center gap-3 group" aria-label="Wiz STEAM - Go to homepage">
                    <div class="w-10 h-10 rounded-xl overflow-hidden flex-shrink-0">
                        <img src="{{ asset('images/logo/favicon.png') }}" alt="Wiz STEAM Logo" class="w-full h-full object-contain" width="40" height="40">
                    </div>
                    <span class="font-outfit font-bold text-2xl text-white group-hover:gradient-text transition-all" aria-hidden="true">Wiz<span class="font-light">STEAM</span></span>
                </a>

                {{-- Desktop Menu --}}
                <div class="hidden md:flex items-center gap-8">
                                        <a href="{{ route('frontpages.home') }}" class="nav-link text-white/90 hover:text-white font-medium text-sm transition-colors" {{ request()->routeIs('frontpages.home') ? 'aria-current="page"' : '' }}>Home</a>
                    <a href="{{ route('frontpages.about') }}" class="nav-link text-white/90 hover:text-white font-medium text-sm transition-colors" {{ request()->routeIs('frontpages.about') ? 'aria-current="page"' : '' }}>About</a>
                    <a href="{{ route('frontpages.events') }}" class="nav-link text-white/90 hover:text-white font-medium text-sm transition-colors" {{ request()->routeIs('frontpages.events*') ? 'aria-current="page"' : '' }}>Events</a>
                    <a href="{{ route('frontpages.programs') }}" class="nav-link text-white/90 hover:text-white font-medium text-sm transition-colors" {{ request()->routeIs('frontpages.programs') ? 'aria-current="page"' : '' }}>Programs</a>
                    <a href="{{ route('frontpages.blogs.index') }}" class="nav-link text-white/90 hover:text-white font-medium text-sm transition-colors" {{ request()->routeIs('frontpages.blogs.*') ? 'aria-current="page"' : '' }}>Blog</a>
                    <a href="{{ route('frontpages.products') }}" class="nav-link text-white/90 hover:text-white font-medium text-sm transition-colors" {{ request()->routeIs('frontpages.products') ? 'aria-current="page"' : '' }}>Products</a>
                    <a href="{{ route('frontpages.contact') }}" class="nav-link text-white/90 hover:text-white font-medium text-sm transition-colors" {{ request()->routeIs('frontpages.contact') ? 'aria-current="page"' : '' }}>Contact</a>
                </div>

                {{-- CTA Button --}}
                <div class="hidden md:flex items-center gap-4">
                    <a href="{{ route('frontpages.cart') }}" class="relative p-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white hover:bg-white hover:text-wiz-dark transition-all duration-300" aria-label="View cart">
                        <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                        @if(session('cart'))
                            <span class="absolute -top-1 -right-1 w-5 h-5 rounded-full bg-wiz-accent text-white text-xs font-bold flex items-center justify-center">{{ array_sum(session('cart')) }}</span>
                        @endif
                    </a>
                    <a href="{{ route('frontpages.contact') }}" class="px-6 py-2.5 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white font-medium text-sm hover:bg-white hover:text-wiz-dark transition-all duration-300" aria-label="Get Started - Contact us">
                        Get Started
                    </a>
                </div>

                {{-- Mobile Menu Button --}}
                <button id="mobile-menu-btn" class="md:hidden text-white p-2" aria-label="Toggle mobile menu" aria-expanded="false" aria-controls="mobile-menu">
                    <i data-lucide="menu" class="w-6 h-6" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div id="mobile-menu" class="hidden md:hidden glass-dark mx-4 rounded-2xl mt-2 p-6" role="menu" aria-label="Mobile navigation">
            <div class="flex flex-col gap-4">
                                <a href="{{ route('frontpages.home') }}" class="text-white/90 hover:text-white font-medium py-2" role="menuitem">Home</a>
                <a href="{{ route('frontpages.about') }}" class="text-white/90 hover:text-white font-medium py-2" role="menuitem">About</a>
                <a href="{{ route('frontpages.events') }}" class="text-white/90 hover:text-white font-medium py-2" role="menuitem">Events</a>
                <a href="{{ route('frontpages.programs') }}" class="text-white/90 hover:text-white font-medium py-2" role="menuitem">Programs</a>
                <a href="{{ route('frontpages.products') }}" class="text-white/90 hover:text-white font-medium py-2" role="menuitem">Products</a>
                <a href="{{ route('frontpages.blogs.index') }}" class="text-white/90 hover:text-white font-medium py-2" role="menuitem">Blog</a>
                <a href="{{ route('frontpages.contact') }}" class="text-white/90 hover:text-white font-medium py-2" role="menuitem">Contact</a>
                <a href="{{ route('frontpages.contact') }}" class="mt-2 px-6 py-3 rounded-full gradient-bg text-white font-medium text-center" role="menuitem">Get Started</a>
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main id="main-content" role="main">
        @yield('content')
    </main>

        {{-- Footer --}}
    <footer class="bg-wiz-dark text-white pt-20 pb-8 relative overflow-hidden" role="contentinfo" aria-label="Site footer">
        {{-- Background decoration --}}
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-wiz-primary/10 rounded-full blur-3xl" aria-hidden="true"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-wiz-secondary/10 rounded-full blur-3xl" aria-hidden="true"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
                {{-- Brand --}}
                <div class="lg:col-span-1">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 rounded-xl overflow-hidden flex-shrink-0">
                            <img src="{{ asset('images/logo/favicon.png') }}" alt="Wiz STEAM Logo" class="w-full h-full object-contain" width="40" height="40" loading="lazy">
                        </div>
                        <span class="font-outfit font-bold text-2xl" aria-label="Wiz STEAM brand">Wiz<span class="font-light">STEAM</span></span>
                    </div>
                    <p class="text-slate-400 text-sm leading-relaxed mb-6">
                        Nurturing 21st century skills in young minds through STEAM education, transforming them into inventors and innovators for the future.
                    </p>
                    <div class="flex gap-4">
                        <a href="https://instagram.com/wizsteam" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-wiz-primary transition-colors" aria-label="Follow Wiz STEAM on Instagram">
                            <i data-lucide="instagram" class="w-5 h-5" aria-hidden="true"></i>
                        </a>
                        <a href="https://www.instagram.com/chim.bit_robotics_kits/" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-wiz-primary transition-colors" aria-label="Follow chim.bit Robotics Kits on Instagram">
                            <i data-lucide="instagram" class="w-5 h-5" aria-hidden="true"></i>
                        </a>
                        <a href="https://youtube.com/@WizSTEAMNigeria" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-red-500 transition-colors" aria-label="Subscribe to Wiz STEAM on YouTube">
                            <i data-lucide="youtube" class="w-5 h-5" aria-hidden="true"></i>
                        </a>
                        <a href="mailto:wizsteamnigeria@gmail.com" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-wiz-accent transition-colors" aria-label="Send email to Wiz STEAM">
                            <i data-lucide="mail" class="w-5 h-5" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>

                {{-- Quick Links --}}
                <div>
                    <h4 class="font-outfit font-semibold text-lg mb-6">Quick Links</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ route('frontpages.about') }}" class="text-slate-400 hover:text-white transition-colors text-sm" aria-label="About Wiz STEAM">About Us</a></li>
                        <li><a href="{{ route('frontpages.events') }}" class="text-slate-400 hover:text-white transition-colors text-sm" aria-label="View upcoming events">Events</a></li>
                        <li><a href="{{ route('frontpages.programs') }}" class="text-slate-400 hover:text-white transition-colors text-sm" aria-label="View our STEAM programs">Programs</a></li>
                        <li><a href="{{ route('frontpages.products') }}" class="text-slate-400 hover:text-white transition-colors text-sm" aria-label="Browse STEAM products">Products</a></li>
                        <li><a href="{{ route('frontpages.blogs.index') }}" class="text-slate-400 hover:text-white transition-colors text-sm" aria-label="Read our blog">Blog</a></li>
                        <li><a href="{{ route('frontpages.contact') }}" class="text-slate-400 hover:text-white transition-colors text-sm" aria-label="Contact Wiz STEAM">Contact</a></li>
                        
                    </ul>
                </div>

                {{-- Legal --}}
                <div>
                    <h4 class="font-outfit font-semibold text-lg mb-6">Legal</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ route('frontpages.privacy') }}" class="text-slate-400 hover:text-white transition-colors text-sm" aria-label="Read our Privacy Policy">Privacy Policy</a></li>
                        <li><a href="{{ route('frontpages.terms') }}" class="text-slate-400 hover:text-white transition-colors text-sm" aria-label="Read our Terms of Service">Terms of Service</a></li>
                        <li><a href="{{ route('frontpages.contact') }}" class="text-slate-400 hover:text-white transition-colors text-sm" aria-label="Cookie settings">Cookie Policy</a></li>
                    </ul>
                </div>

                {{-- Contact --}}
                <div>
                    <h4 class="font-outfit font-semibold text-lg mb-6">Contact Us</h4>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <i data-lucide="mail" class="w-5 h-5 text-wiz-primary mt-0.5" aria-hidden="true"></i>
                            <a href="mailto:wizsteamnigeria@gmail.com" class="text-slate-400 text-sm hover:text-white transition-colors" aria-label="Email us at wizsteamnigeria@gmail.com">wizsteamnigeria@gmail.com</a>
                        </li>
                        <li class="flex items-start gap-3">
                            <i data-lucide="mail" class="w-5 h-5 text-wiz-primary mt-0.5" aria-hidden="true"></i>
                            <a href="mailto:wizsteammanagement@gmail.com" class="text-slate-400 text-sm hover:text-white transition-colors" aria-label="Email us at wizsteammanagement@gmail.com">wizsteammanagement@gmail.com</a>
                        </li>
                        <li class="flex items-start gap-3">
                            <i data-lucide="phone" class="w-5 h-5 text-wiz-primary mt-0.5" aria-hidden="true"></i>
                            <a href="tel:+2349074022886" class="text-slate-400 text-sm hover:text-white transition-colors" aria-label="Call us at +234 907 402 2886">+234 907 402 2886</a>
                        </li>
                        <li class="flex items-start gap-3">
                            <i data-lucide="phone" class="w-5 h-5 text-wiz-primary mt-0.5" aria-hidden="true"></i>
                            <a href="tel:+2349159748589" class="text-slate-400 text-sm hover:text-white transition-colors" aria-label="Call us at 0915 974 8589">0915 974 8589</a>
                        </li>
                        <li class="flex items-start gap-3">
                            <i data-lucide="map-pin" class="w-5 h-5 text-wiz-primary mt-0.5" aria-hidden="true"></i>
                            <span class="text-slate-400 text-sm">Nigeria</span>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Bottom Bar --}}
            <div class="border-t border-white/10 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-slate-500 text-sm">&copy; {{ date('Y') }} Wiz STEAM by Educational Resource Concept. All rights reserved.</p>
                <nav class="flex gap-6" aria-label="Footer legal links">
                    <a href="{{ route('frontpages.privacy') }}" class="text-slate-500 hover:text-white text-sm transition-colors" aria-label="Privacy Policy">Privacy Policy</a>
                    <a href="{{ route('frontpages.terms') }}" class="text-slate-500 hover:text-white text-sm transition-colors" aria-label="Terms of Service">Terms of Service</a>
                </nav>
            </div>
        </div>
    </footer>

        {{-- Core Scripts (non-blocking) --}}
        @verbatim
        <script>
            // Wait for DOM before initializing
            document.addEventListener('DOMContentLoaded', function() {
                // Initialize Lucide Icons
                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }

                // Navbar scroll effect
                const navbar = document.getElementById('navbar');
                if (navbar) {
                    let lastScroll = 0;
                    window.addEventListener('scroll', function() {
                        const currentScroll = window.pageYOffset;
                        if (currentScroll > 50) {
                            navbar.classList.add('glass-dark', 'shadow-lg');
                            navbar.classList.remove('bg-transparent');
                        } else {
                            navbar.classList.remove('glass-dark', 'shadow-lg');
                            navbar.classList.add('bg-transparent');
                        }
                        lastScroll = currentScroll;
                    }, { passive: true });
                }

                // Mobile menu toggle
                const mobileMenuBtn = document.getElementById('mobile-menu-btn');
                const mobileMenu = document.getElementById('mobile-menu');
                if (mobileMenuBtn && mobileMenu) {
                    mobileMenuBtn.addEventListener('click', function() {
                        const isHidden = mobileMenu.classList.contains('hidden');
                        mobileMenu.classList.toggle('hidden');
                        mobileMenuBtn.setAttribute('aria-expanded', !isHidden);
                        const icon = mobileMenuBtn.querySelector('i[data-lucide]');
                        if (icon) {
                            icon.setAttribute('data-lucide', isHidden ? 'x' : 'menu');
                            if (typeof lucide !== 'undefined') lucide.createIcons();
                        }
                    });
                }
            });

            // GSAP Animations - lazy init on window load
            function initGSAP() {
                if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') {
                    setTimeout(initGSAP, 500);
                    return;
                }

                gsap.registerPlugin(ScrollTrigger);

                // Scroll reveal animations
                gsap.utils.toArray('.scroll-reveal').forEach(function(element) {
                    gsap.to(element, {
                        scrollTrigger: {
                            trigger: element,
                            start: 'top 85%',
                            toggleActions: 'play none none reverse'
                        },
                        opacity: 1,
                        y: 0,
                        duration: 0.8,
                        ease: 'power3.out'
                    });
                });

                // Counter animation
                function animateCounter(element, target, duration) {
                    if (!duration) duration = 2000;
                    var start = 0;
                    var increment = target / (duration / 16);
                    var timer = setInterval(function() {
                        start += increment;
                        if (start >= target) {
                            element.textContent = target.toLocaleString();
                            clearInterval(timer);
                        } else {
                            element.textContent = Math.floor(start).toLocaleString();
                        }
                    }, 16);
                }

                // Stat counters trigger
                var statSection = document.getElementById('stats-section');
                if (statSection) {
                    ScrollTrigger.create({
                        trigger: statSection,
                        start: 'top 80%',
                        onEnter: function() {
                            document.querySelectorAll('.counter').forEach(function(counter) {
                                var target = parseInt(counter.dataset.target);
                                animateCounter(counter, target);
                            });
                        },
                        once: true
                    });
                }
            }

            // Initialize GSAP when page is fully loaded
            if (document.readyState === 'complete') {
                initGSAP();
            } else {
                window.addEventListener('load', initGSAP);
            }
        </script>
        @endverbatim

    @stack('scripts')

    {{-- Floating WhatsApp Chat Button --}}
    <a href="https://wa.me/2349074022886?text=Hi%20Wiz%20STEAM!%20I%27d%20like%20to%20learn%20more%20about%20your%20programs."
       target="_blank"
       rel="noopener noreferrer"
       id="whatsapp-btn"
       class="fixed bottom-6 right-6 z-50 flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white rounded-full shadow-lg hover:shadow-xl transition-all duration-300 group"
       aria-label="Chat with us on WhatsApp">
        <div class="flex items-center justify-center w-14 h-14">
            <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
            </svg>
        </div>
        <span class="max-w-0 overflow-hidden group-hover:max-w-xs group-hover:pr-4 transition-all duration-300 text-sm font-medium whitespace-nowrap">
            Chat with us
        </span>
    </a>

    <style>
        #whatsapp-btn {
            animation: whatsapp-bounce 2s ease-in-out infinite;
        }
        #whatsapp-btn:hover {
            animation: none;
        }
        @@keyframes whatsapp-bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }
        @@media (prefers-reduced-motion: reduce) {
            #whatsapp-btn {
                animation: none;
            }
        }
    </style>
</body>
</html>
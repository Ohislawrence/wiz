@extends('frontpages.layout')
@section('title', 'Programs - Wiz STEAM | Smart Start, STEAM Now & Teacher Training in Nigeria')
@section('meta_description', 'Explore Wiz STEAM programs: Smart Start school partnership, STEAM Now holiday camps, and Teacher Training. We bring robotics, coding, and STEAM education to K-12 schools across Nigeria.')
@section('meta_keywords', 'STEAM programs Nigeria, Smart Start school program, STEAM Now holiday camp, teacher training Nigeria, robotics classes for kids, coding camps Nigeria, Wiz STEAM programs')
@section('og_title', 'Wiz STEAM Programs - Smart Start, STEAM Now & Teacher Training')
@section('og_description', 'Explore Wiz STEAM programs: Smart Start school partnership, STEAM Now holiday camps, and Teacher Training for educators across Nigeria.')

@push('structured-data')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@type": "CollectionPage",
    "@id": "{{ route('frontpages.programs') }}#programs",
    "name": "Wiz STEAM Programs",
    "description": "Comprehensive STEAM education programs for K-12 schools, students, and teachers.",
    "publisher": { "@id": "{{ url('/') }}#organization" },
    "breadcrumb": {
        "@type": "BreadcrumbList",
        "itemListElement": [
            { "@type": "ListItem", "position": 1, "name": "Home", "item": "{{ route('frontpages.home') }}" },
            { "@type": "ListItem", "position": 2, "name": "Programs", "item": "{{ route('frontpages.programs') }}" }
        ]
    },
    "mainEntity": {
        "@type": "ItemList",
        "itemListElement": [
            { "@type": "ListItem", "position": 1, "name": "Smart Start - School Partnership Program" },
            { "@type": "ListItem", "position": 2, "name": "STEAM Now - Holiday Camp Program" },
            { "@type": "ListItem", "position": 3, "name": "Teacher Training - Professional Development" }
        ]
    }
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
                Our Programs
            </div>
            
            <h1 class="font-outfit font-bold text-4xl sm:text-5xl lg:text-6xl text-white leading-tight mb-6">
                Comprehensive <span class="gradient-text">STEAM</span> Education <span class="gradient-text">Solutions</span>
            </h1>
            
            <p class="text-slate-300 text-lg sm:text-xl leading-relaxed max-w-3xl mx-auto">
                From school partnerships to holiday camps and teacher training — we offer tailored programs to bring STEAM education to every child and educator.
            </p>
        </div>
    </div>
</section>

<!-- Programs Overview Tabs -->
<section class="py-20 bg-white relative -mt-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Tab Navigation -->
        <div class="flex flex-wrap justify-center gap-4 mb-16 scroll-reveal">
            <button onclick="switchTab('smart-start')" id="tab-smart-start" class="tab-btn px-8 py-4 rounded-full font-semibold text-sm transition-all duration-300 bg-wiz-primary text-white shadow-lg shadow-wiz-primary/30">
                <span class="flex items-center gap-2">
                    <i data-lucide="school" class="w-5 h-5"></i>
                    Smart Start
                </span>
            </button>
            <button onclick="switchTab('steam-now')" id="tab-steam-now" class="tab-btn px-8 py-4 rounded-full font-semibold text-sm transition-all duration-300 bg-slate-100 text-slate-600 hover:bg-slate-200">
                <span class="flex items-center gap-2">
                    <i data-lucide="sun" class="w-5 h-5"></i>
                    STEAM Now
                </span>
            </button>
            <button onclick="switchTab('teacher-training')" id="tab-teacher-training" class="tab-btn px-8 py-4 rounded-full font-semibold text-sm transition-all duration-300 bg-slate-100 text-slate-600 hover:bg-slate-200">
                <span class="flex items-center gap-2">
                    <i data-lucide="users" class="w-5 h-5"></i>
                    Teacher Training
                </span>
            </button>
        </div>

        <!-- Smart Start Content -->
        <div id="content-smart-start" class="tab-content">
            <div class="grid lg:grid-cols-2 gap-16 items-center mb-20">
                <div class="scroll-reveal">
                    <span class="inline-block px-4 py-1.5 rounded-full bg-wiz-primary/10 text-wiz-primary font-medium text-sm mb-4">School Partnership</span>
                    <h2 class="font-outfit font-bold text-3xl sm:text-4xl text-slate-800 mb-6">Smart <span class="gradient-text">Start</span></h2>
                    <p class="text-slate-500 text-lg leading-relaxed mb-8">
                        Our flagship STEAM education training package that partners with schools to train young minds from Age 3 to Age 18 using STEAM tools. We integrate STEAM into your school curriculum to nurture important skills required for the global economy of the 21st century.
                    </p>
                    
                    <div class="space-y-4">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-wiz-primary/10 flex items-center justify-center flex-shrink-0 mt-1">
                                <i data-lucide="check" class="w-5 h-5 text-wiz-primary"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-800 mb-1">Infuse STEAM into School Curriculum</h4>
                                <p class="text-slate-500 text-sm">Seamlessly integrate STEAM subjects into your existing curriculum structure.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-wiz-primary/10 flex items-center justify-center flex-shrink-0 mt-1">
                                <i data-lucide="check" class="w-5 h-5 text-wiz-primary"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-800 mb-1">STEAM Competition</h4>
                                <p class="text-slate-500 text-sm">Internal and inter-school competitions to motivate and reward student achievement.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-wiz-primary/10 flex items-center justify-center flex-shrink-0 mt-1">
                                <i data-lucide="check" class="w-5 h-5 text-wiz-primary"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-800 mb-1">STEAM Open House</h4>
                                <p class="text-slate-500 text-sm">Showcase events where students demonstrate their projects to parents and the community.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-wiz-primary/10 flex items-center justify-center flex-shrink-0 mt-1">
                                <i data-lucide="check" class="w-5 h-5 text-wiz-primary"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-800 mb-1">STEAM Lab Set Up</h4>
                                <p class="text-slate-500 text-sm">Full lab design and equipment provision for hands-on STEAM learning.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-wiz-primary/10 flex items-center justify-center flex-shrink-0 mt-1">
                                <i data-lucide="check" class="w-5 h-5 text-wiz-primary"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-800 mb-1">STEAM Talent Hunt</h4>
                                <p class="text-slate-500 text-sm">Identify and nurture exceptional STEAM talent within your student body.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-wiz-primary/10 flex items-center justify-center flex-shrink-0 mt-1">
                                <i data-lucide="check" class="w-5 h-5 text-wiz-primary"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-800 mb-1">STEAM Awards</h4>
                                <p class="text-slate-500 text-sm">Recognition and awards ceremony to celebrate outstanding student achievements.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-wiz-primary/10 flex items-center justify-center flex-shrink-0 mt-1">
                                <i data-lucide="check" class="w-5 h-5 text-wiz-primary"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-800 mb-1">STEAM Activity Books</h4>
                                <p class="text-slate-500 text-sm">Comprehensive workbooks to reinforce classroom learning at home.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-wiz-primary/10 flex items-center justify-center flex-shrink-0 mt-1">
                                <i data-lucide="check" class="w-5 h-5 text-wiz-primary"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-800 mb-1">STEAM E-learning</h4>
                                <p class="text-slate-500 text-sm">Digital learning platform for continuous access to STEAM resources.</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10">
                        <a href="{{ route('frontpages.contact') }}?subject=school-partnership" class="inline-flex items-center gap-2 px-8 py-4 rounded-full gradient-bg text-white font-semibold hover:shadow-lg hover:shadow-wiz-primary/30 transition-all duration-300 group">
                            Partner Your School
                            <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <div class="scroll-reveal relative">
                    <div class="relative">
                        <div class="absolute -inset-4 bg-gradient-to-br from-wiz-primary to-wiz-secondary rounded-3xl opacity-20 blur-2xl"></div>
                        <div class="relative bg-white rounded-2xl p-8 shadow-xl border border-slate-100">
                            <div class="h-64 rounded-xl overflow-hidden mb-6">
                                @if(file_exists(public_path('images/others/image10.JPG')))
                                    <img src="{{ asset('images/others/image10.JPG') }}" alt="Smart Start" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-wiz-primary/20 to-wiz-secondary/20 flex items-center justify-center">
                                        <div class="text-center">
                                            <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-wiz-primary to-wiz-secondary flex items-center justify-center mx-auto mb-4">
                                                <i data-lucide="school" class="w-10 h-10 text-white"></i>
                                            </div>
                                            <p class="font-outfit font-bold text-xl text-slate-800">Smart Start</p>
                                            <p class="text-slate-500 text-sm">School Partnership Program</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="space-y-4">
                                <div class="flex justify-between items-center p-4 bg-slate-50 rounded-xl">
                                    <span class="text-slate-600 text-sm font-medium">Age Range</span>
                                    <span class="text-slate-800 font-semibold text-sm">3 - 18 Years</span>
                                </div>
                                <div class="flex justify-between items-center p-4 bg-slate-50 rounded-xl">
                                    <span class="text-slate-600 text-sm font-medium">Duration</span>
                                    <span class="text-slate-800 font-semibold text-sm">Full Academic Year</span>
                                </div>
                                <div class="flex justify-between items-center p-4 bg-slate-50 rounded-xl">
                                    <span class="text-slate-600 text-sm font-medium">Format</span>
                                    <span class="text-slate-800 font-semibold text-sm">In-School Program</span>
                                </div>
                                <div class="flex justify-between items-center p-4 bg-slate-50 rounded-xl">
                                    <span class="text-slate-600 text-sm font-medium">Certification</span>
                                    <span class="text-slate-800 font-semibold text-sm">Included</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- STEAM Now Content -->
        <div id="content-steam-now" class="tab-content hidden">
            <div class="grid lg:grid-cols-2 gap-16 items-center mb-20">
                <div class="scroll-reveal">
                    <span class="inline-block px-4 py-1.5 rounded-full bg-wiz-secondary/10 text-wiz-secondary font-medium text-sm mb-4">Holiday Camp</span>
                    <h2 class="font-outfit font-bold text-3xl sm:text-4xl text-slate-800 mb-6">STEAM <span class="gradient-text">Now</span></h2>
                    <p class="text-slate-500 text-lg leading-relaxed mb-8">
                        Our STEAM education service provider organized during school breaks to train young minds of Age 3 to Age 18 using STEAM tools. Perfect for parents who want to keep their children engaged and learning during holidays.
                    </p>
                    
                    <div class="space-y-4">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-wiz-secondary/10 flex items-center justify-center flex-shrink-0 mt-1">
                                <i data-lucide="check" class="w-5 h-5 text-wiz-secondary"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-800 mb-1">STEAM Competition</h4>
                                <p class="text-slate-500 text-sm">Fun and challenging competitions to test skills and foster healthy rivalry.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-wiz-secondary/10 flex items-center justify-center flex-shrink-0 mt-1">
                                <i data-lucide="check" class="w-5 h-5 text-wiz-secondary"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-800 mb-1">STEAM Open House</h4>
                                <p class="text-slate-500 text-sm">End-of-camp showcase where students present their projects to families.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-wiz-secondary/10 flex items-center justify-center flex-shrink-0 mt-1">
                                <i data-lucide="check" class="w-5 h-5 text-wiz-secondary"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-800 mb-1">STEAM Talent Hunt</h4>
                                <p class="text-slate-500 text-sm">Discover hidden talents and exceptional abilities in STEAM fields.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-wiz-secondary/10 flex items-center justify-center flex-shrink-0 mt-1">
                                <i data-lucide="check" class="w-5 h-5 text-wiz-secondary"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-800 mb-1">STEAM Awards</h4>
                                <p class="text-slate-500 text-sm">Awards ceremony celebrating creativity, innovation, and perseverance.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-wiz-secondary/10 flex items-center justify-center flex-shrink-0 mt-1">
                                <i data-lucide="check" class="w-5 h-5 text-wiz-secondary"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-800 mb-1">Free STEAM Kits</h4>
                                <p class="text-slate-500 text-sm">Every participant receives a complimentary STEAM kit to continue learning at home.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-wiz-secondary/10 flex items-center justify-center flex-shrink-0 mt-1">
                                <i data-lucide="check" class="w-5 h-5 text-wiz-secondary"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-800 mb-1">10+ Modules</h4>
                                <p class="text-slate-500 text-sm">Over ten different STEAM modules covering robotics, coding, AI, and more.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-wiz-secondary/10 flex items-center justify-center flex-shrink-0 mt-1">
                                <i data-lucide="check" class="w-5 h-5 text-wiz-secondary"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-800 mb-1">Certificates</h4>
                                <p class="text-slate-500 text-sm">Official completion certificates for all participants.</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10">
                        <a href="{{ route('frontpages.contact') }}?subject=steam-camp" class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-gradient-to-r from-wiz-secondary to-wiz-accent text-white font-semibold hover:shadow-lg hover:shadow-wiz-secondary/30 transition-all duration-300 group">
                            Enroll for STEAM Now
                            <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <div class="scroll-reveal relative">
                    <div class="relative">
                        <div class="absolute -inset-4 bg-gradient-to-br from-wiz-secondary to-wiz-accent rounded-3xl opacity-20 blur-2xl"></div>
                        <div class="relative bg-white rounded-2xl p-8 shadow-xl border border-slate-100">
                            <div class="h-64 rounded-xl overflow-hidden mb-6">
                                @if(file_exists(public_path('images/others/image6.jpg')))
                                    <img src="{{ asset('images/others/image6.jpg') }}" alt="STEAM Now" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-wiz-secondary/20 to-wiz-accent/20 flex items-center justify-center">
                                        <div class="text-center">
                                            <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-wiz-secondary to-wiz-accent flex items-center justify-center mx-auto mb-4">
                                                <i data-lucide="sun" class="w-10 h-10 text-white"></i>
                                            </div>
                                            <p class="font-outfit font-bold text-xl text-slate-800">STEAM Now</p>
                                            <p class="text-slate-500 text-sm">Holiday Camp Program</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="space-y-4">
                                <div class="flex justify-between items-center p-4 bg-slate-50 rounded-xl">
                                    <span class="text-slate-600 text-sm font-medium">Age Range</span>
                                    <span class="text-slate-800 font-semibold text-sm">3 - 18 Years</span>
                                </div>
                                <div class="flex justify-between items-center p-4 bg-slate-50 rounded-xl">
                                    <span class="text-slate-600 text-sm font-medium">Duration</span>
                                    <span class="text-slate-800 font-semibold text-sm">School Break Period</span>
                                </div>
                                <div class="flex justify-between items-center p-4 bg-slate-50 rounded-xl">
                                    <span class="text-slate-600 text-sm font-medium">Format</span>
                                    <span class="text-slate-800 font-semibold text-sm">Holiday Camp</span>
                                </div>
                                <div class="flex justify-between items-center p-4 bg-slate-50 rounded-xl">
                                    <span class="text-slate-600 text-sm font-medium">Includes</span>
                                    <span class="text-slate-800 font-semibold text-sm">Free STEAM Kit</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Teacher Training Content -->
        <div id="content-teacher-training" class="tab-content hidden">
            <div class="grid lg:grid-cols-2 gap-16 items-center mb-20">
                <div class="scroll-reveal">
                    <span class="inline-block px-4 py-1.5 rounded-full bg-wiz-accent/10 text-wiz-accent font-medium text-sm mb-4">E-Learning Platform</span>
                    <h2 class="font-outfit font-bold text-3xl sm:text-4xl text-slate-800 mb-6">Teacher <span class="gradient-text">Training</span></h2>
                    <p class="text-slate-500 text-lg leading-relaxed mb-8">
                        Our STEAM Education Teachers Training E-learning platform provides clear, concise, and well-laid-out video and text content to upskill educators in driving STEAM lessons at their schools — regardless of prior STEAM experience.
                    </p>
                    
                    <div class="space-y-4">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-wiz-accent/10 flex items-center justify-center flex-shrink-0 mt-1">
                                <i data-lucide="check" class="w-5 h-5 text-wiz-accent"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-800 mb-1">Free STEAM Curriculum (Year 1-12)</h4>
                                <p class="text-slate-500 text-sm">Complete curriculum coverage for all primary and secondary school levels at no cost.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-wiz-accent/10 flex items-center justify-center flex-shrink-0 mt-1">
                                <i data-lucide="check" class="w-5 h-5 text-wiz-accent"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-800 mb-1">One Month Post-Training Support</h4>
                                <p class="text-slate-500 text-sm">Dedicated support for one month after training to ensure successful implementation.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-wiz-accent/10 flex items-center justify-center flex-shrink-0 mt-1">
                                <i data-lucide="check" class="w-5 h-5 text-wiz-accent"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-800 mb-1">Paid Internship</h4>
                                <p class="text-slate-500 text-sm">Opportunity for practical teaching experience with compensation.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-wiz-accent/10 flex items-center justify-center flex-shrink-0 mt-1">
                                <i data-lucide="check" class="w-5 h-5 text-wiz-accent"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-800 mb-1">Certification</h4>
                                <p class="text-slate-500 text-sm">Industry-recognized certificate upon successful completion of the program.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-wiz-accent/10 flex items-center justify-center flex-shrink-0 mt-1">
                                <i data-lucide="check" class="w-5 h-5 text-wiz-accent"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-800 mb-1">Mentorship</h4>
                                <p class="text-slate-500 text-sm">Ongoing guidance from experienced STEAM educators and industry professionals.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-wiz-accent/10 flex items-center justify-center flex-shrink-0 mt-1">
                                <i data-lucide="check" class="w-5 h-5 text-wiz-accent"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-slate-800 mb-1">STEAM E-lessons for Students</h4>
                                <p class="text-slate-500 text-sm">Subsidized digital lessons for your students to reinforce classroom learning.</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10">
                        <a href="{{ route('frontpages.contact') }}?subject=teacher-training" class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-gradient-to-r from-wiz-accent to-orange-400 text-white font-semibold hover:shadow-lg hover:shadow-wiz-accent/30 transition-all duration-300 group">
                            Start Training
                            <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <div class="scroll-reveal relative">
                    <div class="relative">
                        <div class="absolute -inset-4 bg-gradient-to-br from-wiz-accent to-orange-400 rounded-3xl opacity-20 blur-2xl"></div>
                        <div class="relative bg-white rounded-2xl p-8 shadow-xl border border-slate-100">
                            <div class="h-64 rounded-xl overflow-hidden mb-6">
                                @if(file_exists(public_path('images/others/image9.JPG')))
                                    <img src="{{ asset('images/others/image9.JPG') }}" alt="Teacher Training" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-wiz-accent/20 to-orange-400/20 flex items-center justify-center">
                                        <div class="text-center">
                                            <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-wiz-accent to-orange-400 flex items-center justify-center mx-auto mb-4">
                                                <i data-lucide="graduation-cap" class="w-10 h-10 text-white"></i>
                                            </div>
                                            <p class="font-outfit font-bold text-xl text-slate-800">Teacher Training</p>
                                            <p class="text-slate-500 text-sm">E-Learning Platform</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            
                            <div class="space-y-4">
                                <div class="flex justify-between items-center p-4 bg-slate-50 rounded-xl">
                                    <span class="text-slate-600 text-sm font-medium">Curriculum</span>
                                    <span class="text-slate-800 font-semibold text-sm">Year 1 - 12</span>
                                </div>
                                <div class="flex justify-between items-center p-4 bg-slate-50 rounded-xl">
                                    <span class="text-slate-600 text-sm font-medium">Support</span>
                                    <span class="text-slate-800 font-semibold text-sm">1 Month Post-Training</span>
                                </div>
                                <div class="flex justify-between items-center p-4 bg-slate-50 rounded-xl">
                                    <span class="text-slate-600 text-sm font-medium">Format</span>
                                    <span class="text-slate-800 font-semibold text-sm">Video + Text</span>
                                </div>
                                <div class="flex justify-between items-center p-4 bg-slate-50 rounded-xl">
                                    <span class="text-slate-600 text-sm font-medium">Price</span>
                                    <span class="text-slate-800 font-semibold text-sm">Subsidized Rate</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Program Comparison -->
<section class="py-24 bg-slate-50 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-wiz-primary/5 to-transparent"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16 scroll-reveal">
            <span class="inline-block px-4 py-1.5 rounded-full bg-wiz-success/10 text-wiz-success font-medium text-sm mb-4">Compare</span>
            <h2 class="font-outfit font-bold text-3xl sm:text-4xl text-slate-800 mb-4">Choose Your <span class="gradient-text">Path</span></h2>
            <p class="text-slate-500 text-lg max-w-2xl mx-auto">Find the program that best fits your needs — whether you're a school, parent, or educator.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Smart Start Card -->
            <div class="scroll-reveal bg-white rounded-2xl overflow-hidden border border-slate-100 hover:shadow-xl transition-all duration-300">
                <div class="h-2 bg-gradient-to-r from-wiz-primary to-wiz-secondary"></div>
                <div class="p-8">
                    <div class="w-14 h-14 rounded-2xl bg-wiz-primary/10 flex items-center justify-center mb-6">
                        <i data-lucide="school" class="w-7 h-7 text-wiz-primary"></i>
                    </div>
                    <h3 class="font-outfit font-bold text-2xl text-slate-800 mb-2">Smart Start</h3>
                    <p class="text-slate-500 text-sm mb-6">For schools looking to integrate STEAM into their curriculum.</p>
                    
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center gap-2 text-sm text-slate-600">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-wiz-success"></i>
                            Full academic year program
                        </li>
                        <li class="flex items-center gap-2 text-sm text-slate-600">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-wiz-success"></i>
                            STEAM lab setup included
                        </li>
                        <li class="flex items-center gap-2 text-sm text-slate-600">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-wiz-success"></i>
                            Competitions & awards
                        </li>
                        <li class="flex items-center gap-2 text-sm text-slate-600">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-wiz-success"></i>
                            Talent hunt program
                        </li>
                        <li class="flex items-center gap-2 text-sm text-slate-600">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-wiz-success"></i>
                            E-learning access
                        </li>
                    </ul>

                    <a href="{{ route('frontpages.contact') }}?subject=school-partnership" class="block w-full text-center px-6 py-3 rounded-xl border-2 border-wiz-primary text-wiz-primary font-semibold hover:bg-wiz-primary hover:text-white transition-all duration-300">
                        Partner Your School
                    </a>
                </div>
            </div>

            <!-- STEAM Now Card -->
            <div class="scroll-reveal bg-white rounded-2xl overflow-hidden border border-slate-100 hover:shadow-xl transition-all duration-300 relative">
                <div class="absolute top-4 right-4 px-3 py-1 rounded-full bg-wiz-secondary text-white text-xs font-bold">POPULAR</div>
                <div class="h-2 bg-gradient-to-r from-wiz-secondary to-wiz-accent"></div>
                <div class="p-8">
                    <div class="w-14 h-14 rounded-2xl bg-wiz-secondary/10 flex items-center justify-center mb-6">
                        <i data-lucide="sun" class="w-7 h-7 text-wiz-secondary"></i>
                    </div>
                    <h3 class="font-outfit font-bold text-2xl text-slate-800 mb-2">STEAM Now</h3>
                    <p class="text-slate-500 text-sm mb-6">For parents seeking holiday STEAM camps for their children.</p>
                    
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center gap-2 text-sm text-slate-600">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-wiz-success"></i>
                            School break camps
                        </li>
                        <li class="flex items-center gap-2 text-sm text-slate-600">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-wiz-success"></i>
                            Free STEAM kits
                        </li>
                        <li class="flex items-center gap-2 text-sm text-slate-600">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-wiz-success"></i>
                            10+ STEAM modules
                        </li>
                        <li class="flex items-center gap-2 text-sm text-slate-600">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-wiz-success"></i>
                            Competitions & awards
                        </li>
                        <li class="flex items-center gap-2 text-sm text-slate-600">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-wiz-success"></i>
                            Completion certificates
                        </li>
                    </ul>

                    <a href="{{ route('frontpages.contact') }}?subject=steam-camp" class="block w-full text-center px-6 py-3 rounded-xl gradient-bg text-white font-semibold hover:shadow-lg hover:shadow-wiz-primary/30 transition-all duration-300">
                        Enroll Now
                    </a>
                </div>
            </div>

            <!-- Teacher Training Card -->
            <div class="scroll-reveal bg-white rounded-2xl overflow-hidden border border-slate-100 hover:shadow-xl transition-all duration-300">
                <div class="h-2 bg-gradient-to-r from-wiz-accent to-orange-400"></div>
                <div class="p-8">
                    <div class="w-14 h-14 rounded-2xl bg-wiz-accent/10 flex items-center justify-center mb-6">
                        <i data-lucide="users" class="w-7 h-7 text-wiz-accent"></i>
                    </div>
                    <h3 class="font-outfit font-bold text-2xl text-slate-800 mb-2">Teacher Training</h3>
                    <p class="text-slate-500 text-sm mb-6">For educators seeking to upskill in STEAM education delivery.</p>
                    
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center gap-2 text-sm text-slate-600">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-wiz-success"></i>
                            Free K-12 curriculum
                        </li>
                        <li class="flex items-center gap-2 text-sm text-slate-600">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-wiz-success"></i>
                            Video + text lessons
                        </li>
                        <li class="flex items-center gap-2 text-sm text-slate-600">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-wiz-success"></i>
                            Post-training support
                        </li>
                        <li class="flex items-center gap-2 text-sm text-slate-600">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-wiz-success"></i>
                            Paid internship
                        </li>
                        <li class="flex items-center gap-2 text-sm text-slate-600">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-wiz-success"></i>
                            Certification included
                        </li>
                    </ul>

                    <a href="{{ route('frontpages.contact') }}?subject=teacher-training" class="block w-full text-center px-6 py-3 rounded-xl border-2 border-wiz-accent text-wiz-accent font-semibold hover:bg-wiz-accent hover:text-white transition-all duration-300">
                        Start Training
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 scroll-reveal">
            <span class="inline-block px-4 py-1.5 rounded-full bg-wiz-primary/10 text-wiz-primary font-medium text-sm mb-4">Process</span>
            <h2 class="font-outfit font-bold text-3xl sm:text-4xl text-slate-800 mb-4">How It <span class="gradient-text">Works</span></h2>
            <p class="text-slate-500 text-lg max-w-2xl mx-auto">Getting started with Wiz STEAM is simple and straightforward.</p>
        </div>

        <div class="grid md:grid-cols-4 gap-8 relative">
            <!-- Connecting Line -->
            <div class="hidden md:block absolute top-12 left-0 right-0 h-0.5 bg-gradient-to-r from-wiz-primary via-wiz-secondary to-wiz-accent mx-16"></div>

            <div class="scroll-reveal text-center relative">
                <div class="w-24 h-24 rounded-full bg-gradient-to-br from-wiz-primary to-wiz-secondary flex items-center justify-center mx-auto mb-6 relative z-10 shadow-lg shadow-wiz-primary/20">
                    <span class="text-white font-outfit font-bold text-2xl">1</span>
                </div>
                <h4 class="font-outfit font-bold text-lg text-slate-800 mb-2">Inquiry</h4>
                <p class="text-slate-500 text-sm">Reach out via email, phone, or our contact form to express interest.</p>
            </div>

            <div class="scroll-reveal text-center relative">
                <div class="w-24 h-24 rounded-full bg-gradient-to-br from-wiz-secondary to-wiz-accent flex items-center justify-center mx-auto mb-6 relative z-10 shadow-lg shadow-wiz-secondary/20">
                    <span class="text-white font-outfit font-bold text-2xl">2</span>
                </div>
                <h4 class="font-outfit font-bold text-lg text-slate-800 mb-2">Consultation</h4>
                <p class="text-slate-500 text-sm">We discuss your needs and recommend the best program fit.</p>
            </div>

            <div class="scroll-reveal text-center relative">
                <div class="w-24 h-24 rounded-full bg-gradient-to-br from-wiz-accent to-orange-400 flex items-center justify-center mx-auto mb-6 relative z-10 shadow-lg shadow-wiz-accent/20">
                    <span class="text-white font-outfit font-bold text-2xl">3</span>
                </div>
                <h4 class="font-outfit font-bold text-lg text-slate-800 mb-2">Implementation</h4>
                <p class="text-slate-500 text-sm">We deploy trainers, set up labs, and launch the program.</p>
            </div>

            <div class="scroll-reveal text-center relative">
                <div class="w-24 h-24 rounded-full bg-gradient-to-br from-wiz-success to-teal-400 flex items-center justify-center mx-auto mb-6 relative z-10 shadow-lg shadow-wiz-success/20">
                    <span class="text-white font-outfit font-bold text-2xl">4</span>
                </div>
                <h4 class="font-outfit font-bold text-lg text-slate-800 mb-2">Support</h4>
                <p class="text-slate-500 text-sm">Ongoing mentorship, competitions, and continuous improvement.</p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-24 bg-slate-50 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-1/3 h-full bg-gradient-to-l from-wiz-secondary/5 to-transparent"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16 scroll-reveal">
            <span class="inline-block px-4 py-1.5 rounded-full bg-wiz-secondary/10 text-wiz-secondary font-medium text-sm mb-4">Testimonials</span>
            <h2 class="font-outfit font-bold text-3xl sm:text-4xl text-slate-800 mb-4">Success <span class="gradient-text">Stories</span></h2>
            <p class="text-slate-500 text-lg max-w-2xl mx-auto">Our schools participated in various STEAM Competitions and won big.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="scroll-reveal bg-white rounded-2xl p-8 shadow-sm border border-slate-100 hover:shadow-lg transition-all duration-300">
                <div class="flex items-center gap-1 mb-4">
                    <i data-lucide="star" class="w-5 h-5 text-wiz-warning fill-wiz-warning"></i>
                    <i data-lucide="star" class="w-5 h-5 text-wiz-warning fill-wiz-warning"></i>
                    <i data-lucide="star" class="w-5 h-5 text-wiz-warning fill-wiz-warning"></i>
                    <i data-lucide="star" class="w-5 h-5 text-wiz-warning fill-wiz-warning"></i>
                    <i data-lucide="star" class="w-5 h-5 text-wiz-warning fill-wiz-warning"></i>
                </div>
                <p class="text-slate-600 text-sm leading-relaxed mb-6 italic">"Wiz STEAM transformed our school's approach to technology education. Our students are now building robots and coding apps with confidence."</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-wiz-primary/20 flex items-center justify-center">
                        <span class="text-wiz-primary font-bold text-sm">S</span>
                    </div>
                    <div>
                        <p class="font-semibold text-slate-800 text-sm">School Principal</p>
                        <p class="text-slate-500 text-xs">Partner School, Lagos</p>
                    </div>
                </div>
            </div>

            <div class="scroll-reveal bg-white rounded-2xl p-8 shadow-sm border border-slate-100 hover:shadow-lg transition-all duration-300">
                <div class="flex items-center gap-1 mb-4">
                    <i data-lucide="star" class="w-5 h-5 text-wiz-warning fill-wiz-warning"></i>
                    <i data-lucide="star" class="w-5 h-5 text-wiz-warning fill-wiz-warning"></i>
                    <i data-lucide="star" class="w-5 h-5 text-wiz-warning fill-wiz-warning"></i>
                    <i data-lucide="star" class="w-5 h-5 text-wiz-warning fill-wiz-warning"></i>
                    <i data-lucide="star" class="w-5 h-5 text-wiz-warning fill-wiz-warning"></i>
                </div>
                <p class="text-slate-600 text-sm leading-relaxed mb-6 italic">"The teacher training program was a game-changer. I went from zero STEAM knowledge to confidently teaching robotics and coding in just weeks."</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-wiz-secondary/20 flex items-center justify-center">
                        <span class="text-wiz-secondary font-bold text-sm">T</span>
                    </div>
                    <div>
                        <p class="font-semibold text-slate-800 text-sm">Mrs. Adebayo</p>
                        <p class="text-slate-500 text-xs">Trained STEAM Educator</p>
                    </div>
                </div>
            </div>

            <div class="scroll-reveal bg-white rounded-2xl p-8 shadow-sm border border-slate-100 hover:shadow-lg transition-all duration-300">
                <div class="flex items-center gap-1 mb-4">
                    <i data-lucide="star" class="w-5 h-5 text-wiz-warning fill-wiz-warning"></i>
                    <i data-lucide="star" class="w-5 h-5 text-wiz-warning fill-wiz-warning"></i>
                    <i data-lucide="star" class="w-5 h-5 text-wiz-warning fill-wiz-warning"></i>
                    <i data-lucide="star" class="w-5 h-5 text-wiz-warning fill-wiz-warning"></i>
                    <i data-lucide="star" class="w-5 h-5 text-wiz-warning fill-wiz-warning"></i>
                </div>
                <p class="text-slate-600 text-sm leading-relaxed mb-6 italic">"My son attended STEAM Now during the holidays and came back building his own robots. The free kit meant he could keep practicing at home!"</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-wiz-accent/20 flex items-center justify-center">
                        <span class="text-wiz-accent font-bold text-sm">P</span>
                    </div>
                    <div>
                        <p class="font-semibold text-slate-800 text-sm">Parent</p>
                        <p class="text-slate-500 text-xs">Abuja</p>
                    </div>
                </div>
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
            <i data-lucide="zap" class="w-10 h-10 text-white"></i>
        </div>
        <h2 class="font-outfit font-bold text-3xl sm:text-4xl lg:text-5xl text-white mb-6">Ready to Launch STEAM at Your School?</h2>
        <p class="text-white/80 text-lg mb-10 max-w-2xl mx-auto">
            Whether you're a school administrator, teacher, or parent — we have a program designed for you. Let's get started today.
        </p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('frontpages.contact') }}" class="px-8 py-4 rounded-full bg-white text-wiz-primary font-bold text-lg hover:shadow-xl hover:scale-105 transition-all duration-300 flex items-center justify-center gap-2">
                Contact Us Now
                <i data-lucide="arrow-right" class="w-5 h-5"></i>
            </a>
            <a href="mailto:wizsteamnigeria@gmail.com" class="px-8 py-4 rounded-full bg-white/10 backdrop-blur-sm border border-white/30 text-white font-bold text-lg hover:bg-white/20 transition-all duration-300 flex items-center justify-center gap-2">
                <i data-lucide="mail" class="w-5 h-5"></i>
                Email Us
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

    // Tab switching functionality
    function switchTab(tabName) {
        // Hide all content
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.add('hidden');
        });
        
        // Show selected content
        document.getElementById('content-' + tabName).classList.remove('hidden');
        
        // Reset all buttons
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('bg-wiz-primary', 'bg-wiz-secondary', 'bg-wiz-accent', 'text-white', 'shadow-lg');
            btn.classList.add('bg-slate-100', 'text-slate-600');
        });
        
        // Style active button
        const activeBtn = document.getElementById('tab-' + tabName);
        activeBtn.classList.remove('bg-slate-100', 'text-slate-600');
        
        if (tabName === 'smart-start') {
            activeBtn.classList.add('bg-wiz-primary', 'text-white', 'shadow-lg', 'shadow-wiz-primary/30');
        } else if (tabName === 'steam-now') {
            activeBtn.classList.add('bg-wiz-secondary', 'text-white', 'shadow-lg', 'shadow-wiz-secondary/30');
        } else if (tabName === 'teacher-training') {
            activeBtn.classList.add('bg-wiz-accent', 'text-white', 'shadow-lg', 'shadow-wiz-accent/30');
        }
        
        // Re-trigger scroll reveal for new content
        ScrollTrigger.refresh();
    }

    // Initialize first tab
    switchTab('smart-start');
</script>
@endpush
@extends('frontpages.layout')
  
  @section('title', 'Products - Wiz STEAM | STEAM Tools, Robotics Kits & Curriculum Resources')
  @section('meta_description', 'Shop Wiz STEAM products including Chim:bit robotics kits, STEAM activity books, teacher guides, and curriculum resources for K-12 education in Nigeria.')
  @section('meta_keywords', 'STEAM products Nigeria, Chim:bit robotics kit, STEAM activity books, teacher guide, curriculum resources, educational toys Nigeria, robotics kits for kids')
  @section('og_title', 'Wiz STEAM Products - Robotics Kits & Educational Resources')
  @section('og_description', 'Explore Wiz STEAM products: Chim:bit robotics kits, STEAM activity books, teacher guides, and curriculum resources for K-12 education.')

  @push('structured-data')
  <script type="application/ld+json">
  {
      "@@context": "https://schema.org",
      "@type": "CollectionPage",
      "@id": "{{ route('frontpages.products') }}#products",
      "name": "Wiz STEAM Products",
      "description": "STEAM education products including robotics kits, curriculum, and teaching resources.",
      "publisher": { "@id": "{{ url('/') }}#organization" },
      "breadcrumb": {
          "@type": "BreadcrumbList",
          "itemListElement": [
              { "@type": "ListItem", "position": 1, "name": "Home", "item": "{{ route('frontpages.home') }}" },
              { "@type": "ListItem", "position": 2, "name": "Products", "item": "{{ route('frontpages.products') }}" }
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
        <div class="text-center max-w-4xl mx-auto">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white/90 text-sm font-medium mb-6">
                <span class="w-2 h-2 rounded-full bg-wiz-success animate-pulse"></span>
                Our Products
            </div>
            
            <h1 class="font-outfit font-bold text-4xl sm:text-5xl lg:text-6xl text-white leading-tight mb-6">
                STEAM Tools & <span class="gradient-text">Resources</span>
            </h1>
            
            <p class="text-slate-300 text-lg sm:text-xl leading-relaxed max-w-3xl mx-auto">
                From robotics kits to comprehensive curricula and activity books — everything you need to deliver world-class STEAM education.
            </p>
        </div>
    </div>
</section>

<!-- Products Navigation -->
<section class="py-8 bg-white border-b border-slate-100 sticky top-20 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center gap-3 scroll-reveal">
            <span class="text-slate-500 text-sm font-medium mr-2">Jump to:</span>
            <a href="#chimbit" class="px-5 py-2 rounded-full bg-slate-100 text-slate-600 text-sm font-medium hover:bg-wiz-primary hover:text-white transition-all">Chim:bit</a>
            <a href="#curriculum" class="px-5 py-2 rounded-full bg-slate-100 text-slate-600 text-sm font-medium hover:bg-wiz-secondary hover:text-white transition-all">Curriculum</a>
            <a href="#activity-books" class="px-5 py-2 rounded-full bg-slate-100 text-slate-600 text-sm font-medium hover:bg-wiz-accent hover:text-white transition-all">Activity Books</a>
            <a href="#teachers-guide" class="px-5 py-2 rounded-full bg-slate-100 text-slate-600 text-sm font-medium hover:bg-wiz-success hover:text-white transition-all">Teachers Guide</a>
            <a href="#textbooks" class="px-5 py-2 rounded-full bg-slate-100 text-slate-600 text-sm font-medium hover:bg-wiz-warning hover:text-white transition-all">Textbooks</a>
        </div>
    </div>
</section>

<!-- Chim:bit -->
<section id="chimbit" class="py-24 bg-white relative overflow-hidden">
    <div class="absolute top-0 right-0 w-1/3 h-full bg-gradient-to-l from-wiz-primary/5 to-transparent"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="scroll-reveal order-2 lg:order-1">
                <span class="inline-block px-4 py-1.5 rounded-full bg-wiz-primary/10 text-wiz-primary font-medium text-sm mb-4">Robotics Kit</span>
                <h2 class="font-outfit font-bold text-3xl sm:text-4xl text-slate-800 mb-6">Chim:<span class="gradient-text">bit</span></h2>
                <p class="text-slate-500 text-lg leading-relaxed mb-8">
                    Chim:bit contains different sets of bricks that can be assembled and connected in many ways to construct robots such as vehicles, machines, systems, and more. With Chim:bit, you can build your own robots, program them to perform amazing tasks, and watch as they come to life right before your eyes.
                </p>

                <div class="grid grid-cols-2 gap-4 mb-8">
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                        <div class="font-outfit font-bold text-2xl text-wiz-primary mb-1">20+</div>
                        <p class="text-slate-500 text-sm">Models</p>
                    </div>
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                        <div class="font-outfit font-bold text-2xl text-wiz-primary mb-1">50+</div>
                        <p class="text-slate-500 text-sm">Projects</p>
                    </div>
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                        <div class="font-outfit font-bold text-2xl text-wiz-primary mb-1">6-14+</div>
                        <p class="text-slate-500 text-sm">Age Range</p>
                    </div>
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                        <div class="font-outfit font-bold text-2xl text-wiz-primary mb-1">Y2-Y9</div>
                        <p class="text-slate-500 text-sm">Year Levels</p>
                    </div>
                </div>

                <div class="space-y-3 mb-8">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-wiz-primary/10 flex items-center justify-center">
                            <i data-lucide="check" class="w-4 h-4 text-wiz-primary"></i>
                        </div>
                        <span class="text-slate-600 text-sm">Interchangeable brick sets for endless configurations</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-wiz-primary/10 flex items-center justify-center">
                            <i data-lucide="check" class="w-4 h-4 text-wiz-primary"></i>
                        </div>
                        <span class="text-slate-600 text-sm">Programmable robots with easy-to-learn coding interface</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-wiz-primary/10 flex items-center justify-center">
                            <i data-lucide="check" class="w-4 h-4 text-wiz-primary"></i>
                        </div>
                        <span class="text-slate-600 text-sm">After-sale support and troubleshooting assistance</span>
                    </div>
                </div>

                <div class="bg-gradient-to-r from-wiz-primary/5 to-wiz-secondary/5 rounded-xl p-6 border border-wiz-primary/10">
                    <p class="text-slate-700 italic text-sm leading-relaxed">
                        "To empower every child to engineer solutions to real-life problems, foster the 21st century skill in them, and bring their imagination alive."
                    </p>
                </div>

                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('frontpages.contact') }}?subject=product-inquiry" class="inline-flex items-center gap-2 px-8 py-4 rounded-full gradient-bg text-white font-semibold hover:shadow-lg hover:shadow-wiz-primary/30 transition-all duration-300 group">
                        Inquire About Chim:bit
                        <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
            </div>

            <div class="scroll-reveal order-1 lg:order-2 relative">
                <div class="relative">
                    <div class="absolute -inset-4 bg-gradient-to-br from-wiz-primary to-wiz-secondary rounded-3xl opacity-20 blur-2xl"></div>
                    <div class="relative bg-white rounded-2xl p-8 shadow-xl border border-slate-100">
                                                <div class="aspect-square rounded-xl overflow-hidden mb-6">
                                @if(file_exists(public_path('images/products/chim_bit.JPG')))
                                    <img src="{{ asset('images/products/chim_bit.JPG') }}" alt="Chim:bit" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-wiz-primary/10 to-wiz-secondary/10 flex items-center justify-center">
                                        <div class="text-center">
                                            <div class="w-24 h-24 rounded-2xl bg-gradient-to-br from-wiz-primary to-wiz-secondary flex items-center justify-center mx-auto mb-4 shadow-lg shadow-wiz-primary/20">
                                                <i data-lucide="blocks" class="w-12 h-12 text-white"></i>
                                            </div>
                                            <p class="font-outfit font-bold text-xl text-slate-800">Chim:bit</p>
                                            <p class="text-slate-500 text-sm">Robotics Building Kit</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        
                        <div class="space-y-3">
                            <div class="flex justify-between items-center p-3 bg-slate-50 rounded-lg">
                                <span class="text-slate-600 text-sm">Suitable for</span>
                                <span class="text-slate-800 font-semibold text-sm">Ages 6-14+</span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-slate-50 rounded-lg">
                                <span class="text-slate-600 text-sm">Year Levels</span>
                                <span class="text-slate-800 font-semibold text-sm">Year 2 - Year 9</span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-slate-50 rounded-lg">
                                <span class="text-slate-600 text-sm">Models</span>
                                <span class="text-slate-800 font-semibold text-sm">20+</span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-slate-50 rounded-lg">
                                <span class="text-slate-600 text-sm">Projects</span>
                                <span class="text-slate-800 font-semibold text-sm">50+</span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-slate-50 rounded-lg">
                                <span class="text-slate-600 text-sm">Support</span>
                                <span class="text-slate-800 font-semibold text-sm">After-Sale Included</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- STEAM Curriculum -->
<section id="curriculum" class="py-24 bg-slate-50 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-wiz-secondary/5 to-transparent"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="scroll-reveal relative">
                <div class="relative">
                    <div class="absolute -inset-4 bg-gradient-to-br from-wiz-secondary to-wiz-accent rounded-3xl opacity-20 blur-2xl"></div>
                    <div class="relative bg-white rounded-2xl p-8 shadow-xl border border-slate-100">
                                                <div class="aspect-square rounded-xl overflow-hidden mb-6">
                                @if(file_exists(public_path('images/products/stem_education.JPG')))
                                    <img src="{{ asset('images/products/stem_education.JPG') }}" alt="STEAM Curriculum" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-wiz-secondary/10 to-wiz-accent/10 flex items-center justify-center">
                                        <div class="text-center">
                                            <div class="w-24 h-24 rounded-2xl bg-gradient-to-br from-wiz-secondary to-wiz-accent flex items-center justify-center mx-auto mb-4 shadow-lg shadow-wiz-secondary/20">
                                                <i data-lucide="book-marked" class="w-12 h-12 text-white"></i>
                                            </div>
                                            <p class="font-outfit font-bold text-xl text-slate-800">STEAM Curriculum</p>
                                            <p class="text-slate-500 text-sm">Standard-Based Sequence</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        
                        <div class="space-y-3">
                            <div class="flex justify-between items-center p-3 bg-slate-50 rounded-lg">
                                <span class="text-slate-600 text-sm">Modules</span>
                                <span class="text-slate-800 font-semibold text-sm">7+</span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-slate-50 rounded-lg">
                                <span class="text-slate-600 text-sm">Year Coverage</span>
                                <span class="text-slate-800 font-semibold text-sm">Year 1 - Year 5</span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-slate-50 rounded-lg">
                                <span class="text-slate-600 text-sm">Approach</span>
                                <span class="text-slate-800 font-semibold text-sm">Project-Based</span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-slate-50 rounded-lg">
                                <span class="text-slate-600 text-sm">Alignment</span>
                                <span class="text-slate-800 font-semibold text-sm">Standard-Based</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="scroll-reveal">
                <span class="inline-block px-4 py-1.5 rounded-full bg-wiz-secondary/10 text-wiz-secondary font-medium text-sm mb-4">Curriculum</span>
                <h2 class="font-outfit font-bold text-3xl sm:text-4xl text-slate-800 mb-6">STEAM Education <span class="gradient-text">Curriculum</span></h2>
                <p class="text-slate-500 text-lg leading-relaxed mb-8">
                    A standard-based sequence of planned STEAM experiences inline with STEAM objectives, where students practice and achieve proficiency in content and applied learning skills. Links different subjects and experiences across the three educational domains with measurable objectives.
                </p>

                <div class="grid grid-cols-2 gap-4 mb-8">
                    <div class="bg-white p-4 rounded-xl border border-slate-100 shadow-sm">
                        <div class="font-outfit font-bold text-2xl text-wiz-secondary mb-1">7+</div>
                        <p class="text-slate-500 text-sm">Modules</p>
                    </div>
                    <div class="bg-white p-4 rounded-xl border border-slate-100 shadow-sm">
                        <div class="font-outfit font-bold text-2xl text-wiz-secondary mb-1">Y1-Y5</div>
                        <p class="text-slate-500 text-sm">Year Coverage</p>
                    </div>
                </div>

                <div class="space-y-3 mb-8">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-wiz-secondary/10 flex items-center justify-center">
                            <i data-lucide="check" class="w-4 h-4 text-wiz-secondary"></i>
                        </div>
                        <span class="text-slate-600 text-sm">Concise, clear, and coherent lesson structure</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-wiz-secondary/10 flex items-center justify-center">
                            <i data-lucide="check" class="w-4 h-4 text-wiz-secondary"></i>
                        </div>
                        <span class="text-slate-600 text-sm">Links different subjects and real-world experiences</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-wiz-secondary/10 flex items-center justify-center">
                            <i data-lucide="check" class="w-4 h-4 text-wiz-secondary"></i>
                        </div>
                        <span class="text-slate-600 text-sm">Cuts across cognitive, affective, and psychomotor domains</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-wiz-secondary/10 flex items-center justify-center">
                            <i data-lucide="check" class="w-4 h-4 text-wiz-secondary"></i>
                        </div>
                        <span class="text-slate-600 text-sm">Skill-based, project-based, and application-based</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-wiz-secondary/10 flex items-center justify-center">
                            <i data-lucide="check" class="w-4 h-4 text-wiz-secondary"></i>
                        </div>
                        <span class="text-slate-600 text-sm">Activity-based with measurable learning objectives</span>
                    </div>
                </div>

                <div class="bg-gradient-to-r from-wiz-secondary/5 to-wiz-accent/5 rounded-xl p-6 border border-wiz-secondary/10">
                    <p class="text-slate-700 italic text-sm leading-relaxed">
                        "To aid educational stakeholders to implement STEAM education by empowering children to explore, invent and innovate."
                    </p>
                </div>

                <div class="mt-8">
                    <a href="{{ route('frontpages.contact') }}?subject=product-inquiry" class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-gradient-to-r from-wiz-secondary to-wiz-accent text-white font-semibold hover:shadow-lg hover:shadow-wiz-secondary/30 transition-all duration-300 group">
                        Get the Curriculum
                        <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Activity Books -->
<section id="activity-books" class="py-24 bg-white relative overflow-hidden">
    <div class="absolute top-0 left-0 w-1/3 h-full bg-gradient-to-r from-wiz-accent/5 to-transparent"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="scroll-reveal order-2 lg:order-1">
                <span class="inline-block px-4 py-1.5 rounded-full bg-wiz-accent/10 text-wiz-accent font-medium text-sm mb-4">Activity Books</span>
                <h2 class="font-outfit font-bold text-3xl sm:text-4xl text-slate-800 mb-6">STEAM Education <span class="gradient-text">Activity Books</span></h2>
                <p class="text-slate-500 text-lg leading-relaxed mb-8">
                    A series of five books for primary school. It's a comprehensive step-by-step exercise properly structured to build pupils' confidence and ability in using technology, critical thinking, creativity writing, product and design thinking process.
                </p>

                <div class="bg-slate-50 rounded-xl p-6 border border-slate-100 mb-8">
                    <h4 class="font-outfit font-semibold text-lg text-slate-800 mb-4">Covers:</h4>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1.5 rounded-full bg-wiz-primary/10 text-wiz-primary text-xs font-medium">Coding</span>
                        <span class="px-3 py-1.5 rounded-full bg-wiz-secondary/10 text-wiz-secondary text-xs font-medium">Robotics</span>
                        <span class="px-3 py-1.5 rounded-full bg-wiz-accent/10 text-wiz-accent text-xs font-medium">Animation</span>
                        <span class="px-3 py-1.5 rounded-full bg-wiz-success/10 text-wiz-success text-xs font-medium">AI</span>
                        <span class="px-3 py-1.5 rounded-full bg-wiz-warning/10 text-wiz-warning text-xs font-medium">Mobile App Dev</span>
                        <span class="px-3 py-1.5 rounded-full bg-indigo-100 text-indigo-600 text-xs font-medium">SDGs</span>
                    </div>
                </div>

                <div class="space-y-3 mb-8">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-wiz-accent/10 flex items-center justify-center">
                            <i data-lucide="check" class="w-4 h-4 text-wiz-accent"></i>
                        </div>
                        <span class="text-slate-600 text-sm">5 comprehensive books for primary school</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-wiz-accent/10 flex items-center justify-center">
                            <i data-lucide="check" class="w-4 h-4 text-wiz-accent"></i>
                        </div>
                        <span class="text-slate-600 text-sm">Step-by-step exercises for progressive learning</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-wiz-accent/10 flex items-center justify-center">
                            <i data-lucide="check" class="w-4 h-4 text-wiz-accent"></i>
                        </div>
                        <span class="text-slate-600 text-sm">Builds confidence in technology and critical thinking</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-wiz-accent/10 flex items-center justify-center">
                            <i data-lucide="check" class="w-4 h-4 text-wiz-accent"></i>
                        </div>
                        <span class="text-slate-600 text-sm">Product and design thinking process embedded</span>
                    </div>
                </div>

                <div class="bg-gradient-to-r from-wiz-accent/5 to-orange-400/5 rounded-xl p-6 border border-wiz-accent/10">
                    <p class="text-slate-700 italic text-sm leading-relaxed">
                        "To reinforce the learning, practice key skills and allow them to absorb information in an active way and empower every child to develop solutions that address social and environmental issues."
                    </p>
                </div>

                <div class="mt-8">
                    <a href="{{ route('frontpages.contact') }}?subject=product-inquiry" class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-gradient-to-r from-wiz-accent to-orange-400 text-white font-semibold hover:shadow-lg hover:shadow-wiz-accent/30 transition-all duration-300 group">
                        Order Activity Books
                        <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
            </div>

            <div class="scroll-reveal order-1 lg:order-2 relative">
                <div class="relative">
                    <div class="absolute -inset-4 bg-gradient-to-br from-wiz-accent to-orange-400 rounded-3xl opacity-20 blur-2xl"></div>
                    <div class="relative bg-white rounded-2xl p-8 shadow-xl border border-slate-100">
                                                <div class="aspect-square rounded-xl overflow-hidden mb-6">
                                @if(file_exists(public_path('images/products/digital_literacy.JPG')))
                                    <img src="{{ asset('images/products/digital_literacy.JPG') }}" alt="Activity Books" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-wiz-accent/10 to-orange-400/10 flex items-center justify-center">
                                        <div class="text-center">
                                            <div class="w-24 h-24 rounded-2xl bg-gradient-to-br from-wiz-accent to-orange-400 flex items-center justify-center mx-auto mb-4 shadow-lg shadow-wiz-accent/20">
                                                <i data-lucide="pencil" class="w-12 h-12 text-white"></i>
                                            </div>
                                            <p class="font-outfit font-bold text-xl text-slate-800">Activity Books</p>
                                            <p class="text-slate-500 text-sm">5-Book Series</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        
                        <div class="grid grid-cols-5 gap-2">
                            <div class="aspect-[3/4] rounded-lg bg-gradient-to-b from-wiz-primary/20 to-wiz-primary/5 flex items-center justify-center">
                                <span class="font-outfit font-bold text-wiz-primary">1</span>
                            </div>
                            <div class="aspect-[3/4] rounded-lg bg-gradient-to-b from-wiz-secondary/20 to-wiz-secondary/5 flex items-center justify-center">
                                <span class="font-outfit font-bold text-wiz-secondary">2</span>
                            </div>
                            <div class="aspect-[3/4] rounded-lg bg-gradient-to-b from-wiz-accent/20 to-wiz-accent/5 flex items-center justify-center">
                                <span class="font-outfit font-bold text-wiz-accent">3</span>
                            </div>
                            <div class="aspect-[3/4] rounded-lg bg-gradient-to-b from-wiz-success/20 to-wiz-success/5 flex items-center justify-center">
                                <span class="font-outfit font-bold text-wiz-success">4</span>
                            </div>
                            <div class="aspect-[3/4] rounded-lg bg-gradient-to-b from-wiz-warning/20 to-wiz-warning/5 flex items-center justify-center">
                                <span class="font-outfit font-bold text-wiz-warning">5</span>
                            </div>
                        </div>
                        <p class="text-center text-slate-400 text-xs mt-3">5 Books covering Coding, Robotics, Animation, AI, Mobile Apps & SDGs</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Teachers Guide -->
<section id="teachers-guide" class="py-24 bg-slate-50 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-wiz-success/5 to-transparent"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="scroll-reveal relative">
                <div class="relative">
                    <div class="absolute -inset-4 bg-gradient-to-br from-wiz-success to-teal-400 rounded-3xl opacity-20 blur-2xl"></div>
                    <div class="relative bg-white rounded-2xl p-8 shadow-xl border border-slate-100">
                                                <div class="aspect-square rounded-xl overflow-hidden mb-6">
                                @if(file_exists(public_path('images/products/teachers_guide.JPG')))
                                    <img src="{{ asset('images/products/teachers_guide.JPG') }}" alt="Teachers Guide" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-wiz-success/10 to-teal-400/10 flex items-center justify-center">
                                        <div class="text-center">
                                            <div class="w-24 h-24 rounded-2xl bg-gradient-to-br from-wiz-success to-teal-400 flex items-center justify-center mx-auto mb-4 shadow-lg shadow-wiz-success/20">
                                                <i data-lucide="clipboard-list" class="w-12 h-12 text-white"></i>
                                            </div>
                                            <p class="font-outfit font-bold text-xl text-slate-800">Teachers Guide</p>
                                            <p class="text-slate-500 text-sm">For All Experience Levels</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        
                        <div class="space-y-3">
                            <div class="flex justify-between items-center p-3 bg-slate-50 rounded-lg">
                                <span class="text-slate-600 text-sm">Modules</span>
                                <span class="text-slate-800 font-semibold text-sm">7+</span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-slate-50 rounded-lg">
                                <span class="text-slate-600 text-sm">Format</span>
                                <span class="text-slate-800 font-semibold text-sm">Lesson Plans</span>
                            </div>
                            <div class="flex justify-between items-center p-3 bg-slate-50 rounded-lg">
                                <span class="text-slate-600 text-sm">Experience</span>
                                <span class="text-slate-800 font-semibold text-sm">Any Level</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="scroll-reveal">
                <span class="inline-block px-4 py-1.5 rounded-full bg-wiz-success/10 text-wiz-success font-medium text-sm mb-4">Teachers Guide</span>
                <h2 class="font-outfit font-bold text-3xl sm:text-4xl text-slate-800 mb-6">STEAM Education <span class="gradient-text">Teachers Guide</span></h2>
                <p class="text-slate-500 text-lg leading-relaxed mb-8">
                    Clear, concise, and contains well laid out lesson plans and contents that any teacher can follow regardless of STEAM experience. Designed to make STEAM implementation accessible to every educator.
                </p>

                <div class="space-y-3 mb-8">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-wiz-success/10 flex items-center justify-center">
                            <i data-lucide="check" class="w-4 h-4 text-wiz-success"></i>
                        </div>
                        <span class="text-slate-600 text-sm">Interdisciplinary activities and subject connections</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-wiz-success/10 flex items-center justify-center">
                            <i data-lucide="check" class="w-4 h-4 text-wiz-success"></i>
                        </div>
                        <span class="text-slate-600 text-sm">Available instructional tools and resources listed</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-wiz-success/10 flex items-center justify-center">
                            <i data-lucide="check" class="w-4 h-4 text-wiz-success"></i>
                        </div>
                        <span class="text-slate-600 text-sm">Precise instructions to increase student participation</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-wiz-success/10 flex items-center justify-center">
                            <i data-lucide="check" class="w-4 h-4 text-wiz-success"></i>
                        </div>
                        <span class="text-slate-600 text-sm">7+ comprehensive modules covering all STEAM areas</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-wiz-success/10 flex items-center justify-center">
                            <i data-lucide="check" class="w-4 h-4 text-wiz-success"></i>
                        </div>
                        <span class="text-slate-600 text-sm">No prior STEAM experience required to teach</span>
                    </div>
                </div>

                <div class="bg-gradient-to-r from-wiz-success/5 to-teal-400/5 rounded-xl p-6 border border-wiz-success/10">
                    <p class="text-slate-700 italic text-sm leading-relaxed">
                        "To aid teachers to implement STEAM education by empowering children to explore, invent and innovate."
                    </p>
                </div>

                <div class="mt-8">
                    <a href="{{ route('frontpages.contact') }}?subject=product-inquiry" class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-gradient-to-r from-wiz-success to-teal-400 text-white font-semibold hover:shadow-lg hover:shadow-wiz-success/30 transition-all duration-300 group">
                        Get Teachers Guide
                        <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Digital Literacy Textbooks -->
<section id="textbooks" class="py-24 bg-white relative overflow-hidden">
    <div class="absolute top-0 right-0 w-1/3 h-full bg-gradient-to-l from-wiz-warning/5 to-transparent"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="scroll-reveal order-2 lg:order-1">
                <span class="inline-block px-4 py-1.5 rounded-full bg-wiz-warning/10 text-wiz-warning font-medium text-sm mb-4">Textbooks</span>
                <h2 class="font-outfit font-bold text-3xl sm:text-4xl text-slate-800 mb-6">Digital Literacy & <span class="gradient-text">Technology Textbooks</span></h2>
                <p class="text-slate-500 text-lg leading-relaxed mb-8">
                    A series of 5 books for primary and secondary school. Comprehensive coverage of digital literacy and technology concepts aligned with modern educational standards.
                </p>

                <div class="grid grid-cols-2 gap-4 mb-8">
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                        <div class="font-outfit font-bold text-2xl text-wiz-warning mb-1">5</div>
                        <p class="text-slate-500 text-sm">Books in Series</p>
                    </div>
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                        <div class="font-outfit font-bold text-2xl text-wiz-warning mb-1">P & S</div>
                        <p class="text-slate-500 text-sm">Primary & Secondary</p>
                    </div>
                </div>

                <div class="space-y-3 mb-8">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-wiz-warning/10 flex items-center justify-center">
                            <i data-lucide="check" class="w-4 h-4 text-wiz-warning"></i>
                        </div>
                        <span class="text-slate-600 text-sm">Covers primary and secondary school levels</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-wiz-warning/10 flex items-center justify-center">
                            <i data-lucide="check" class="w-4 h-4 text-wiz-warning"></i>
                        </div>
                        <span class="text-slate-600 text-sm">Comprehensive digital literacy foundation</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-wiz-warning/10 flex items-center justify-center">
                            <i data-lucide="check" class="w-4 h-4 text-wiz-warning"></i>
                        </div>
                        <span class="text-slate-600 text-sm">Technology concepts explained for young learners</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-wiz-warning/10 flex items-center justify-center">
                            <i data-lucide="check" class="w-4 h-4 text-wiz-warning"></i>
                        </div>
                        <span class="text-slate-600 text-sm">Aligned with modern educational standards</span>
                    </div>
                </div>

                <div class="mt-8">
                    <a href="{{ route('frontpages.contact') }}?subject=product-inquiry" class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-gradient-to-r from-wiz-warning to-amber-500 text-white font-semibold hover:shadow-lg hover:shadow-wiz-warning/30 transition-all duration-300 group">
                        Order Textbooks
                        <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
            </div>

            <div class="scroll-reveal order-1 lg:order-2 relative">
                <div class="relative">
                    <div class="absolute -inset-4 bg-gradient-to-br from-wiz-warning to-amber-500 rounded-3xl opacity-20 blur-2xl"></div>
                    <div class="relative bg-white rounded-2xl p-8 shadow-xl border border-slate-100">
                                                <div class="aspect-square rounded-xl overflow-hidden mb-6">
                                @if(file_exists(public_path('images/products/digital_literacy.JPG')))
                                    <img src="{{ asset('images/products/digital_literacy.JPG') }}" alt="Digital Literacy Textbooks" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-wiz-warning/10 to-amber-500/10 flex items-center justify-center">
                                        <div class="text-center">
                                            <div class="w-24 h-24 rounded-2xl bg-gradient-to-br from-wiz-warning to-amber-500 flex items-center justify-center mx-auto mb-4 shadow-lg shadow-wiz-warning/20">
                                                <i data-lucide="book-open" class="w-12 h-12 text-white"></i>
                                            </div>
                                            <p class="font-outfit font-bold text-xl text-slate-800">Digital Literacy</p>
                                            <p class="text-slate-500 text-sm">Technology Textbooks</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        
                        <div class="grid grid-cols-5 gap-2">
                            <div class="aspect-[3/4] rounded-lg bg-gradient-to-b from-wiz-warning/20 to-wiz-warning/5 flex items-center justify-center">
                                <span class="font-outfit font-bold text-wiz-warning text-xs">P1</span>
                            </div>
                            <div class="aspect-[3/4] rounded-lg bg-gradient-to-b from-wiz-warning/20 to-wiz-warning/5 flex items-center justify-center">
                                <span class="font-outfit font-bold text-wiz-warning text-xs">P2</span>
                            </div>
                            <div class="aspect-[3/4] rounded-lg bg-gradient-to-b from-wiz-warning/20 to-wiz-warning/5 flex items-center justify-center">
                                <span class="font-outfit font-bold text-wiz-warning text-xs">P3</span>
                            </div>
                            <div class="aspect-[3/4] rounded-lg bg-gradient-to-b from-wiz-warning/20 to-wiz-warning/5 flex items-center justify-center">
                                <span class="font-outfit font-bold text-wiz-warning text-xs">S1</span>
                            </div>
                            <div class="aspect-[3/4] rounded-lg bg-gradient-to-b from-wiz-warning/20 to-wiz-warning/5 flex items-center justify-center">
                                <span class="font-outfit font-bold text-wiz-warning text-xs">S2</span>
                            </div>
                        </div>
                        <p class="text-center text-slate-400 text-xs mt-3">5 Books for Primary & Secondary School</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Product Comparison -->
<section class="py-24 bg-slate-50 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-wiz-primary/5 to-transparent"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16 scroll-reveal">
            <span class="inline-block px-4 py-1.5 rounded-full bg-wiz-primary/10 text-wiz-primary font-medium text-sm mb-4">Compare</span>
            <h2 class="font-outfit font-bold text-3xl sm:text-4xl text-slate-800 mb-4">Find the Right <span class="gradient-text">Product</span> for You</h2>
            <p class="text-slate-500 text-lg max-w-2xl mx-auto">Whether you're a school, teacher, or parent — we have the perfect STEAM resource for your needs.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Chim:bit -->
            <div class="scroll-reveal bg-white rounded-2xl overflow-hidden border border-slate-100 hover:shadow-xl transition-all duration-300">
                <div class="h-2 bg-gradient-to-r from-wiz-primary to-wiz-secondary"></div>
                <div class="p-6">
                    <div class="w-12 h-12 rounded-xl bg-wiz-primary/10 flex items-center justify-center mb-4">
                        <i data-lucide="blocks" class="w-6 h-6 text-wiz-primary"></i>
                    </div>
                    <h3 class="font-outfit font-bold text-xl text-slate-800 mb-2">Chim:bit</h3>
                    <p class="text-slate-500 text-sm mb-4">Robotics building kit for hands-on engineering.</p>
                    <ul class="space-y-2 mb-6">
                        <li class="flex items-center gap-2 text-xs text-slate-600">
                            <i data-lucide="check" class="w-3 h-3 text-wiz-success"></i>
                            20+ Models
                        </li>
                        <li class="flex items-center gap-2 text-xs text-slate-600">
                            <i data-lucide="check" class="w-3 h-3 text-wiz-success"></i>
                            50+ Projects
                        </li>
                        <li class="flex items-center gap-2 text-xs text-slate-600">
                            <i data-lucide="check" class="w-3 h-3 text-wiz-success"></i>
                            Ages 6-14+
                        </li>
                    </ul>
                    <a href="#chimbit" class="block text-center px-4 py-2.5 rounded-lg border-2 border-wiz-primary text-wiz-primary text-sm font-semibold hover:bg-wiz-primary hover:text-white transition-all">
                        Learn More
                    </a>
                </div>
            </div>

            <!-- Curriculum -->
            <div class="scroll-reveal bg-white rounded-2xl overflow-hidden border border-slate-100 hover:shadow-xl transition-all duration-300">
                <div class="h-2 bg-gradient-to-r from-wiz-secondary to-wiz-accent"></div>
                <div class="p-6">
                    <div class="w-12 h-12 rounded-xl bg-wiz-secondary/10 flex items-center justify-center mb-4">
                        <i data-lucide="book-marked" class="w-6 h-6 text-wiz-secondary"></i>
                    </div>
                    <h3 class="font-outfit font-bold text-xl text-slate-800 mb-2">Curriculum</h3>
                    <p class="text-slate-500 text-sm mb-4">Standard-based STEAM curriculum for schools.</p>
                    <ul class="space-y-2 mb-6">
                        <li class="flex items-center gap-2 text-xs text-slate-600">
                            <i data-lucide="check" class="w-3 h-3 text-wiz-success"></i>
                            7+ Modules
                        </li>
                        <li class="flex items-center gap-2 text-xs text-slate-600">
                            <i data-lucide="check" class="w-3 h-3 text-wiz-success"></i>
                            Year 1-5
                        </li>
                        <li class="flex items-center gap-2 text-xs text-slate-600">
                            <i data-lucide="check" class="w-3 h-3 text-wiz-success"></i>
                            Project-Based
                        </li>
                    </ul>
                    <a href="#curriculum" class="block text-center px-4 py-2.5 rounded-lg border-2 border-wiz-secondary text-wiz-secondary text-sm font-semibold hover:bg-wiz-secondary hover:text-white transition-all">
                        Learn More
                    </a>
                </div>
            </div>

            <!-- Activity Books -->
            <div class="scroll-reveal bg-white rounded-2xl overflow-hidden border border-slate-100 hover:shadow-xl transition-all duration-300">
                <div class="h-2 bg-gradient-to-r from-wiz-accent to-orange-400"></div>
                <div class="p-6">
                    <div class="w-12 h-12 rounded-xl bg-wiz-accent/10 flex items-center justify-center mb-4">
                        <i data-lucide="pencil" class="w-6 h-6 text-wiz-accent"></i>
                    </div>
                    <h3 class="font-outfit font-bold text-xl text-slate-800 mb-2">Activity Books</h3>
                    <p class="text-slate-500 text-sm mb-4">5-book series for primary school pupils.</p>
                    <ul class="space-y-2 mb-6">
                        <li class="flex items-center gap-2 text-xs text-slate-600">
                            <i data-lucide="check" class="w-3 h-3 text-wiz-success"></i>
                            5 Books
                        </li>
                        <li class="flex items-center gap-2 text-xs text-slate-600">
                            <i data-lucide="check" class="w-3 h-3 text-wiz-success"></i>
                            Step-by-Step
                        </li>
                        <li class="flex items-center gap-2 text-xs text-slate-600">
                            <i data-lucide="check" class="w-3 h-3 text-wiz-success"></i>
                            Coding to AI
                        </li>
                    </ul>
                    <a href="#activity-books" class="block text-center px-4 py-2.5 rounded-lg border-2 border-wiz-accent text-wiz-accent text-sm font-semibold hover:bg-wiz-accent hover:text-white transition-all">
                        Learn More
                    </a>
                </div>
            </div>

            <!-- Teachers Guide -->
            <div class="scroll-reveal bg-white rounded-2xl overflow-hidden border border-slate-100 hover:shadow-xl transition-all duration-300">
                <div class="h-2 bg-gradient-to-r from-wiz-success to-teal-400"></div>
                <div class="p-6">
                    <div class="w-12 h-12 rounded-xl bg-wiz-success/10 flex items-center justify-center mb-4">
                        <i data-lucide="clipboard-list" class="w-6 h-6 text-wiz-success"></i>
                    </div>
                    <h3 class="font-outfit font-bold text-xl text-slate-800 mb-2">Teachers Guide</h3>
                    <p class="text-slate-500 text-sm mb-4">Easy-to-follow lesson plans for any teacher.</p>
                    <ul class="space-y-2 mb-6">
                        <li class="flex items-center gap-2 text-xs text-slate-600">
                            <i data-lucide="check" class="w-3 h-3 text-wiz-success"></i>
                            7+ Modules
                        </li>
                        <li class="flex items-center gap-2 text-xs text-slate-600">
                            <i data-lucide="check" class="w-3 h-3 text-wiz-success"></i>
                            Any Experience
                        </li>
                        <li class="flex items-center gap-2 text-xs text-slate-600">
                            <i data-lucide="check" class="w-3 h-3 text-wiz-success"></i>
                            Ready-to-Use
                        </li>
                    </ul>
                    <a href="#teachers-guide" class="block text-center px-4 py-2.5 rounded-lg border-2 border-wiz-success text-wiz-success text-sm font-semibold hover:bg-wiz-success hover:text-white transition-all">
                        Learn More
                    </a>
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
            <i data-lucide="package" class="w-10 h-10 text-white"></i>
        </div>
        <h2 class="font-outfit font-bold text-3xl sm:text-4xl lg:text-5xl text-white mb-6">Need a Custom Solution?</h2>
        <p class="text-white/80 text-lg mb-10 max-w-2xl mx-auto">
            We can tailor our products and create custom packages for your school's specific needs. Contact us for bulk orders, custom curricula, or specialized training materials.
        </p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('frontpages.contact') }}?subject=product-inquiry" class="px-8 py-4 rounded-full bg-white text-wiz-primary font-bold text-lg hover:shadow-xl hover:scale-105 transition-all duration-300 flex items-center justify-center gap-2">
                Request a Quote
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

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                const offset = 100; // Account for sticky nav
                const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - offset;
                window.scrollTo({ top: targetPosition, behavior: 'smooth' });
            }
        });
    });
</script>
@endpush
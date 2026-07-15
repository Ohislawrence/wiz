@extends('frontpages.layout')
  
  @section('title', 'Gallery - Wiz STEAM | STEAM Open House, Competitions & Events in Nigeria')
  @section('meta_description', 'Browse the Wiz STEAM gallery featuring photos from our STEAM open house events, robotics competitions, coding workshops, and student showcases across Nigeria.')
  @section('meta_keywords', 'Wiz STEAM gallery, STEAM events Nigeria, robotics competition, coding workshop photos, STEAM open house, student showcase Nigeria')
  @section('og_title', 'Wiz STEAM Gallery - Events & Activities')
  @section('og_description', 'Browse photos from Wiz STEAM events including open house, competitions, and workshops.')

  @push('structured-data')
  <script type="application/ld+json">
  {
      "@@context": "https://schema.org",
      "@type": "CollectionPage",
      "@id": "{{ route('frontpages.gallery') }}#gallery",
      "name": "Wiz STEAM Gallery",
      "description": "Photos from Wiz STEAM events and activities.",
      "publisher": { "@id": "{{ url('/') }}#organization" },
      "breadcrumb": {
          "@type": "BreadcrumbList",
          "itemListElement": [
              { "@type": "ListItem", "position": 1, "name": "Home", "item": "{{ route('frontpages.home') }}" },
              { "@type": "ListItem", "position": 2, "name": "Gallery", "item": "{{ route('frontpages.gallery') }}" }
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
                Our Gallery
            </div>
            
            <h1 class="font-outfit font-bold text-4xl sm:text-5xl lg:text-6xl text-white leading-tight mb-6">
                Moments of <span class="gradient-text">Innovation</span> & <span class="gradient-text">Discovery</span>
            </h1>
            
            <p class="text-slate-300 text-lg sm:text-xl leading-relaxed max-w-3xl mx-auto">
                Explore highlights from our STEAM Open Houses, competitions, training sessions, and the incredible projects created by young innovators across Nigeria.
            </p>
        </div>
    </div>
</section>

<!-- Gallery Filter -->
<section class="py-8 bg-white border-b border-slate-100 sticky top-20 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center gap-3 scroll-reveal justify-center">
            <span class="text-slate-500 text-sm font-medium mr-2">Filter:</span>
            <button class="gallery-filter px-5 py-2 rounded-full bg-wiz-primary text-white text-sm font-medium transition-all" data-filter="all">All</button>
            <button class="gallery-filter px-5 py-2 rounded-full bg-slate-100 text-slate-600 text-sm font-medium hover:bg-slate-200 transition-all" data-filter="open-house">STEAM Open House</button>
            <button class="gallery-filter px-5 py-2 rounded-full bg-slate-100 text-slate-600 text-sm font-medium hover:bg-slate-200 transition-all" data-filter="competitions">Competitions</button>
            <button class="gallery-filter px-5 py-2 rounded-full bg-slate-100 text-slate-600 text-sm font-medium hover:bg-slate-200 transition-all" data-filter="training">Training</button>
            <button class="gallery-filter px-5 py-2 rounded-full bg-slate-100 text-slate-600 text-sm font-medium hover:bg-slate-200 transition-all" data-filter="projects">Student Projects</button>
        </div>
    </div>
</section>

<!-- Gallery Grid -->
<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4" id="gallery-grid">
            
            <!-- Open House 1 -->
            <div class="gallery-item scroll-reveal group relative aspect-square rounded-2xl overflow-hidden cursor-pointer" data-category="open-house" onclick="openLightbox(this)">
                <div class="absolute inset-0 bg-gradient-to-br from-wiz-primary to-wiz-secondary flex items-center justify-center">
                    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'20\' height=\'20\' viewBox=\'0 0 20 20\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.1\' fill-rule=\'evenodd\'%3E%3Ccircle cx=\'3\' cy=\'3\' r=\'3\'/%3E%3Ccircle cx=\'13\' cy=\'13\' r=\'3\'/%3E%3C/g%3E%3C/svg%3E')]"></div>
                    <div class="text-center text-white p-4">
                        <i data-lucide="door-open" class="w-10 h-10 mx-auto mb-2 opacity-80"></i>
                        <p class="font-outfit font-bold text-sm">STEAM Open House</p>
                    </div>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-end p-4">
                    <div>
                        <span class="px-2 py-1 rounded-full bg-wiz-primary/80 text-white text-xs font-medium mb-2 inline-block">Open House</span>
                        <p class="text-white font-medium text-sm">Students showcasing their robotics projects to parents and visitors</p>
                    </div>
                </div>
            </div>

            <!-- Competition 1 -->
            <div class="gallery-item scroll-reveal group relative aspect-square rounded-2xl overflow-hidden cursor-pointer" data-category="competitions" onclick="openLightbox(this)">
                <div class="absolute inset-0 bg-gradient-to-br from-wiz-secondary to-wiz-accent flex items-center justify-center">
                    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'20\' height=\'20\' viewBox=\'0 0 20 20\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.1\' fill-rule=\'evenodd\'%3E%3Ccircle cx=\'3\' cy=\'3\' r=\'3\'/%3E%3Ccircle cx=\'13\' cy=\'13\' r=\'3\'/%3E%3C/g%3E%3C/svg%3E')]"></div>
                    <div class="text-center text-white p-4">
                        <i data-lucide="trophy" class="w-10 h-10 mx-auto mb-2 opacity-80"></i>
                        <p class="font-outfit font-bold text-sm">Competition Winners</p>
                    </div>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-end p-4">
                    <div>
                        <span class="px-2 py-1 rounded-full bg-wiz-secondary/80 text-white text-xs font-medium mb-2 inline-block">Competition</span>
                        <p class="text-white font-medium text-sm">Our schools won big at the regional STEAM competition</p>
                    </div>
                </div>
            </div>

            <!-- Training 1 -->
            <div class="gallery-item scroll-reveal group relative aspect-square rounded-2xl overflow-hidden cursor-pointer" data-category="training" onclick="openLightbox(this)">
                <div class="absolute inset-0 bg-gradient-to-br from-wiz-accent to-orange-400 flex items-center justify-center">
                    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'20\' height=\'20\' viewBox=\'0 0 20 20\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.1\' fill-rule=\'evenodd\'%3E%3Ccircle cx=\'3\' cy=\'3\' r=\'3\'/%3E%3Ccircle cx=\'13\' cy=\'13\' r=\'3\'/%3E%3C/g%3E%3C/svg%3E')]"></div>
                    <div class="text-center text-white p-4">
                        <i data-lucide="users" class="w-10 h-10 mx-auto mb-2 opacity-80"></i>
                        <p class="font-outfit font-bold text-sm">Teacher Training</p>
                    </div>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-end p-4">
                    <div>
                        <span class="px-2 py-1 rounded-full bg-wiz-accent/80 text-white text-xs font-medium mb-2 inline-block">Training</span>
                        <p class="text-white font-medium text-sm">Train-to-train workshop for educators on STEAM delivery</p>
                    </div>
                </div>
            </div>

            <!-- Project 1 -->
            <div class="gallery-item scroll-reveal group relative aspect-square rounded-2xl overflow-hidden cursor-pointer" data-category="projects" onclick="openLightbox(this)">
                <div class="absolute inset-0 bg-gradient-to-br from-wiz-success to-teal-400 flex items-center justify-center">
                    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'20\' height=\'20\' viewBox=\'0 0 20 20\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.1\' fill-rule=\'evenodd\'%3E%3Ccircle cx=\'3\' cy=\'3\' r=\'3\'/%3E%3Ccircle cx=\'13\' cy=\'13\' r=\'3\'/%3E%3C/g%3E%3C/svg%3E')]"></div>
                    <div class="text-center text-white p-4">
                        <i data-lucide="cpu" class="w-10 h-10 mx-auto mb-2 opacity-80"></i>
                        <p class="font-outfit font-bold text-sm">Robot Build</p>
                    </div>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-end p-4">
                    <div>
                        <span class="px-2 py-1 rounded-full bg-wiz-success/80 text-white text-xs font-medium mb-2 inline-block">Project</span>
                        <p class="text-white font-medium text-sm">Student-built autonomous robot using Chim:bit kit</p>
                    </div>
                </div>
            </div>

            <!-- Open House 2 -->
            <div class="gallery-item scroll-reveal group relative aspect-square rounded-2xl overflow-hidden cursor-pointer" data-category="open-house" onclick="openLightbox(this)">
                <div class="absolute inset-0 bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'20\' height=\'20\' viewBox=\'0 0 20 20\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.1\' fill-rule=\'evenodd\'%3E%3Ccircle cx=\'3\' cy=\'3\' r=\'3\'/%3E%3Ccircle cx=\'13\' cy=\'13\' r=\'3\'/%3E%3C/g%3E%3C/svg%3E')]"></div>
                    <div class="text-center text-white p-4">
                        <i data-lucide="presentation" class="w-10 h-10 mx-auto mb-2 opacity-80"></i>
                        <p class="font-outfit font-bold text-sm">Project Demo</p>
                    </div>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-end p-4">
                    <div>
                        <span class="px-2 py-1 rounded-full bg-indigo-500/80 text-white text-xs font-medium mb-2 inline-block">Open House</span>
                        <p class="text-white font-medium text-sm">Students presenting their AI-powered projects to the community</p>
                    </div>
                </div>
            </div>

            <!-- Competition 2 -->
            <div class="gallery-item scroll-reveal group relative aspect-square rounded-2xl overflow-hidden cursor-pointer" data-category="competitions" onclick="openLightbox(this)">
                <div class="absolute inset-0 bg-gradient-to-br from-red-500 to-pink-500 flex items-center justify-center">
                    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'20\' height=\'20\' viewBox=\'0 0 20 20\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.1\' fill-rule=\'evenodd\'%3E%3Ccircle cx=\'3\' cy=\'3\' r=\'3\'/%3E%3Ccircle cx=\'13\' cy=\'13\' r=\'3\'/%3E%3C/g%3E%3C/svg%3E')]"></div>
                    <div class="text-center text-white p-4">
                        <i data-lucide="award" class="w-10 h-10 mx-auto mb-2 opacity-80"></i>
                        <p class="font-outfit font-bold text-sm">Awards Ceremony</p>
                    </div>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-end p-4">
                    <div>
                        <span class="px-2 py-1 rounded-full bg-red-500/80 text-white text-xs font-medium mb-2 inline-block">Competition</span>
                        <p class="text-white font-medium text-sm">STEAM Awards celebrating outstanding student innovation</p>
                    </div>
                </div>
            </div>

            <!-- Training 2 -->
            <div class="gallery-item scroll-reveal group relative aspect-square rounded-2xl overflow-hidden cursor-pointer" data-category="training" onclick="openLightbox(this)">
                <div class="absolute inset-0 bg-gradient-to-br from-cyan-500 to-blue-500 flex items-center justify-center">
                    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'20\' height=\'20\' viewBox=\'0 0 20 20\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.1\' fill-rule=\'evenodd\'%3E%3Ccircle cx=\'3\' cy=\'3\' r=\'3\'/%3E%3Ccircle cx=\'13\' cy=\'13\' r=\'3\'/%3E%3C/g%3E%3C/svg%3E')]"></div>
                    <div class="text-center text-white p-4">
                        <i data-lucide="laptop" class="w-10 h-10 mx-auto mb-2 opacity-80"></i>
                        <p class="font-outfit font-bold text-sm">Coding Session</p>
                    </div>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-end p-4">
                    <div>
                        <span class="px-2 py-1 rounded-full bg-cyan-500/80 text-white text-xs font-medium mb-2 inline-block">Training</span>
                        <p class="text-white font-medium text-sm">Hands-on coding workshop during STEAM Now holiday camp</p>
                    </div>
                </div>
            </div>

            <!-- Project 2 -->
            <div class="gallery-item scroll-reveal group relative aspect-square rounded-2xl overflow-hidden cursor-pointer" data-category="projects" onclick="openLightbox(this)">
                <div class="absolute inset-0 bg-gradient-to-br from-emerald-500 to-green-600 flex items-center justify-center">
                    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'20\' height=\'20\' viewBox=\'0 0 20 20\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.1\' fill-rule=\'evenodd\'%3E%3Ccircle cx=\'3\' cy=\'3\' r=\'3\'/%3E%3Ccircle cx=\'13\' cy=\'13\' r=\'3\'/%3E%3C/g%3E%3C/svg%3E')]"></div>
                    <div class="text-center text-white p-4">
                        <i data-lucide="smartphone" class="w-10 h-10 mx-auto mb-2 opacity-80"></i>
                        <p class="font-outfit font-bold text-sm">App Development</p>
                    </div>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-end p-4">
                    <div>
                        <span class="px-2 py-1 rounded-full bg-emerald-500/80 text-white text-xs font-medium mb-2 inline-block">Project</span>
                        <p class="text-white font-medium text-sm">Mobile app built by a 12-year-old addressing SDG goals</p>
                    </div>
                </div>
            </div>

            <!-- Open House 3 -->
            <div class="gallery-item scroll-reveal group relative aspect-square rounded-2xl overflow-hidden cursor-pointer" data-category="open-house" onclick="openLightbox(this)">
                <div class="absolute inset-0 bg-gradient-to-br from-violet-500 to-fuchsia-500 flex items-center justify-center">
                    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'20\' height=\'20\' viewBox=\'0 0 20 20\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.1\' fill-rule=\'evenodd\'%3E%3Ccircle cx=\'3\' cy=\'3\' r=\'3\'/%3E%3Ccircle cx=\'13\' cy=\'13\' r=\'3\'/%3E%3C/g%3E%3C/svg%3E')]"></div>
                    <div class="text-center text-white p-4">
                        <i data-lucide="sparkles" class="w-10 h-10 mx-auto mb-2 opacity-80"></i>
                        <p class="font-outfit font-bold text-sm">Talent Hunt</p>
                    </div>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-end p-4">
                    <div>
                        <span class="px-2 py-1 rounded-full bg-violet-500/80 text-white text-xs font-medium mb-2 inline-block">Open House</span>
                        <p class="text-white font-medium text-sm">STEAM Talent Hunt discovering exceptional young innovators</p>
                    </div>
                </div>
            </div>

            <!-- Competition 3 -->
            <div class="gallery-item scroll-reveal group relative aspect-square rounded-2xl overflow-hidden cursor-pointer" data-category="competitions" onclick="openLightbox(this)">
                <div class="absolute inset-0 bg-gradient-to-br from-amber-500 to-orange-500 flex items-center justify-center">
                    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'20\' height=\'20\' viewBox=\'0 0 20 20\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.1\' fill-rule=\'evenodd\'%3E%3Ccircle cx=\'3\' cy=\'3\' r=\'3\'/%3E%3Ccircle cx=\'13\' cy=\'13\' r=\'3\'/%3E%3C/g%3E%3C/svg%3E')]"></div>
                    <div class="text-center text-white p-4">
                        <i data-lucide="medal" class="w-10 h-10 mx-auto mb-2 opacity-80"></i>
                        <p class="font-outfit font-bold text-sm">Champions</p>
                    </div>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-end p-4">
                    <div>
                        <span class="px-2 py-1 rounded-full bg-amber-500/80 text-white text-xs font-medium mb-2 inline-block">Competition</span>
                        <p class="text-white font-medium text-sm">Winning team celebrating their victory at the national STEAM challenge</p>
                    </div>
                </div>
            </div>

            <!-- Training 3 -->
            <div class="gallery-item scroll-reveal group relative aspect-square rounded-2xl overflow-hidden cursor-pointer" data-category="training" onclick="openLightbox(this)">
                <div class="absolute inset-0 bg-gradient-to-br from-rose-500 to-pink-600 flex items-center justify-center">
                    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'20\' height=\'20\' viewBox=\'0 0 20 20\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.1\' fill-rule=\'evenodd\'%3E%3Ccircle cx=\'3\' cy=\'3\' r=\'3\'/%3E%3Ccircle cx=\'13\' cy=\'13\' r=\'3\'/%3E%3C/g%3E%3C/svg%3E')]"></div>
                    <div class="text-center text-white p-4">
                        <i data-lucide="graduation-cap" class="w-10 h-10 mx-auto mb-2 opacity-80"></i>
                        <p class="font-outfit font-bold text-sm">Certification</p>
                    </div>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-end p-4">
                    <div>
                        <span class="px-2 py-1 rounded-full bg-rose-500/80 text-white text-xs font-medium mb-2 inline-block">Training</span>
                        <p class="text-white font-medium text-sm">Teachers receiving their STEAM certification after completing training</p>
                    </div>
                </div>
            </div>

            <!-- Project 3 -->
            <div class="gallery-item scroll-reveal group relative aspect-square rounded-2xl overflow-hidden cursor-pointer" data-category="projects" onclick="openLightbox(this)">
                <div class="absolute inset-0 bg-gradient-to-br from-sky-500 to-indigo-500 flex items-center justify-center">
                    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'20\' height=\'20\' viewBox=\'0 0 20 20\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.1\' fill-rule=\'evenodd\'%3E%3Ccircle cx=\'3\' cy=\'3\' r=\'3\'/%3E%3Ccircle cx=\'13\' cy=\'13\' r=\'3\'/%3E%3C/g%3E%3C/svg%3E')]"></div>
                    <div class="text-center text-white p-4">
                        <i data-lucide="gamepad-2" class="w-10 h-10 mx-auto mb-2 opacity-80"></i>
                        <p class="font-outfit font-bold text-sm">Game Design</p>
                    </div>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-end p-4">
                    <div>
                        <span class="px-2 py-1 rounded-full bg-sky-500/80 text-white text-xs font-medium mb-2 inline-block">Project</span>
                        <p class="text-white font-medium text-sm">Video game designed and coded by students during STEAM camp</p>
                    </div>
                </div>
            </div>

            <!-- Open House 4 -->
            <div class="gallery-item scroll-reveal group relative aspect-square rounded-2xl overflow-hidden cursor-pointer" data-category="open-house" onclick="openLightbox(this)">
                <div class="absolute inset-0 bg-gradient-to-br from-lime-500 to-green-500 flex items-center justify-center">
                    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'20\' height=\'20\' viewBox=\'0 0 20 20\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.1\' fill-rule=\'evenodd\'%3E%3Ccircle cx=\'3\' cy=\'3\' r=\'3\'/%3E%3Ccircle cx=\'13\' cy=\'13\' r=\'3\'/%3E%3C/g%3E%3C/svg%3E')]"></div>
                    <div class="text-center text-white p-4">
                        <i data-lucide="users-round" class="w-10 h-10 mx-auto mb-2 opacity-80"></i>
                        <p class="font-outfit font-bold text-sm">Parent Day</p>
                    </div>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-end p-4">
                    <div>
                        <span class="px-2 py-1 rounded-full bg-lime-500/80 text-white text-xs font-medium mb-2 inline-block">Open House</span>
                        <p class="text-white font-medium text-sm">Parents engaging with their children's STEAM projects firsthand</p>
                    </div>
                </div>
            </div>

            <!-- Competition 4 -->
            <div class="gallery-item scroll-reveal group relative aspect-square rounded-2xl overflow-hidden cursor-pointer" data-category="competitions" onclick="openLightbox(this)">
                <div class="absolute inset-0 bg-gradient-to-br from-fuchsia-600 to-purple-700 flex items-center justify-center">
                    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'20\' height=\'20\' viewBox=\'0 0 20 20\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.1\' fill-rule=\'evenodd\'%3E%3Ccircle cx=\'3\' cy=\'3\' r=\'3\'/%3E%3Ccircle cx=\'13\' cy=\'13\' r=\'3\'/%3E%3C/g%3E%3C/svg%3E')]"></div>
                    <div class="text-center text-white p-4">
                        <i data-lucide="zap" class="w-10 h-10 mx-auto mb-2 opacity-80"></i>
                        <p class="font-outfit font-bold text-sm">Hackathon</p>
                    </div>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-end p-4">
                    <div>
                        <span class="px-2 py-1 rounded-full bg-fuchsia-600/80 text-white text-xs font-medium mb-2 inline-block">Competition</span>
                        <p class="text-white font-medium text-sm">Intense problem-solving during the STEAM hackathon challenge</p>
                    </div>
                </div>
            </div>

            <!-- Training 4 -->
            <div class="gallery-item scroll-reveal group relative aspect-square rounded-2xl overflow-hidden cursor-pointer" data-category="training" onclick="openLightbox(this)">
                <div class="absolute inset-0 bg-gradient-to-br from-teal-500 to-cyan-600 flex items-center justify-center">
                    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'20\' height=\'20\' viewBox=\'0 0 20 20\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.1\' fill-rule=\'evenodd\'%3E%3Ccircle cx=\'3\' cy=\'3\' r=\'3\'/%3E%3Ccircle cx=\'13\' cy=\'13\' r=\'3\'/%3E%3C/g%3E%3C/svg%3E')]"></div>
                    <div class="text-center text-white p-4">
                        <i data-lucide="microscope" class="w-10 h-10 mx-auto mb-2 opacity-80"></i>
                        <p class="font-outfit font-bold text-sm">Lab Setup</p>
                    </div>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-end p-4">
                    <div>
                        <span class="px-2 py-1 rounded-full bg-teal-500/80 text-white text-xs font-medium mb-2 inline-block">Training</span>
                        <p class="text-white font-medium text-sm">Setting up a new STEAM lab at a partner school</p>
                    </div>
                </div>
            </div>

            <!-- Project 4 -->
            <div class="gallery-item scroll-reveal group relative aspect-square rounded-2xl overflow-hidden cursor-pointer" data-category="projects" onclick="openLightbox(this)">
                <div class="absolute inset-0 bg-gradient-to-br from-yellow-400 to-amber-500 flex items-center justify-center">
                    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'20\' height=\'20\' viewBox=\'0 0 20 20\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.1\' fill-rule=\'evenodd\'%3E%3Ccircle cx=\'3\' cy=\'3\' r=\'3\'/%3E%3Ccircle cx=\'13\' cy=\'13\' r=\'3\'/%3E%3C/g%3E%3C/svg%3E')]"></div>
                    <div class="text-center text-white p-4">
                        <i data-lucide="palette" class="w-10 h-10 mx-auto mb-2 opacity-80"></i>
                        <p class="font-outfit font-bold text-sm">Digital Art</p>
                    </div>
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-end p-4">
                    <div>
                        <span class="px-2 py-1 rounded-full bg-yellow-500/80 text-white text-xs font-medium mb-2 inline-block">Project</span>
                        <p class="text-white font-medium text-sm">Creative digital artwork combining technology and artistic expression</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Stats Banner -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 scroll-reveal">
            <div class="text-center p-6 bg-slate-50 rounded-2xl border border-slate-100">
                <div class="counter font-outfit font-bold text-4xl text-wiz-primary mb-2" data-target="50">0</div>
                <p class="text-slate-500 text-sm font-medium">Partner Schools</p>
            </div>
            <div class="text-center p-6 bg-slate-50 rounded-2xl border border-slate-100">
                <div class="counter font-outfit font-bold text-4xl text-wiz-secondary mb-2" data-target="120">0</div>
                <p class="text-slate-500 text-sm font-medium">Events Hosted</p>
            </div>
            <div class="text-center p-6 bg-slate-50 rounded-2xl border border-slate-100">
                <div class="counter font-outfit font-bold text-4xl text-wiz-accent mb-2" data-target="5000">0</div>
                <p class="text-slate-500 text-sm font-medium">Students Reached</p>
            </div>
            <div class="text-center p-6 bg-slate-50 rounded-2xl border border-slate-100">
                <div class="counter font-outfit font-bold text-4xl text-wiz-success mb-2" data-target="25">0</div>
                <p class="text-slate-500 text-sm font-medium">Competitions Won</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-24 relative overflow-hidden">
    <div class="absolute inset-0 gradient-bg animate-gradient"></div>
    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.05\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 scroll-reveal">
        <div class="w-20 h-20 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center mx-auto mb-8">
            <i data-lucide="camera" class="w-10 h-10 text-white"></i>
        </div>
        <h2 class="font-outfit font-bold text-3xl sm:text-4xl lg:text-5xl text-white mb-6">Be Part of Our Next Event</h2>
        <p class="text-white/80 text-lg mb-10 max-w-2xl mx-auto">
            Join the growing community of schools and students creating amazing things with STEAM. Your success story could be featured here next.
        </p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('frontpages.programs') }}" class="px-8 py-4 rounded-full bg-white text-wiz-primary font-bold text-lg hover:shadow-xl hover:scale-105 transition-all duration-300 flex items-center justify-center gap-2">
                Explore Programs
                <i data-lucide="arrow-right" class="w-5 h-5"></i>
            </a>
            <a href="{{ route('frontpages.contact') }}" class="px-8 py-4 rounded-full bg-white/10 backdrop-blur-sm border border-white/30 text-white font-bold text-lg hover:bg-white/20 transition-all duration-300">
                Partner With Us
            </a>
        </div>
    </div>
</section>

<!-- Lightbox Modal -->
<div id="lightbox" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/90 backdrop-blur-sm" onclick="closeLightbox()"></div>
    <div class="relative z-10 flex items-center justify-center min-h-screen p-4">
        <button onclick="closeLightbox()" class="absolute top-6 right-6 w-12 h-12 rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-white/20 transition-all">
            <i data-lucide="x" class="w-6 h-6"></i>
        </button>
        
        <div class="max-w-4xl w-full bg-white rounded-2xl overflow-hidden shadow-2xl" id="lightbox-content">
            <div class="aspect-video bg-gradient-to-br from-wiz-primary to-wiz-secondary flex items-center justify-center relative">
                <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'20\' height=\'20\' viewBox=\'0 0 20 20\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.1\' fill-rule=\'evenodd\'%3E%3Ccircle cx=\'3\' cy=\'3\' r=\'3\'/%3E%3Ccircle cx=\'13\' cy=\'13\' r=\'3\'/%3E%3C/g%3E%3C/svg%3E')]"></div>
                <div class="text-center text-white p-8" id="lightbox-icon-container">
                    <i data-lucide="image" class="w-20 h-20 mx-auto mb-4 opacity-60" id="lightbox-icon"></i>
                </div>
            </div>
            <div class="p-8">
                <span class="px-3 py-1 rounded-full bg-wiz-primary/10 text-wiz-primary text-xs font-medium mb-3 inline-block" id="lightbox-category">Category</span>
                <h3 class="font-outfit font-bold text-2xl text-slate-800 mb-3" id="lightbox-title">Title</h3>
                <p class="text-slate-500 leading-relaxed" id="lightbox-description">Description</p>
            </div>
        </div>
    </div>
</div>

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

    // Gallery filter functionality
    document.querySelectorAll('.gallery-filter').forEach(button => {
        button.addEventListener('click', function() {
            const filter = this.dataset.filter;
            
            // Update button styles
            document.querySelectorAll('.gallery-filter').forEach(btn => {
                btn.classList.remove('bg-wiz-primary', 'text-white');
                btn.classList.add('bg-slate-100', 'text-slate-600');
            });
            this.classList.remove('bg-slate-100', 'text-slate-600');
            this.classList.add('bg-wiz-primary', 'text-white');
            
            // Filter items
            document.querySelectorAll('.gallery-item').forEach(item => {
                if (filter === 'all' || item.dataset.category === filter) {
                    gsap.to(item, { opacity: 1, scale: 1, duration: 0.4, display: 'block' });
                } else {
                    gsap.to(item, { opacity: 0, scale: 0.9, duration: 0.4, onComplete: () => {
                        item.style.display = 'none';
                    }});
                }
            });
            
            ScrollTrigger.refresh();
        });
    });

    // Lightbox functionality
    function openLightbox(element) {
        const category = element.querySelector('span').textContent;
        const title = element.querySelector('p.font-outfit').textContent;
        const description = element.querySelectorAll('p')[1].textContent;
        const iconName = element.querySelector('i').getAttribute('data-lucide');
        
        document.getElementById('lightbox-category').textContent = category;
        document.getElementById('lightbox-title').textContent = title;
        document.getElementById('lightbox-description').textContent = description;
        
        const iconContainer = document.getElementById('lightbox-icon-container');
        iconContainer.innerHTML = `<i data-lucide="${iconName}" class="w-20 h-20 mx-auto mb-4 opacity-60"></i>`;
        
        const lightbox = document.getElementById('lightbox');
        lightbox.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        
        lucide.createIcons();
        
        gsap.from('#lightbox-content', {
            scale: 0.9,
            opacity: 0,
            duration: 0.3,
            ease: 'power2.out'
        });
    }

    function closeLightbox() {
        const lightbox = document.getElementById('lightbox');
        gsap.to('#lightbox-content', {
            scale: 0.9,
            opacity: 0,
            duration: 0.2,
            ease: 'power2.in',
            onComplete: () => {
                lightbox.classList.add('hidden');
                document.body.style.overflow = '';
            }
        });
    }

    // Close lightbox on Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeLightbox();
    });

    // Counter animation for stats
    const statsSection = document.querySelector('.counter').closest('section');
    if (statsSection) {
        ScrollTrigger.create({
            trigger: statsSection,
            start: 'top 80%',
            onEnter: () => {
                document.querySelectorAll('.counter').forEach(counter => {
                    const target = parseInt(counter.dataset.target);
                    animateCounter(counter, target);
                });
            },
            once: true
        });
    }
</script>
@endpush
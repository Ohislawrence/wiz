@extends('frontpages.layout')
@section('title', 'About Us - Wiz STEAM | STEAM Education for Nigerian Schools')
@section('meta_description', 'Learn about Wiz STEAM by Educational Resource Concept. We transform K-12 education across Nigeria with STEAM training, robotics programs, coding classes, and 21st-century skills development.')
@section('meta_keywords', 'about Wiz STEAM, STEAM education company Nigeria, Educational Resource Concept, STEAM training Nigeria, who we are, our mission')
@section('og_title', 'About Wiz STEAM - Our Mission & Vision')
@section('og_description', 'Learn about Wiz STEAM. We transform young minds into inventors and innovators through cutting-edge STEAM education programs across Nigeria.')

@section('content')

<!-- Hero Section -->
<section class="relative pt-32 pb-20 mesh-bg overflow-hidden">
    <!-- Background Blobs -->
    <div class="hero-blob w-96 h-96 bg-wiz-primary/20 top-0 -left-20"></div>
    <div class="hero-blob w-80 h-80 bg-wiz-secondary/20 top-20 right-0 animation-delay-2000"></div>
    
    <!-- Grid Pattern -->
    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.03\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-50"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center max-w-4xl mx-auto">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white/90 text-sm font-medium mb-6">
                <span class="w-2 h-2 rounded-full bg-wiz-success animate-pulse"></span>
                About Wiz STEAM
            </div>
            
            <h1 class="font-outfit font-bold text-4xl sm:text-5xl lg:text-6xl text-white leading-tight mb-6">
                Nurturing <span class="gradient-text">Inventors</span> & <span class="gradient-text">Innovators</span>
            </h1>
            
            <p class="text-slate-300 text-lg sm:text-xl leading-relaxed max-w-3xl mx-auto">
                Wiz STEAM by Educational Resource Concept is a Tech Company that provides STEAM Education training and products for K-12 teachers and students to nurture the inherent skills in them.
            </p>
        </div>
    </div>
</section>

<!-- Mission, Vision, Goal Cards -->
<section class="py-20 bg-white relative -mt-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Mission -->
            <div class="scroll-reveal group bg-slate-50 rounded-2xl p-8 border border-slate-100 hover:shadow-xl hover:border-wiz-primary/20 transition-all duration-300">
                <div class="w-16 h-16 rounded-2xl bg-wiz-primary/10 flex items-center justify-center mb-6 group-hover:bg-wiz-primary group-hover:scale-110 transition-all duration-300">
                    <i data-lucide="target" class="w-8 h-8 text-wiz-primary group-hover:text-white transition-colors"></i>
                </div>
                <h3 class="font-outfit font-bold text-2xl text-slate-800 mb-3">Our Mission</h3>
                <p class="text-slate-500 leading-relaxed">
                    Develop and foster the 21st century skills inherent in young minds, transforming them into inventors and innovators who can engineer solutions to real-world problems.
                </p>
            </div>

            <!-- Vision -->
            <div class="scroll-reveal group bg-slate-50 rounded-2xl p-8 border border-slate-100 hover:shadow-xl hover:border-wiz-secondary/20 transition-all duration-300">
                <div class="w-16 h-16 rounded-2xl bg-wiz-secondary/10 flex items-center justify-center mb-6 group-hover:bg-wiz-secondary group-hover:scale-110 transition-all duration-300">
                    <i data-lucide="eye" class="w-8 h-8 text-wiz-secondary group-hover:text-white transition-colors"></i>
                </div>
                <h3 class="font-outfit font-bold text-2xl text-slate-800 mb-3">Our Vision</h3>
                <p class="text-slate-500 leading-relaxed">
                    To accelerate teachers' STEAM education knowledge and skills, fostering a ripple effect that enhances their students' creativity, problem-solving, and critical thinking abilities.
                </p>
            </div>

            <!-- Goal -->
            <div class="scroll-reveal group bg-slate-50 rounded-2xl p-8 border border-slate-100 hover:shadow-xl hover:border-wiz-accent/20 transition-all duration-300">
                <div class="w-16 h-16 rounded-2xl bg-wiz-accent/10 flex items-center justify-center mb-6 group-hover:bg-wiz-accent group-hover:scale-110 transition-all duration-300">
                    <i data-lucide="rocket" class="w-8 h-8 text-wiz-accent group-hover:text-white transition-colors"></i>
                </div>
                <h3 class="font-outfit font-bold text-2xl text-slate-800 mb-3">Our Goal</h3>
                <p class="text-slate-500 leading-relaxed">
                    Guarantee full preparation for the Fourth Industrial Revolution by equipping every child with the skills needed to thrive in the global economy of the 21st century.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- What We Do & Approach -->
<section class="py-24 bg-slate-50 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-1/3 h-full bg-gradient-to-l from-wiz-primary/5 to-transparent"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-2 gap-16 items-start">
            <!-- What We Do -->
            <div class="scroll-reveal">
                <span class="inline-block px-4 py-1.5 rounded-full bg-wiz-primary/10 text-wiz-primary font-medium text-sm mb-4">What We Do</span>
                <h2 class="font-outfit font-bold text-3xl sm:text-4xl text-slate-800 mb-8">How We <span class="gradient-text">Deliver</span> STEAM Education</h2>
                
                <div class="space-y-6">
                    <div class="flex items-start gap-4 bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-all duration-300">
                        <div class="w-12 h-12 rounded-xl bg-wiz-primary/10 flex items-center justify-center flex-shrink-0">
                            <i data-lucide="handshake" class="w-6 h-6 text-wiz-primary"></i>
                        </div>
                        <div>
                            <h4 class="font-outfit font-semibold text-lg text-slate-800 mb-1">School Partnerships</h4>
                            <p class="text-slate-500 text-sm leading-relaxed">We partner with schools to integrate STEAM into their curriculum and provide the tools and resources needed to drive the lessons.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-all duration-300">
                        <div class="w-12 h-12 rounded-xl bg-wiz-secondary/10 flex items-center justify-center flex-shrink-0">
                            <i data-lucide="users" class="w-6 h-6 text-wiz-secondary"></i>
                        </div>
                        <div>
                            <h4 class="font-outfit font-semibold text-lg text-slate-800 mb-1">Train-to-Train Workshops</h4>
                            <p class="text-slate-500 text-sm leading-relaxed">Comprehensive teacher training programs that equip educators with the knowledge and skills to deliver effective STEAM lessons.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-all duration-300">
                        <div class="w-12 h-12 rounded-xl bg-wiz-accent/10 flex items-center justify-center flex-shrink-0">
                            <i data-lucide="campfire" class="w-6 h-6 text-wiz-accent"></i>
                        </div>
                        <div>
                            <h4 class="font-outfit font-semibold text-lg text-slate-800 mb-1">Tech Camps & Competitions</h4>
                            <p class="text-slate-500 text-sm leading-relaxed">Organized during school breaks to train young minds using STEAM tools, featuring talent hunts, awards, and open houses.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-all duration-300">
                        <div class="w-12 h-12 rounded-xl bg-wiz-success/10 flex items-center justify-center flex-shrink-0">
                            <i data-lucide="book-open" class="w-6 h-6 text-wiz-success"></i>
                        </div>
                        <div>
                            <h4 class="font-outfit font-semibold text-lg text-slate-800 mb-1">Curriculum Development</h4>
                            <p class="text-slate-500 text-sm leading-relaxed">Standard-based sequence of planned STEAM experiences aligned with objectives, cutting across the three educational domains.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Our Approach -->
            <div class="scroll-reveal">
                <span class="inline-block px-4 py-1.5 rounded-full bg-wiz-secondary/10 text-wiz-secondary font-medium text-sm mb-4">Our Approach</span>
                <h2 class="font-outfit font-bold text-3xl sm:text-4xl text-slate-800 mb-8">The Wiz STEAM <span class="gradient-text">Methodology</span></h2>
                
                <div class="bg-white rounded-2xl p-8 shadow-sm border border-slate-100">
                    <div class="space-y-8">
                        <div class="flex gap-6">
                            <div class="flex flex-col items-center">
                                <div class="w-10 h-10 rounded-full bg-wiz-primary flex items-center justify-center text-white font-bold text-sm">1</div>
                                <div class="w-0.5 h-full bg-wiz-primary/20 mt-2"></div>
                            </div>
                            <div class="pb-8">
                                <h4 class="font-outfit font-semibold text-lg text-slate-800 mb-2">Skill-Based Learning</h4>
                                <p class="text-slate-500 text-sm leading-relaxed">Focus on developing measurable competencies that students can apply across disciplines and real-world scenarios.</p>
                            </div>
                        </div>

                        <div class="flex gap-6">
                            <div class="flex flex-col items-center">
                                <div class="w-10 h-10 rounded-full bg-wiz-secondary flex items-center justify-center text-white font-bold text-sm">2</div>
                                <div class="w-0.5 h-full bg-wiz-secondary/20 mt-2"></div>
                            </div>
                            <div class="pb-8">
                                <h4 class="font-outfit font-semibold text-lg text-slate-800 mb-2">Project-Based Activities</h4>
                                <p class="text-slate-500 text-sm leading-relaxed">Students learn by doing — building robots, coding apps, and creating solutions that address real social and environmental issues.</p>
                            </div>
                        </div>

                        <div class="flex gap-6">
                            <div class="flex flex-col items-center">
                                <div class="w-10 h-10 rounded-full bg-wiz-accent flex items-center justify-center text-white font-bold text-sm">3</div>
                                <div class="w-0.5 h-full bg-wiz-accent/20 mt-2"></div>
                            </div>
                            <div class="pb-8">
                                <h4 class="font-outfit font-semibold text-lg text-slate-800 mb-2">Application-Based Methods</h4>
                                <p class="text-slate-500 text-sm leading-relaxed">Connecting theoretical knowledge to practical applications in coding, robotics, animation, AI, and mobile app development.</p>
                            </div>
                        </div>

                        <div class="flex gap-6">
                            <div class="flex flex-col items-center">
                                <div class="w-10 h-10 rounded-full bg-wiz-success flex items-center justify-center text-white font-bold text-sm">4</div>
                            </div>
                            <div>
                                <h4 class="font-outfit font-semibold text-lg text-slate-800 mb-2">Activity-Based Engagement</h4>
                                <p class="text-slate-500 text-sm leading-relaxed">Interactive exercises that build pupils' confidence and ability in using technology, critical thinking, and creativity.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why STEAM Matters -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 scroll-reveal">
            <span class="inline-block px-4 py-1.5 rounded-full bg-wiz-warning/10 text-wiz-warning font-medium text-sm mb-4">Why STEAM?</span>
            <h2 class="font-outfit font-bold text-3xl sm:text-4xl lg:text-5xl text-slate-800 mb-4">Why <span class="gradient-text">STEAM Education</span> Matters</h2>
            <p class="text-slate-500 text-lg max-w-2xl mx-auto">In a rapidly evolving world, STEAM education is the foundation for preparing students to thrive in the future of work.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="scroll-reveal bg-slate-50 rounded-2xl p-8 text-center border border-slate-100 hover:shadow-lg hover:-translate-y-2 transition-all duration-300">
                <div class="w-16 h-16 rounded-2xl bg-wiz-primary/10 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="brain-circuit" class="w-8 h-8 text-wiz-primary"></i>
                </div>
                <h4 class="font-outfit font-bold text-lg text-slate-800 mb-2">Critical Thinking</h4>
                <p class="text-slate-500 text-sm">Develops analytical skills and the ability to solve complex problems systematically.</p>
            </div>

            <div class="scroll-reveal bg-slate-50 rounded-2xl p-8 text-center border border-slate-100 hover:shadow-lg hover:-translate-y-2 transition-all duration-300">
                <div class="w-16 h-16 rounded-2xl bg-wiz-secondary/10 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="palette" class="w-8 h-8 text-wiz-secondary"></i>
                </div>
                <h4 class="font-outfit font-bold text-lg text-slate-800 mb-2">Creativity</h4>
                <p class="text-slate-500 text-sm">Encourages imagination and the ability to design innovative solutions to real-world challenges.</p>
            </div>

            <div class="scroll-reveal bg-slate-50 rounded-2xl p-8 text-center border border-slate-100 hover:shadow-lg hover:-translate-y-2 transition-all duration-300">
                <div class="w-16 h-16 rounded-2xl bg-wiz-accent/10 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="git-merge" class="w-8 h-8 text-wiz-accent"></i>
                </div>
                <h4 class="font-outfit font-bold text-lg text-slate-800 mb-2">Collaboration</h4>
                <p class="text-slate-500 text-sm">Builds teamwork skills essential for working in diverse, cross-functional environments.</p>
            </div>

            <div class="scroll-reveal bg-slate-50 rounded-2xl p-8 text-center border border-slate-100 hover:shadow-lg hover:-translate-y-2 transition-all duration-300">
                <div class="w-16 h-16 rounded-2xl bg-wiz-success/10 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="cpu" class="w-8 h-8 text-wiz-success"></i>
                </div>
                <h4 class="font-outfit font-bold text-lg text-slate-800 mb-2">Digital Literacy</h4>
                <p class="text-slate-500 text-sm">Equips students with the technical skills needed for the Fourth Industrial Revolution.</p>
            </div>
        </div>
    </div>
</section>

<!-- Our Impact -->
<section class="py-24 bg-slate-50 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-wiz-primary/5 to-transparent"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="scroll-reveal">
                <span class="inline-block px-4 py-1.5 rounded-full bg-wiz-success/10 text-wiz-success font-medium text-sm mb-4">Our Impact</span>
                <h2 class="font-outfit font-bold text-3xl sm:text-4xl text-slate-800 mb-6">Making a <span class="gradient-text">Difference</span> in Education</h2>
                <p class="text-slate-500 text-lg leading-relaxed mb-8">
                    We are in partnership with parents and schools that value knowledge and preparing kids for the future of work. Our programs have reached thousands of students across Nigeria, transforming classrooms into innovation hubs.
                </p>
                
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-white p-6 rounded-xl border border-slate-100">
                        <div class="counter font-outfit font-bold text-3xl text-wiz-primary mb-1" data-target="50">0</div>
                        <p class="text-slate-500 text-sm font-medium">Partner Schools</p>
                    </div>
                    <div class="bg-white p-6 rounded-xl border border-slate-100">
                        <div class="counter font-outfit font-bold text-3xl text-wiz-secondary mb-1" data-target="5000">0</div>
                        <p class="text-slate-500 text-sm font-medium">Students Trained</p>
                    </div>
                    <div class="bg-white p-6 rounded-xl border border-slate-100">
                        <div class="counter font-outfit font-bold text-3xl text-wiz-accent mb-1" data-target="120">0</div>
                        <p class="text-slate-500 text-sm font-medium">Expert Instructors</p>
                    </div>
                    <div class="bg-white p-6 rounded-xl border border-slate-100">
                        <div class="counter font-outfit font-bold text-3xl text-wiz-success mb-1" data-target="25">0</div>
                        <p class="text-slate-500 text-sm font-medium">STEAM Modules</p>
                    </div>
                </div>
            </div>

            <div class="scroll-reveal relative">
                <div class="relative">
                    <div class="absolute -inset-4 bg-gradient-to-r from-wiz-primary to-wiz-secondary rounded-3xl opacity-20 blur-2xl"></div>
                    <div class="relative bg-white rounded-2xl p-8 shadow-xl border border-slate-100">
                        <div class="flex items-center gap-4 mb-8">
                            <div class="w-14 h-14 rounded-full bg-gradient-to-br from-wiz-primary to-wiz-secondary flex items-center justify-center text-white font-bold text-xl">W</div>
                            <div>
                                <h4 class="font-outfit font-bold text-xl text-slate-800">Wiz STEAM</h4>
                                <p class="text-slate-500 text-sm">By Educational Resource Concept</p>
                            </div>
                        </div>
                        
                        <blockquote class="text-slate-600 text-lg italic leading-relaxed mb-6 border-l-4 border-wiz-primary pl-6">
                            "Our mission is to empower every child to engineer solutions to real-life problems, foster 21st century skills in them, and bring their imagination alive."
                        </blockquote>
                        
                        <div class="flex items-center gap-2 text-sm text-slate-500">
                            <i data-lucide="map-pin" class="w-4 h-4 text-wiz-primary"></i>
                            Nigeria
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Partners Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 scroll-reveal">
            <span class="inline-block px-4 py-1.5 rounded-full bg-wiz-primary/10 text-wiz-primary font-medium text-sm mb-4">Partners</span>
            <h2 class="font-outfit font-bold text-3xl sm:text-4xl text-slate-800">Trusted By <span class="gradient-text">Schools</span> & <span class="gradient-text">Organizations</span></h2>
        </div>

        <div class="flex flex-wrap items-center justify-center gap-8 md:gap-12 scroll-reveal">
            @foreach(['image1.PNG','image2.PNG','image3.PNG','image4.PNG','image5.PNG','image6.PNG','image7.PNG','image8.PNG','image9.PNG','image10.PNG','image11.PNG','image12.PNG'] as $partnerImage)
                @if(file_exists(public_path('images/partners/' . $partnerImage)))
                    <div class="h-14 md:h-20 w-auto grayscale hover:grayscale-0 opacity-50 hover:opacity-100 transition-all duration-300 flex items-center">
                        <img src="{{ asset('images/partners/' . $partnerImage) }}" 
                             alt="Partner" 
                             class="h-full w-auto max-w-[140px] object-contain"
                             loading="lazy">
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-24 relative overflow-hidden">
    <div class="absolute inset-0 gradient-bg animate-gradient"></div>
    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.05\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 scroll-reveal">
        <div class="w-20 h-20 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center mx-auto mb-8">
            <i data-lucide="rocket" class="w-10 h-10 text-white"></i>
        </div>
        <h2 class="font-outfit font-bold text-3xl sm:text-4xl lg:text-5xl text-white mb-6">Ready to Transform Your School?</h2>
        <p class="text-white/80 text-lg mb-10 max-w-2xl mx-auto">
            Join the growing community of schools and educators committed to preparing students for the future. Let's build the next generation of innovators together.
        </p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('frontpages.contact') }}" class="px-8 py-4 rounded-full bg-white text-wiz-primary font-bold text-lg hover:shadow-xl hover:scale-105 transition-all duration-300 flex items-center justify-center gap-2">
                Partner With Us
                <i data-lucide="arrow-right" class="w-5 h-5"></i>
            </a>
            <a href="{{ route('frontpages.programs') }}" class="px-8 py-4 rounded-full bg-white/10 backdrop-blur-sm border border-white/30 text-white font-bold text-lg hover:bg-white/20 transition-all duration-300">
                Explore Programs
            </a>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    // Helper function to animate numbers (smoothly counts up to the target)
    function animateCounter(element, target) {
        const duration = 2000;
        const startTime = performance.now();
        
        function update(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            
            // Easing function for smooth slowing down at the end
            const easeOutQuad = progress * (2 - progress);
            const currentValue = Math.floor(target * easeOutQuad);
            
            element.textContent = currentValue.toLocaleString();
            
            if (progress < 1) {
                requestAnimationFrame(update);
            }
        }
        requestAnimationFrame(update);
    }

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

    // Counter animation for impact section
    const impactSection = document.querySelector('.counter')?.closest('section');
    if (impactSection) {
        ScrollTrigger.create({
            trigger: impactSection,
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
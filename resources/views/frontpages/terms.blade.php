@extends('frontpages.layout')

@section('title', 'Terms of Service - Wiz STEAM | Legal & Usage Terms')
@section('meta_description', 'Read the Wiz STEAM Terms of Service. Understand your rights and responsibilities when using our STEAM education programs, products, and website services.')
@section('meta_keywords', 'Wiz STEAM terms of service, legal terms, usage agreement, STEAM education terms, website terms Nigeria')
@section('meta_robots', 'noindex, follow')
@section('og_title', 'Terms of Service - Wiz STEAM')
@section('og_description', 'Read the Wiz STEAM Terms of Service for our STEAM education programs and products.')

@push('structured-data')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@type": "WebPage",
    "@id": "{{ route('frontpages.terms') }}#page",
    "name": "Terms of Service",
    "description": "Wiz STEAM Terms of Service explains your rights and responsibilities.",
    "publisher": { "@id": "{{ url('/') }}#organization" },
    "breadcrumb": {
        "@type": "BreadcrumbList",
        "itemListElement": [
            { "@type": "ListItem", "position": 1, "name": "Home", "item": "{{ route('frontpages.home') }}" },
            { "@type": "ListItem", "position": 2, "name": "Terms of Service", "item": "{{ route('frontpages.terms') }}" }
        ]
    }
}
</script>
@endpush

@section('content')

<!-- Hero Section -->
<section class="relative pt-32 pb-16 mesh-bg overflow-hidden">
    <div class="hero-blob w-96 h-96 bg-wiz-primary/20 top-0 -left-20"></div>
    <div class="hero-blob w-80 h-80 bg-wiz-secondary/20 top-20 right-10 animation-delay-2000"></div>
    
    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.03\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-50"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center max-w-3xl mx-auto">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white/90 text-sm font-medium mb-6">
                <i data-lucide="shield" class="w-4 h-4"></i>
                Legal
            </div>
            <h1 class="font-outfit font-bold text-4xl sm:text-5xl text-white leading-tight mb-4">
                Terms of <span class="gradient-text">Service</span>
            </h1>
            <p class="text-slate-300 text-lg">Last updated: July 13, 2026</p>
        </div>
    </div>
</section>

<!-- Content -->
<section class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="scroll-reveal prose prose-slate max-w-none">
            <div class="bg-slate-50 rounded-2xl p-8 border border-slate-100 mb-12">
                <p class="text-slate-600 leading-relaxed m-0">
                    Please read these Terms of Service carefully before using the Wiz STEAM website and services. By accessing or using our services, you agree to be bound by these terms.
                </p>
            </div>

            <h2 class="font-outfit font-bold text-2xl text-slate-800 mt-12 mb-4">1. Acceptance of Terms</h2>
            <p class="text-slate-600 leading-relaxed mb-6">
                By accessing and using the Wiz STEAM website (<a href="{{ url('/') }}" class="text-wiz-primary hover:underline">wizsteam.com</a>), mobile applications, and services (collectively, the "Services"), you accept and agree to be bound by these Terms of Service. If you do not agree to these terms, please do not use our Services.
            </p>
            <p class="text-slate-600 leading-relaxed mb-6">
                These Terms apply to all visitors, users, schools, teachers, parents, and others who access or use the Services. We reserve the right to update these Terms at any time, and we will notify you of significant changes by posting the new Terms on this page with an updated date.
            </p>

            <h2 class="font-outfit font-bold text-2xl text-slate-800 mt-12 mb-4">2. Description of Services</h2>
            <p class="text-slate-600 leading-relaxed mb-6">
                Wiz STEAM by Educational Resource Concept is a technology company that provides STEAM (Science, Technology, Engineering, Arts, and Mathematics) education training and products for K-12 teachers and students. Our Services include:
            </p>
            <ul class="space-y-3 mb-6 text-slate-600">
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-primary mt-0.5 flex-shrink-0"></i>
                    <span>School partnership programs (Smart Start) for STEAM curriculum integration</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-primary mt-0.5 flex-shrink-0"></i>
                    <span>Holiday STEAM camps and training programs (STEAM Now)</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-primary mt-0.5 flex-shrink-0"></i>
                    <span>Teacher training and e-learning platforms for STEAM education</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-primary mt-0.5 flex-shrink-0"></i>
                    <span>Educational products including Chim:bit robotics kits, curricula, activity books, and textbooks</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-primary mt-0.5 flex-shrink-0"></i>
                    <span>STEAM competitions, talent hunts, open houses, and awards programs</span>
                </li>
            </ul>

            <h2 class="font-outfit font-bold text-2xl text-slate-800 mt-12 mb-4">3. Eligibility and Accounts</h2>
            <p class="text-slate-600 leading-relaxed mb-6">
                To use certain features of our Services, you may need to create an account. You must be at least 18 years old to create an account, or have parental/guardian consent if you are under 18. Schools and organizations may register authorized representatives to manage their accounts.
            </p>
            <p class="text-slate-600 leading-relaxed mb-6">
                You are responsible for maintaining the confidentiality of your account credentials and for all activities that occur under your account. You agree to notify us immediately of any unauthorized use of your account or any other breach of security.
            </p>

            <h2 class="font-outfit font-bold text-2xl text-slate-800 mt-12 mb-4">4. School Partnerships and Programs</h2>
            <p class="text-slate-600 leading-relaxed mb-6">
                For our Smart Start program, schools must enter into a partnership agreement with Wiz STEAM. This agreement will specify the scope of services, duration, fees, and responsibilities of both parties. All partnership agreements are subject to separate contractual terms in addition to these Terms of Service.
            </p>
            <p class="text-slate-600 leading-relaxed mb-6">
                Schools agree to provide adequate facilities, supervision, and support for STEAM program implementation as agreed upon in the partnership terms. Wiz STEAM reserves the right to terminate partnerships where schools fail to meet their obligations.
            </p>

            <h2 class="font-outfit font-bold text-2xl text-slate-800 mt-12 mb-4">5. Payments and Refunds</h2>
            <p class="text-slate-600 leading-relaxed mb-6">
                Fees for our programs, products, and services are as quoted on our website or in our proposals. All payments are due as specified in the invoice or agreement. We accept payment via bank transfer, and other methods as indicated during checkout or in your agreement.
            </p>
            <p class="text-slate-600 leading-relaxed mb-6">
                Refund policies vary by program and product:
            </p>
            <ul class="space-y-3 mb-6 text-slate-600">
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-primary mt-0.5 flex-shrink-0"></i>
                    <span><strong>Programs:</strong> Cancellations made 30 days or more before program start date may receive a full refund minus administrative fees. Cancellations within 30 days may receive partial credit toward future programs.</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-primary mt-0.5 flex-shrink-0"></i>
                    <span><strong>Physical Products:</strong> Unopened and undamaged products may be returned within 14 days of delivery for a full refund. Shipping costs are non-refundable.</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-primary mt-0.5 flex-shrink-0"></i>
                    <span><strong>Digital Products:</strong> Digital downloads and e-learning access are generally non-refundable once accessed or downloaded, unless the product is defective.</span>
                </li>
            </ul>

            <h2 class="font-outfit font-bold text-2xl text-slate-800 mt-12 mb-4">6. Intellectual Property</h2>
            <p class="text-slate-600 leading-relaxed mb-6">
                All content on the Wiz STEAM website and in our products — including text, graphics, logos, images, videos, curricula, lesson plans, activity books, and software — is the property of Educational Resource Concept or our licensors and is protected by Nigerian and international copyright, trademark, and other intellectual property laws.
            </p>
            <p class="text-slate-600 leading-relaxed mb-6">
                Schools and teachers who purchase our curriculum and teacher guides receive a limited, non-exclusive, non-transferable license to use these materials for educational purposes within their registered institution. Resale, redistribution, or commercial use of our materials without written permission is strictly prohibited.
            </p>

            <h2 class="font-outfit font-bold text-2xl text-slate-800 mt-12 mb-4">7. User Conduct</h2>
            <p class="text-slate-600 leading-relaxed mb-6">
                You agree not to use our Services to:
            </p>
            <ul class="space-y-3 mb-6 text-slate-600">
                <li class="flex items-start gap-3">
                    <i data-lucide="x-circle" class="w-5 h-5 text-red-500 mt-0.5 flex-shrink-0"></i>
                    <span>Violate any applicable laws or regulations</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="x-circle" class="w-5 h-5 text-red-500 mt-0.5 flex-shrink-0"></i>
                    <span>Infringe on the intellectual property rights of others</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="x-circle" class="w-5 h-5 text-red-500 mt-0.5 flex-shrink-0"></i>
                    <span>Transmit harmful code, malware, or viruses</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="x-circle" class="w-5 h-5 text-red-500 mt-0.5 flex-shrink-0"></i>
                    <span>Harass, abuse, or harm other users, students, or staff</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="x-circle" class="w-5 h-5 text-red-500 mt-0.5 flex-shrink-0"></i>
                    <span>Attempt to gain unauthorized access to our systems or data</span>
                </li>
            </ul>

            <h2 class="font-outfit font-bold text-2xl text-slate-800 mt-12 mb-4">8. Limitation of Liability</h2>
            <p class="text-slate-600 leading-relaxed mb-6">
                To the maximum extent permitted by law, Wiz STEAM and Educational Resource Concept shall not be liable for any indirect, incidental, special, consequential, or punitive damages arising out of or relating to your use of our Services. This includes, but is not limited to, damages for loss of profits, goodwill, data, or other intangible losses.
            </p>
            <p class="text-slate-600 leading-relaxed mb-6">
                Our total liability for any claim arising from these Terms or our Services shall not exceed the amount you paid to Wiz STEAM for the specific service or product giving rise to the claim in the 12 months preceding the claim.
            </p>

            <h2 class="font-outfit font-bold text-2xl text-slate-800 mt-12 mb-4">9. Indemnification</h2>
            <p class="text-slate-600 leading-relaxed mb-6">
                You agree to indemnify, defend, and hold harmless Wiz STEAM, Educational Resource Concept, and our officers, directors, employees, and agents from any claims, liabilities, damages, losses, and expenses (including reasonable legal fees) arising out of or in connection with your use of our Services, your violation of these Terms, or your violation of any rights of a third party.
            </p>

            <h2 class="font-outfit font-bold text-2xl text-slate-800 mt-12 mb-4">10. Termination</h2>
            <p class="text-slate-600 leading-relaxed mb-6">
                We may terminate or suspend your access to our Services immediately, without prior notice or liability, for any reason, including if you breach these Terms. Upon termination, your right to use the Services will immediately cease.
            </p>
            <p class="text-slate-600 leading-relaxed mb-6">
                Provisions that by their nature should survive termination shall survive, including ownership provisions, warranty disclaimers, indemnity, and limitations of liability.
            </p>

            <h2 class="font-outfit font-bold text-2xl text-slate-800 mt-12 mb-4">11. Governing Law</h2>
            <p class="text-slate-600 leading-relaxed mb-6">
                These Terms shall be governed by and construed in accordance with the laws of the Federal Republic of Nigeria. Any disputes arising from these Terms or our Services shall be subject to the exclusive jurisdiction of the courts of Nigeria.
            </p>

            <h2 class="font-outfit font-bold text-2xl text-slate-800 mt-12 mb-4">12. Contact Us</h2>
            <p class="text-slate-600 leading-relaxed mb-6">
                If you have any questions about these Terms of Service, please contact us:
            </p>
            <div class="bg-slate-50 rounded-xl p-6 border border-slate-100">
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <i data-lucide="mail" class="w-5 h-5 text-wiz-primary"></i>
                        <a href="mailto:wizsteamnigeria@gmail.com" class="text-slate-700 hover:text-wiz-primary transition-colors">wizsteamnigeria@gmail.com</a>
                    </div>
                    <div class="flex items-center gap-3">
                        <i data-lucide="phone" class="w-5 h-5 text-wiz-primary"></i>
                        <a href="tel:+2349074022886" class="text-slate-700 hover:text-wiz-primary transition-colors">+234 907 402 2886</a>
                    </div>
                    <div class="flex items-center gap-3">
                        <i data-lucide="map-pin" class="w-5 h-5 text-wiz-primary"></i>
                        <span class="text-slate-700">Nigeria</span>
                    </div>
                </div>
            </div>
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
</script>
@endpush
@extends('frontpages.layout')
  
  @section('title', 'Privacy Policy - Wiz STEAM | How We Protect Your Data')
  @section('meta_description', 'Read the Wiz STEAM Privacy Policy to understand how we collect, use, and protect your personal information. We are committed to safeguarding your privacy and data security.')
  @section('meta_keywords', 'Wiz STEAM privacy policy, data protection, privacy Nigeria, student data privacy, privacy policy STEAM education')
  @section('meta_robots', 'noindex, follow')
  @section('og_title', 'Privacy Policy - Wiz STEAM')
  @section('og_description', 'How Wiz STEAM collects, uses, and protects your personal information.')

  @push('structured-data')
  <script type="application/ld+json">
  {
      "@@context": "https://schema.org",
      "@type": "WebPage",
      "@id": "{{ route('frontpages.privacy') }}#page",
      "name": "Privacy Policy",
      "description": "Wiz STEAM Privacy Policy explains how we collect and protect your data.",
      "publisher": { "@id": "{{ url('/') }}#organization" },
      "breadcrumb": {
          "@type": "BreadcrumbList",
          "itemListElement": [
              { "@type": "ListItem", "position": 1, "name": "Home", "item": "{{ route('frontpages.home') }}" },
              { "@type": "ListItem", "position": 2, "name": "Privacy Policy", "item": "{{ route('frontpages.privacy') }}" }
          ]
      }
  }
  </script>
  @endpush

  @section('content')

<!-- Hero Section -->
<section class="relative pt-32 pb-16 mesh-bg overflow-hidden">
    <div class="hero-blob w-96 h-96 bg-wiz-secondary/20 top-0 -right-20"></div>
    <div class="hero-blob w-80 h-80 bg-wiz-primary/20 top-20 left-0 animation-delay-2000"></div>
    
    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.03\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-50"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center max-w-3xl mx-auto">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-white/90 text-sm font-medium mb-6">
                <i data-lucide="lock" class="w-4 h-4"></i>
                Your Privacy Matters
            </div>
            <h1 class="font-outfit font-bold text-4xl sm:text-5xl text-white leading-tight mb-4">
                Privacy <span class="gradient-text">Policy</span>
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
                    At Wiz STEAM, we take your privacy seriously. This Privacy Policy explains how we collect, use, store, and protect your personal information when you use our website, programs, and services.
                </p>
            </div>

            <h2 class="font-outfit font-bold text-2xl text-slate-800 mt-12 mb-4">1. Information We Collect</h2>
            <p class="text-slate-600 leading-relaxed mb-4">
                We collect information that you provide directly to us, as well as information collected automatically when you use our Services.
            </p>
            
            <h3 class="font-outfit font-semibold text-lg text-slate-700 mt-8 mb-3">1.1 Information You Provide</h3>
            <ul class="space-y-3 mb-6 text-slate-600">
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-secondary mt-0.5 flex-shrink-0"></i>
                    <span><strong>Account Information:</strong> Name, email address, phone number, school name, and role when you register for our services or programs.</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-secondary mt-0.5 flex-shrink-0"></i>
                    <span><strong>Student Information:</strong> For program enrollment, we may collect student names, ages, grade levels, and parent/guardian contact details. We only collect student information with appropriate consent.</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-secondary mt-0.5 flex-shrink-0"></i>
                    <span><strong>Payment Information:</strong> Billing address and payment details processed through secure payment providers. We do not store full credit card numbers on our servers.</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-secondary mt-0.5 flex-shrink-0"></i>
                    <span><strong>Communications:</strong> Information you provide when contacting us, including emails, form submissions, and feedback.</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-secondary mt-0.5 flex-shrink-0"></i>
                    <span><strong>Program Content:</strong> Student projects, assignments, and creative work created during our programs may be collected for assessment and showcase purposes.</span>
                </li>
            </ul>

            <h3 class="font-outfit font-semibold text-lg text-slate-700 mt-8 mb-3">1.2 Automatically Collected Information</h3>
            <ul class="space-y-3 mb-6 text-slate-600">
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-secondary mt-0.5 flex-shrink-0"></i>
                    <span><strong>Device Information:</strong> IP address, browser type, operating system, and device identifiers.</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-secondary mt-0.5 flex-shrink-0"></i>
                    <span><strong>Usage Data:</strong> Pages visited, time spent on pages, links clicked, and features used.</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-secondary mt-0.5 flex-shrink-0"></i>
                    <span><strong>Cookies:</strong> We use cookies and similar technologies to enhance your experience and analyze site usage. See our Cookie section below for more details.</span>
                </li>
            </ul>

            <h2 class="font-outfit font-bold text-2xl text-slate-800 mt-12 mb-4">2. How We Use Your Information</h2>
            <p class="text-slate-600 leading-relaxed mb-4">
                We use the information we collect for the following purposes:
            </p>
            <ul class="space-y-3 mb-6 text-slate-600">
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-secondary mt-0.5 flex-shrink-0"></i>
                    <span><strong>Service Delivery:</strong> To provide, maintain, and improve our STEAM programs, products, and services.</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-secondary mt-0.5 flex-shrink-0"></i>
                    <span><strong>Communication:</strong> To respond to inquiries, send program updates, newsletters, and administrative messages.</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-secondary mt-0.5 flex-shrink-0"></i>
                    <span><strong>Program Management:</strong> To enroll students, track progress, issue certificates, and coordinate with partner schools.</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-secondary mt-0.5 flex-shrink-0"></i>
                    <span><strong>Marketing:</strong> To share relevant program information, success stories, and promotional offers (with your consent where required).</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-secondary mt-0.5 flex-shrink-0"></i>
                    <span><strong>Analytics:</strong> To understand how our Services are used and to improve user experience and program quality.</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-secondary mt-0.5 flex-shrink-0"></i>
                    <span><strong>Legal Compliance:</strong> To comply with applicable laws, regulations, and legal processes.</span>
                </li>
            </ul>

            <h2 class="font-outfit font-bold text-2xl text-slate-800 mt-12 mb-4">3. How We Share Your Information</h2>
            <p class="text-slate-600 leading-relaxed mb-6">
                We do not sell your personal information. We may share your information in the following limited circumstances:
            </p>
            <ul class="space-y-3 mb-6 text-slate-600">
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-secondary mt-0.5 flex-shrink-0"></i>
                    <span><strong>Service Providers:</strong> We share information with trusted third-party vendors who perform services on our behalf, such as payment processing, email delivery, and website hosting. These providers are contractually bound to protect your information.</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-secondary mt-0.5 flex-shrink-0"></i>
                    <span><strong>School Partners:</strong> With partner schools, we share student information necessary for program coordination, with appropriate consent from parents/guardians.</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-secondary mt-0.5 flex-shrink-0"></i>
                    <span><strong>Legal Requirements:</strong> We may disclose information if required by law, court order, or governmental regulation, or to protect our rights, property, or safety.</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-secondary mt-0.5 flex-shrink-0"></i>
                    <span><strong>Business Transfers:</strong> In the event of a merger, acquisition, or sale of assets, your information may be transferred as part of that transaction.</span>
                </li>
            </ul>

            <h2 class="font-outfit font-bold text-2xl text-slate-800 mt-12 mb-4">4. Children's Privacy</h2>
            <p class="text-slate-600 leading-relaxed mb-6">
                Wiz STEAM works extensively with children through our educational programs. We are committed to protecting children's privacy in accordance with applicable laws.
            </p>
            <p class="text-slate-600 leading-relaxed mb-6">
                We collect student information only with verifiable parental or school consent. Parents and guardians have the right to review their child's information, request corrections, and request deletion of personal information. To exercise these rights, please contact us at <a href="mailto:wizsteamnigeria@gmail.com" class="text-wiz-secondary hover:underline">wizsteamnigeria@gmail.com</a>.
            </p>
            <p class="text-slate-600 leading-relaxed mb-6">
                We do not knowingly collect personal information directly from children under 13 without parental consent. If we learn that we have collected personal information from a child under 13 without proper consent, we will delete that information as quickly as possible.
            </p>

            <h2 class="font-outfit font-bold text-2xl text-slate-800 mt-12 mb-4">5. Data Security</h2>
            <p class="text-slate-600 leading-relaxed mb-6">
                We implement appropriate technical and organizational measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. These measures include:
            </p>
            <ul class="space-y-3 mb-6 text-slate-600">
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-secondary mt-0.5 flex-shrink-0"></i>
                    <span>Encryption of sensitive data in transit and at rest</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-secondary mt-0.5 flex-shrink-0"></i>
                    <span>Regular security assessments and vulnerability testing</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-secondary mt-0.5 flex-shrink-0"></i>
                    <span>Access controls and authentication requirements</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-secondary mt-0.5 flex-shrink-0"></i>
                    <span>Staff training on data protection and privacy practices</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-secondary mt-0.5 flex-shrink-0"></i>
                    <span>Secure data storage with reputable cloud providers</span>
                </li>
            </ul>
            <p class="text-slate-600 leading-relaxed mb-6">
                While we strive to protect your information, no method of transmission over the internet or electronic storage is 100% secure. We cannot guarantee absolute security but commit to promptly notifying you of any data breaches as required by law.
            </p>

            <h2 class="font-outfit font-bold text-2xl text-slate-800 mt-12 mb-4">6. Cookies and Tracking Technologies</h2>
            <p class="text-slate-600 leading-relaxed mb-6">
                We use cookies and similar tracking technologies to enhance your browsing experience, analyze site traffic, and understand user behavior.
            </p>
            <div class="bg-slate-50 rounded-xl p-6 border border-slate-100 mb-6">
                <h4 class="font-outfit font-semibold text-slate-800 mb-3">Types of Cookies We Use:</h4>
                <ul class="space-y-2 text-slate-600">
                    <li class="flex items-start gap-2">
                        <span class="text-wiz-secondary font-bold">•</span>
                        <span><strong>Essential Cookies:</strong> Necessary for the website to function properly (e.g., login sessions, security).</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-wiz-secondary font-bold">•</span>
                        <span><strong>Analytical Cookies:</strong> Help us understand how visitors interact with our website (e.g., Google Analytics).</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-wiz-secondary font-bold">•</span>
                        <span><strong>Functional Cookies:</strong> Remember your preferences and settings for a better experience.</span>
                    </li>
                </ul>
            </div>
            <p class="text-slate-600 leading-relaxed mb-6">
                You can control cookies through your browser settings. Please note that disabling certain cookies may affect the functionality of our website.
            </p>

            <h2 class="font-outfit font-bold text-2xl text-slate-800 mt-12 mb-4">7. Your Rights and Choices</h2>
            <p class="text-slate-600 leading-relaxed mb-4">
                Depending on your location, you may have the following rights regarding your personal information:
            </p>
            <ul class="space-y-3 mb-6 text-slate-600">
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-secondary mt-0.5 flex-shrink-0"></i>
                    <span><strong>Access:</strong> Request a copy of the personal information we hold about you.</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-secondary mt-0.5 flex-shrink-0"></i>
                    <span><strong>Correction:</strong> Request that we correct inaccurate or incomplete information.</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-secondary mt-0.5 flex-shrink-0"></i>
                    <span><strong>Deletion:</strong> Request deletion of your personal information, subject to legal obligations.</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-secondary mt-0.5 flex-shrink-0"></i>
                    <span><strong>Withdrawal of Consent:</strong> Withdraw consent for marketing communications at any time.</span>
                </li>
                <li class="flex items-start gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-wiz-secondary mt-0.5 flex-shrink-0"></i>
                    <span><strong>Data Portability:</strong> Request transfer of your data to another service provider where applicable.</span>
                </li>
            </ul>
            <p class="text-slate-600 leading-relaxed mb-6">
                To exercise any of these rights, please contact us using the information provided at the end of this policy. We will respond to your request within 30 days.
            </p>

            <h2 class="font-outfit font-bold text-2xl text-slate-800 mt-12 mb-4">8. Data Retention</h2>
            <p class="text-slate-600 leading-relaxed mb-6">
                We retain your personal information for as long as necessary to fulfill the purposes outlined in this Privacy Policy, unless a longer retention period is required or permitted by law. For student information, we retain records for the duration of the program plus a reasonable period for administrative and legal purposes.
            </p>
            <p class="text-slate-600 leading-relaxed mb-6">
                When your information is no longer needed, we will securely delete or anonymize it in accordance with our data retention policies.
            </p>

            <h2 class="font-outfit font-bold text-2xl text-slate-800 mt-12 mb-4">9. Third-Party Links</h2>
            <p class="text-slate-600 leading-relaxed mb-6">
                Our website may contain links to third-party websites, services, or applications. We are not responsible for the privacy practices or content of these third parties. We encourage you to review the privacy policies of any third-party sites you visit.
            </p>

            <h2 class="font-outfit font-bold text-2xl text-slate-800 mt-12 mb-4">10. Changes to This Privacy Policy</h2>
            <p class="text-slate-600 leading-relaxed mb-6">
                We may update this Privacy Policy from time to time to reflect changes in our practices, legal requirements, or service offerings. We will notify you of significant changes by posting the updated policy on this page with a revised date. We encourage you to review this policy periodically.
            </p>

            <h2 class="font-outfit font-bold text-2xl text-slate-800 mt-12 mb-4">11. Contact Us</h2>
            <p class="text-slate-600 leading-relaxed mb-6">
                If you have any questions, concerns, or requests regarding this Privacy Policy or our data practices, please contact us:
            </p>
            <div class="bg-slate-50 rounded-xl p-6 border border-slate-100 mb-6">
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <i data-lucide="mail" class="w-5 h-5 text-wiz-secondary"></i>
                        <a href="mailto:wizsteamnigeria@gmail.com" class="text-slate-700 hover:text-wiz-secondary transition-colors">wizsteamnigeria@gmail.com</a>
                    </div>
                    <div class="flex items-center gap-3">
                        <i data-lucide="phone" class="w-5 h-5 text-wiz-secondary"></i>
                        <a href="tel:+2349074022886" class="text-slate-700 hover:text-wiz-secondary transition-colors">+234 907 402 2886</a>
                    </div>
                    <div class="flex items-center gap-3">
                        <i data-lucide="map-pin" class="w-5 h-5 text-wiz-secondary"></i>
                        <span class="text-slate-700">Nigeria</span>
                    </div>
                </div>
            </div>
            <p class="text-slate-600 leading-relaxed">
                We are committed to addressing your privacy concerns and will make every effort to resolve any issues promptly and fairly.
            </p>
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
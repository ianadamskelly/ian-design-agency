<x-layout
    title="Brand, Website, and Digital Growth Systems"
    description="Ian Design Agency helps schools, small businesses, and growing organizations build professional brands, websites, content systems, and AI-powered workflows."
>
    <section class="bg-agency-dark text-white">
        <div class="mx-auto grid min-h-[calc(100vh-5rem)] max-w-[1200px] items-center gap-12 px-4 py-16 sm:px-6 lg:grid-cols-[1.05fr_0.95fr] lg:px-8">
            <div>
                <p class="mb-5 text-sm font-bold uppercase tracking-normal text-agency-primary">Professional growth systems for practical teams</p>
                <h1 class="max-w-4xl text-4xl font-extrabold leading-tight sm:text-5xl lg:text-6xl">
                    Build a brand and digital presence that makes people trust you faster.
                </h1>
                <p class="mt-6 max-w-2xl text-lg leading-8 text-white/75">
                    Ian Design Agency helps schools, small businesses, and growing organizations create professional branding, websites, marketing content, and AI-powered systems that attract attention, generate enquiries, and support growth.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <x-button href="{{ route('book-call.create') }}">Book a Free Strategy Call</x-button>
                    <x-button href="{{ route('case-studies.index') }}" variant="secondary">View Our Work</x-button>
                </div>
                <div class="mt-8 flex flex-wrap gap-3 text-sm font-semibold text-white/70">
                    <span class="rounded-full border border-white/15 px-4 py-2">Branding</span>
                    <span class="rounded-full border border-white/15 px-4 py-2">Websites</span>
                    <span class="rounded-full border border-white/15 px-4 py-2">School campaigns</span>
                    <span class="rounded-full border border-white/15 px-4 py-2">AI systems</span>
                </div>
            </div>

            <div class="relative">
                <div class="overflow-hidden rounded-[28px] border border-white/10 bg-white p-2 shadow-agency-card">
                    <img
                        src="{{ asset('images/site/ida-homepage-hero.webp') }}"
                        alt="Homepage hero mockup showing website, brand board, school campaign poster, checklist, and workflow cards for Ian Design Agency"
                        class="aspect-[3/2] w-full rounded-[22px] object-cover"
                        loading="eager"
                        decoding="async"
                        fetchpriority="high"
                    >
                </div>
            </div>
        </div>
    </section>

    <x-section
        tone="cream"
        eyebrow="The problem"
        title="Good work can still lose trust when the presentation feels unclear."
        intro="Your business may already be valuable, but inconsistent branding, outdated websites, and random content make potential clients hesitate before they speak to you."
    >
        <div class="grid gap-4 md:grid-cols-3">
            <x-card><h3 class="font-heading text-xl font-extrabold">Unclear first impression</h3><p class="mt-3 text-sm leading-6 text-agency-gray">People cannot quickly tell what you do, who you help, or why they should trust you.</p></x-card>
            <x-card><h3 class="font-heading text-xl font-extrabold">Scattered content</h3><p class="mt-3 text-sm leading-6 text-agency-gray">Designs, posts, campaigns, and pages feel disconnected instead of working as one system.</p></x-card>
            <x-card><h3 class="font-heading text-xl font-extrabold">Manual follow-up</h3><p class="mt-3 text-sm leading-6 text-agency-gray">Leads arrive from different places, but there is no simple process for tracking next steps.</p></x-card>
        </div>
    </x-section>

    @if ($services->isNotEmpty())
        <x-section
            id="services"
            eyebrow="Service systems"
            title="Everything you need to look trusted, launch clearly, and stay consistent."
            intro="Choose a focused service or combine several into a practical growth system for your school, business, or organization."
        >
            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($services as $service)
                    <x-service-card :service="$service" />
                @endforeach
            </div>
        </x-section>
    @endif

    @if ($packages->isNotEmpty())
        <x-section
            id="packages"
            tone="cream"
            eyebrow="Packages"
            title="Start with the package that matches your stage."
            intro="Each package is built around a practical outcome, clear deliverables, and a next step that is easy to understand."
        >
            <div class="grid gap-5 lg:grid-cols-3">
                @foreach ($packages as $package)
                    <x-package-card :package="$package" />
                @endforeach
            </div>
        </x-section>
    @endif

    @if ($caseStudies->isNotEmpty())
        <x-section
            id="work"
            eyebrow="Proof"
            title="Case studies built around practical business outcomes."
            intro="The work should show what changed: clearer communication, stronger presentation, faster rollout, and better trust."
        >
            <div class="grid gap-5 md:grid-cols-2">
                @foreach ($caseStudies as $caseStudy)
                    <x-case-study-card :case-study="$caseStudy" />
                @endforeach
            </div>
        </x-section>
    @endif

    @if ($resources->isNotEmpty() || $products->isNotEmpty())
        <x-section
            id="resources"
            tone="cream"
            eyebrow="Digital resources"
            title="Templates and resources for faster execution."
            intro="Start with a practical resource now, then upgrade into done-with-you or done-for-you support when you are ready."
        >
            @if ($resources->isNotEmpty())
                <div class="grid gap-5 md:grid-cols-3">
                    @foreach ($resources as $resource)
                        <x-resource-card :resource="$resource" />
                    @endforeach
                </div>
            @endif

            @if ($products->isNotEmpty())
                <div class="mt-8 grid gap-5 md:grid-cols-3">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            @endif
        </x-section>
    @endif

    <x-section
        eyebrow="How it works"
        title="A clear process from messy idea to organized system."
    >
        <div class="grid gap-5 md:grid-cols-3">
            <x-card><p class="text-sm font-bold text-agency-primary">01</p><h3 class="mt-2 font-heading text-xl font-extrabold">Clarify</h3><p class="mt-3 text-sm leading-6 text-agency-gray">We identify the audience, offer, message, and assets that matter most.</p></x-card>
            <x-card><p class="text-sm font-bold text-agency-primary">02</p><h3 class="mt-2 font-heading text-xl font-extrabold">Build</h3><p class="mt-3 text-sm leading-6 text-agency-gray">We create the brand, website, campaign, content, or workflow system.</p></x-card>
            <x-card><p class="text-sm font-bold text-agency-primary">03</p><h3 class="mt-2 font-heading text-xl font-extrabold">Improve</h3><p class="mt-3 text-sm leading-6 text-agency-gray">We support launch, follow-up, and iteration so the system keeps working.</p></x-card>
        </div>
    </x-section>

    @if ($testimonials->count() >= 2)
        <x-section tone="cream" eyebrow="Client voice" title="What clients appreciate most.">
            <div class="grid gap-5 md:grid-cols-3">
                @foreach ($testimonials as $testimonial)
                    <x-testimonial-card :testimonial="$testimonial" />
                @endforeach
            </div>
        </x-section>
    @endif

    @if ($posts->isNotEmpty())
        <x-section eyebrow="Content" title="Practical thinking for brands, schools, and growing teams.">
            <div class="grid gap-5 md:grid-cols-3">
                @foreach ($posts as $post)
                    <x-blog-card :post="$post" />
                @endforeach
            </div>
        </x-section>
    @endif

    <x-cta-section />

    <x-section id="contact" tone="cream" eyebrow="Contact" title="Tell us what you are trying to build.">
        <div class="grid gap-8 lg:grid-cols-[0.9fr_1.1fr]">
            <div>
                <p class="text-base leading-7 text-agency-gray">Share the project, campaign, website, or system you have in mind. We will respond with the clearest next step, whether that is a package, a quick call, or a smaller resource.</p>
                <div class="mt-6 grid gap-3 text-sm text-agency-gray">
                    <p><strong class="text-agency-dark">Best for:</strong> schools, small businesses, NGOs, and growing teams.</p>
                    <p><strong class="text-agency-dark">Expected response:</strong> within 1-2 business days.</p>
                </div>
            </div>
            <x-lead-form />
        </div>
    </x-section>
</x-layout>

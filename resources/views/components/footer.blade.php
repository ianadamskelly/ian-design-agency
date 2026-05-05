@php
    use App\Models\Setting;
    use App\Support\ContactLinks;

    $siteName = Setting::string('site.name', 'Ian Design Agency');
    $tagline = Setting::string('site.tagline', 'Professional branding, websites, content systems, and AI-powered workflows that support trust and enquiries.');
    $email = Setting::string('site.email', config('mail.from.address'));
    $phone = Setting::string('site.phone');
    $whatsapp = Setting::string('site.whatsapp');
    $serviceArea = Setting::string('site.service_area', 'Serving schools and businesses across the region.');
    $whatsappHref = ContactLinks::whatsappHref($whatsapp, 'Hello, I would like to talk about a project.');
    $emailHref = ContactLinks::emailHref($email);
    $phoneHref = ContactLinks::phoneHref($phone);
    $socialLinks = collect([
        'Facebook' => Setting::string('social.facebook'),
        'LinkedIn' => Setting::string('social.linkedin'),
        'TikTok' => Setting::string('social.tiktok'),
    ])->filter();
@endphp

<footer class="bg-agency-soft-black py-14 text-white">
    <div class="mx-auto grid max-w-[1200px] gap-10 px-4 sm:px-6 lg:grid-cols-[1.35fr_0.8fr_0.9fr_1fr] lg:px-8">
        <div>
            <a href="{{ route('home') }}" class="inline-flex rounded-2xl bg-white px-3 py-2" aria-label="{{ $siteName }} home">
                <img
                    src="{{ asset('images/site/ida-logo.png') }}"
                    alt="{{ $siteName }}"
                    class="h-10 w-auto"
                    loading="lazy"
                    decoding="async"
                >
            </a>
            <p class="mt-5 max-w-xl text-sm leading-7 text-white/70">{{ $tagline }}</p>
        </div>
        <div>
            <p class="text-sm font-bold uppercase tracking-normal text-agency-primary">Explore</p>
            <div class="mt-4 grid gap-3 text-sm text-white/75">
                <a href="{{ route('services.index') }}" class="hover:text-white">Explore Services</a>
                <a href="{{ route('packages.index') }}" class="hover:text-white">Compare Packages</a>
                <a href="{{ route('case-studies.index') }}" class="hover:text-white">View Work</a>
                <a href="{{ route('products.index') }}" class="hover:text-white">Shop Templates</a>
            </div>
        </div>
        <div>
            <p class="text-sm font-bold uppercase tracking-normal text-agency-primary">Resources</p>
            <div class="mt-4 grid gap-3 text-sm text-white/75">
                <a href="{{ route('resources.index') }}" class="hover:text-white">Download Resources</a>
                <a href="{{ route('blog.index') }}" class="hover:text-white">Read the Blog</a>
                <a href="{{ route('book-call.create') }}" class="hover:text-white">Book a Call</a>
                <a href="{{ route('contact.create') }}" class="hover:text-white">Request a Quote</a>
            </div>
        </div>
        <div>
            <p class="text-sm font-bold uppercase tracking-normal text-agency-primary">Contact</p>
            <div class="mt-4 grid gap-3 text-sm text-white/75">
                @if ($emailHref)
                    <a href="{{ $emailHref }}" class="hover:text-white">{{ $email }}</a>
                @endif
                @if ($phoneHref)
                    <a href="{{ $phoneHref }}" class="hover:text-white">{{ $phone }}</a>
                @endif
                @if ($whatsappHref)
                    <a href="{{ $whatsappHref }}" class="hover:text-white" target="_blank" rel="noopener">Chat with us on WhatsApp</a>
                @endif
                <span>{{ $serviceArea }}</span>
                @if ($socialLinks->isNotEmpty())
                    <div class="flex flex-wrap gap-3 pt-2">
                        @foreach ($socialLinks as $label => $url)
                            <a href="{{ $url }}" class="text-white/70 hover:text-white" target="_blank" rel="noopener">{{ $label }}</a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div class="mx-auto mt-10 flex max-w-[1200px] flex-col gap-3 border-t border-white/10 px-4 pt-6 text-xs text-white/55 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <p>&copy; {{ now()->year }} {{ $siteName }}. All rights reserved.</p>
        <div class="flex flex-wrap gap-4">
            <a href="{{ route('pages.show', 'privacy-policy') }}" class="hover:text-white">Privacy Policy</a>
            <a href="{{ route('pages.show', 'terms') }}" class="hover:text-white">Terms</a>
            <a href="{{ route('pages.show', 'refund-policy') }}" class="hover:text-white">Refund Policy</a>
            <!-- <a href="{{ url('/admin') }}" class="hover:text-white">Admin</a> -->
        </div>
    </div>
</footer>

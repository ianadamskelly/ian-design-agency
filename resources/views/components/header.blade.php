@php
    $announcement = \App\Models\Setting::string('site.announcement', 'Phase 2 portal is live: templates, courses, referrals, and AI tools are opening inside the client portal.');
    $announcementUrl = \App\Models\Setting::string('site.announcement_url', route('portal.login'));
    $whatsapp = \App\Models\Setting::string('site.whatsapp');
    $whatsappEnabled = filter_var(\App\Models\Setting::string('site.topbar_whatsapp_enabled', '1'), FILTER_VALIDATE_BOOLEAN);
    $whatsappLabel = \App\Models\Setting::string('site.topbar_whatsapp_label', 'WhatsApp');
    $whatsappHref = \App\Support\ContactLinks::whatsappHref($whatsapp, 'Hello, I would like to talk about a project.');
    $portalUrl = auth()->check() ? route('portal.dashboard') : route('portal.login');
    $aiToolsUrl = auth()->check() ? route('ai-tools.index') : route('portal.login');
    $accountGuestLabel = \App\Models\Setting::string('site.topbar_account_guest_label', 'Login');
    $accountPortalLabel = \App\Models\Setting::string('site.topbar_account_portal_label', 'Portal');
    $accountLogoutLabel = \App\Models\Setting::string('site.topbar_account_logout_label', 'Log out');
    $showLogoutAction = auth()->check() && request()->routeIs('portal.dashboard');

    $primaryLinks = [
        ['label' => 'Services', 'url' => route('services.index')],
        ['label' => 'Packages', 'url' => route('packages.index')],
        ['label' => 'Work', 'url' => route('case-studies.index')],
    ];

    $resourceLinks = [
        ['label' => 'Free Resources', 'url' => route('resources.index')],
        ['label' => 'Shop', 'url' => route('products.index')],
        ['label' => 'Templates', 'url' => route('templates.index')],
    ];

    $learnLinks = [
        ['label' => 'Blog', 'url' => route('blog.index')],
        ['label' => 'Courses', 'url' => route('courses.index')],
        ['label' => 'AI Tools', 'url' => $aiToolsUrl],
    ];

    $secondaryLinks = [
        ['label' => 'Contact', 'url' => route('contact.create')],
    ];
@endphp

<header class="sticky top-0 z-40 border-b border-white/10 bg-agency-dark/95 text-white backdrop-blur">
    <div class="border-b border-white/10 bg-white/5">
        <div class="mx-auto flex min-h-10 max-w-[1200px] flex-col gap-2 px-4 py-2 text-xs font-semibold text-white/75 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
            @if ($announcement)
                <a href="{{ $announcementUrl }}" class="max-w-3xl leading-relaxed text-white/85 transition hover:text-white">
                    {{ $announcement }}
                </a>
            @else
                <span></span>
            @endif

            <div class="flex flex-wrap items-center gap-x-4 gap-y-2">
                @if ($whatsappEnabled && $whatsappHref)
                    <a href="{{ $whatsappHref }}" target="_blank" rel="noopener" class="inline-flex items-center rounded-full p-1 transition hover:text-white" aria-label="{{ $whatsappLabel }}" title="{{ $whatsappLabel }}">
                        <svg class="size-4" viewBox="0 0 24 24" aria-hidden="true" fill="currentColor">
                            <path d="M20.5 3.5A11.7 11.7 0 0 0 12.2 0C5.7 0 .5 5.2.5 11.6c0 2 .5 3.9 1.5 5.6L.4 23.3l6.2-1.6a11.4 11.4 0 0 0 5.6 1.4c6.4 0 11.7-5.2 11.7-11.6 0-3.1-1.2-6-3.4-8Zm-8.3 17.6c-1.7 0-3.4-.5-4.9-1.4l-.4-.2-3.7 1 1-3.6-.2-.4a9.5 9.5 0 0 1-1.5-5C2.6 6.3 6.9 2 12.2 2c2.6 0 5 1 6.8 2.8a9.6 9.6 0 0 1 2.8 6.8c0 5.2-4.3 9.5-9.6 9.5Zm5.3-7.1c-.3-.1-1.7-.8-1.9-.9-.3-.1-.5-.1-.7.1-.2.3-.8.9-.9 1.1-.2.2-.3.2-.6.1-.3-.1-1.2-.4-2.3-1.4-.8-.8-1.4-1.7-1.6-2-.2-.3 0-.5.1-.6l.5-.6c.1-.2.2-.3.3-.5.1-.2.1-.4 0-.6 0-.1-.6-1.5-.9-2.1-.2-.5-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4-.3.3-1.1 1.1-1.1 2.6s1.1 3 1.3 3.2c.1.2 2.2 3.4 5.3 4.7.7.3 1.3.5 1.8.6.8.2 1.5.2 2 .1.6-.1 1.7-.7 1.9-1.3.2-.7.2-1.2.2-1.4-.1-.1-.3-.2-.6-.4Z" />
                        </svg>
                    </a>
                @endif
                @if ($showLogoutAction)
                    <form method="POST" action="{{ route('portal.logout') }}">
                        @csrf
                        <button type="submit" class="font-semibold transition hover:text-white">{{ $accountLogoutLabel }}</button>
                    </form>
                @else
                    <a href="{{ $portalUrl }}" class="transition hover:text-white">{{ auth()->check() ? $accountPortalLabel : $accountGuestLabel }}</a>
                @endif
            </div>
        </div>
    </div>

    <div class="mx-auto flex h-20 max-w-[1200px] items-center justify-between px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center rounded-2xl bg-white px-3 py-2" aria-label="Ian Design Agency home">
            <img
                src="{{ asset('images/site/ida-logo.png') }}"
                alt="Ian Design Agency"
                class="h-9 w-auto"
                loading="eager"
                decoding="async"
            >
        </a>

        <nav class="hidden items-center gap-7 lg:flex" aria-label="Primary navigation">
            @foreach ($primaryLinks as $link)
                <a class="text-sm font-semibold text-white/75 transition hover:text-white" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
            @endforeach

            <details class="group relative">
                <summary class="flex cursor-pointer list-none items-center gap-1 text-sm font-semibold text-white/75 outline-none transition hover:text-white marker:hidden focus:text-white">
                    Resources
                    <span class="text-[10px] leading-none transition group-open:rotate-180">v</span>
                </summary>
                <div class="absolute left-1/2 top-full mt-4 w-52 -translate-x-1/2 rounded-xl border border-agency-border bg-white p-2 text-agency-dark shadow-agency-card">
                    @foreach ($resourceLinks as $link)
                        <a class="block rounded-lg px-3 py-2.5 text-sm font-semibold transition hover:bg-agency-cream" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
                    @endforeach
                </div>
            </details>

            <details class="group relative">
                <summary class="flex cursor-pointer list-none items-center gap-1 text-sm font-semibold text-white/75 outline-none transition hover:text-white marker:hidden focus:text-white">
                    Learn
                    <span class="text-[10px] leading-none transition group-open:rotate-180">v</span>
                </summary>
                <div class="absolute left-1/2 top-full mt-4 w-52 -translate-x-1/2 rounded-xl border border-agency-border bg-white p-2 text-agency-dark shadow-agency-card">
                    @foreach ($learnLinks as $link)
                        <a class="block rounded-lg px-3 py-2.5 text-sm font-semibold transition hover:bg-agency-cream" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
                    @endforeach
                </div>
            </details>

            @foreach ($secondaryLinks as $link)
                <a class="text-sm font-semibold text-white/75 transition hover:text-white" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
            @endforeach
        </nav>

        <div class="hidden items-center gap-3 lg:flex">
            <x-button :href="route('book-call.create')">Book a Call</x-button>
        </div>

        <details class="relative lg:hidden">
            <summary class="list-none rounded-xl border border-white/15 px-4 py-2 text-sm font-bold outline-none marker:hidden focus:ring-2 focus:ring-agency-primary focus:ring-offset-2 focus:ring-offset-agency-dark">Menu</summary>
            <div class="absolute right-0 mt-3 max-h-[calc(100vh-8rem)] w-72 overflow-y-auto rounded-2xl border border-agency-border bg-white p-4 text-agency-dark shadow-agency-card">
                @foreach ($primaryLinks as $link)
                    <a class="block rounded-xl px-3 py-3 text-sm font-semibold hover:bg-agency-cream" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
                @endforeach

                <p class="mt-3 px-3 text-xs font-black uppercase tracking-[0.16em] text-agency-gray">Resources</p>
                @foreach ($resourceLinks as $link)
                    <a class="block rounded-xl px-3 py-3 text-sm font-semibold hover:bg-agency-cream" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
                @endforeach

                <p class="mt-3 px-3 text-xs font-black uppercase tracking-[0.16em] text-agency-gray">Learn</p>
                @foreach ($learnLinks as $link)
                    <a class="block rounded-xl px-3 py-3 text-sm font-semibold hover:bg-agency-cream" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
                @endforeach

                @foreach ($secondaryLinks as $link)
                    <a class="block rounded-xl px-3 py-3 text-sm font-semibold hover:bg-agency-cream" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
                @endforeach

                @if ($whatsappEnabled && $whatsappHref)
                    <a class="flex items-center gap-2 rounded-xl px-3 py-3 text-sm font-semibold hover:bg-agency-cream" href="{{ $whatsappHref }}" target="_blank" rel="noopener">
                        <span aria-hidden="true">WA</span>
                        <span>{{ $whatsappLabel }}</span>
                    </a>
                @endif

                @if ($showLogoutAction)
                    <form method="POST" action="{{ route('portal.logout') }}">
                        @csrf
                        <button type="submit" class="block w-full rounded-xl px-3 py-3 text-left text-sm font-semibold hover:bg-agency-cream">{{ $accountLogoutLabel }}</button>
                    </form>
                @else
                    <a class="block rounded-xl px-3 py-3 text-sm font-semibold hover:bg-agency-cream" href="{{ $portalUrl }}">{{ auth()->check() ? $accountPortalLabel : $accountGuestLabel }}</a>
                @endif
                <x-button :href="route('book-call.create')" class="mt-3 w-full">Book a Call</x-button>
            </div>
        </details>
    </div>
</header>

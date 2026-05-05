<x-layout
    title="Client Portal | Ian Design Agency"
    description="Your Ian Design Agency client portal for orders, downloads, and project updates."
>
    <section class="bg-agency-dark py-12 text-white sm:py-16">
        <div class="mx-auto flex max-w-[1200px] flex-col gap-6 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-5 lg:flex-row lg:items-end">
                <div>
                    <p class="mb-3 text-sm font-bold uppercase tracking-[0.16em] text-agency-primary">Client Portal</p>
                    <h1 class="text-4xl font-black leading-tight sm:text-5xl">Welcome, {{ $customer->name }}</h1>
                    <p class="mt-4 max-w-3xl text-lg leading-8 text-white/70">
                        Your current hub for orders, secure downloads, free resources, project updates, courses, referrals, and saved AI outputs.
                    </p>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                    <p class="text-sm font-semibold text-white/60">Orders</p>
                    <p class="mt-2 text-3xl font-black">{{ $orderCount }}</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                    <p class="text-sm font-semibold text-white/60">Available Downloads</p>
                    <p class="mt-2 text-3xl font-black">{{ $downloadCount }}</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                    <p class="text-sm font-semibold text-white/60">Projects</p>
                    <p class="mt-2 text-3xl font-black">{{ $projectCount }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-white py-12 sm:py-16">
        <div class="mx-auto grid max-w-[1200px] gap-8 px-4 sm:px-6 lg:grid-cols-[1.1fr_0.9fr] lg:px-8">
            <div class="space-y-8">
                <x-card>
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <h2 class="text-2xl font-black text-agency-dark">Recent activity</h2>
                            <p class="mt-1 text-sm text-agency-gray">A timeline of your latest portal, project, order, download, learning, referral, and AI tool activity.</p>
                        </div>
                        <x-button :href="route('resources.index')" variant="secondary">Get resources</x-button>
                    </div>

                    <div class="mt-6 divide-y divide-agency-border">
                        @forelse ($recentActivities as $activity)
                            <div class="py-4 first:pt-0 last:pb-0">
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                    <div>
                                        <p class="text-xs font-black uppercase tracking-normal text-agency-primary">{{ $activity['type'] }}</p>
                                        <p class="mt-1 font-black text-agency-dark">{{ $activity['title'] }}</p>
                                        <p class="mt-1 text-sm leading-6 text-agency-gray">{{ $activity['description'] }}</p>
                                    </div>
                                    <div class="shrink-0 text-left sm:text-right">
                                        <p class="text-xs font-bold uppercase text-agency-gray">{{ $activity['timestamp']->format('M j, Y') }}</p>
                                        @if ($activity['url'])
                                            <a href="{{ $activity['url'] }}" class="mt-2 inline-flex text-sm font-bold text-agency-primary hover:text-[#e45500]" @if ($activity['external']) target="_blank" rel="noopener" @endif>
                                                Open
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="rounded-2xl bg-agency-cream p-5 text-sm font-semibold text-agency-gray">
                                Your activity timeline will update as you start projects, make orders, download files, use AI tools, or complete lessons.
                            </p>
                        @endforelse
                    </div>
                </x-card>

                <x-card>
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h2 class="text-2xl font-black text-agency-dark">Orders</h2>
                            <p class="mt-1 text-sm text-agency-gray">Recent product purchases and payment status.</p>
                        </div>
                    </div>

                    <div class="mt-6 divide-y divide-agency-border">
                        @forelse ($orders as $order)
                            <div class="py-5 first:pt-0 last:pb-0">
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                    <div>
                                        <p class="font-black text-agency-dark">{{ $order->order_number }}</p>
                                        <p class="mt-1 text-sm text-agency-gray">
                                            {{ $order->items->pluck('title')->filter()->join(', ') ?: 'Digital product order' }}
                                        </p>
                                    </div>
                                    <div class="text-left sm:text-right">
                                        <p class="font-black text-agency-dark">{{ $order->currency }} {{ number_format((float) $order->total, 2) }}</p>
                                        <p class="mt-1 text-sm font-bold uppercase text-agency-primary">{{ str($order->payment_status)->headline() }}</p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="rounded-2xl bg-agency-cream p-5 text-sm font-semibold text-agency-gray">
                                Your orders will appear here after you buy a template, course, or resource.
                            </p>
                        @endforelse
                    </div>
                </x-card>

                <x-card>
                    <h2 class="text-2xl font-black text-agency-dark">Projects</h2>
                    <p class="mt-1 text-sm text-agency-gray">A lightweight view of current and completed client work.</p>

                    <div class="mt-6 divide-y divide-agency-border">
                        @forelse ($projects as $project)
                            <div class="py-5 first:pt-0 last:pb-0">
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                    <div>
                                        <p class="font-black text-agency-dark">{{ $project->title }}</p>
                                        <p class="mt-1 text-sm text-agency-gray">
                                            {{ $project->project_type ? str($project->project_type)->headline() : 'Client project' }}
                                            @if ($project->due_at)
                                                · Due {{ $project->due_at->format('M j, Y') }}
                                            @endif
                                        </p>
                                    </div>
                                    <span class="inline-flex w-fit rounded-full bg-agency-cream px-3 py-1 text-xs font-black uppercase text-agency-dark">
                                        {{ str($project->status)->headline() }}
                                    </span>
                                </div>

                                @if ($project->delivery_link)
                                    <a href="{{ $project->delivery_link }}" class="mt-3 inline-flex text-sm font-bold text-agency-primary hover:text-[#e45500]" target="_blank" rel="noopener">
                                        Open delivery link
                                    </a>
                                @endif
                            </div>
                        @empty
                            <p class="rounded-2xl bg-agency-cream p-5 text-sm font-semibold text-agency-gray">
                                Project updates will appear here when your client work is connected to this account.
                            </p>
                        @endforelse
                    </div>
                </x-card>

                <x-card>
                    <h2 class="text-2xl font-black text-agency-dark">Share your experience</h2>
                    <p class="mt-1 text-sm text-agency-gray">Your feedback appears in your portal immediately. Admin can later choose whether to feature it publicly.</p>

                    @if (session('testimonial_status'))
                        <p class="mt-5 rounded-2xl bg-green-100 p-4 text-sm font-bold text-green-800">{{ session('testimonial_status') }}</p>
                    @endif

                    <form method="POST" action="{{ route('portal.testimonials.store') }}" class="mt-6 grid gap-5">
                        @csrf

                        <label class="grid gap-2 text-sm font-bold text-agency-dark">
                            Related project
                            <select name="project_id" class="rounded-xl border border-agency-border bg-white px-4 py-3 text-sm outline-none focus:border-agency-primary focus:ring-2 focus:ring-agency-primary/20">
                                <option value="">General feedback</option>
                                @foreach ($projects as $project)
                                    <option value="{{ $project->id }}" @selected(old('project_id') == $project->id)>{{ $project->title }}</option>
                                @endforeach
                            </select>
                            @error('project_id')
                                <span class="text-xs font-semibold text-red-700">{{ $message }}</span>
                            @enderror
                        </label>

                        <label class="grid gap-2 text-sm font-bold text-agency-dark">
                            Rating
                            <select name="rating" required class="rounded-xl border border-agency-border bg-white px-4 py-3 text-sm outline-none focus:border-agency-primary focus:ring-2 focus:ring-agency-primary/20">
                                <option value="">Choose rating</option>
                                @for ($rating = 5; $rating >= 1; $rating--)
                                    <option value="{{ $rating }}" @selected(old('rating') == $rating)>{{ $rating }} / 5</option>
                                @endfor
                            </select>
                            @error('rating')
                                <span class="text-xs font-semibold text-red-700">{{ $message }}</span>
                            @enderror
                        </label>

                        <label class="grid gap-2 text-sm font-bold text-agency-dark">
                            Feedback
                            <textarea name="quote" rows="5" required class="rounded-xl border border-agency-border bg-white px-4 py-3 text-sm outline-none focus:border-agency-primary focus:ring-2 focus:ring-agency-primary/20">{{ old('quote') }}</textarea>
                            @error('quote')
                                <span class="text-xs font-semibold text-red-700">{{ $message }}</span>
                            @enderror
                        </label>

                        <x-button type="submit">Submit feedback</x-button>
                    </form>

                    <div class="mt-8 space-y-4">
                        @forelse ($testimonials as $testimonial)
                            <div class="rounded-2xl border border-agency-border p-4">
                                <p class="text-sm font-black text-agency-primary">{{ $testimonial->rating }}/5</p>
                                <p class="mt-2 text-sm leading-6 text-agency-gray">"{{ $testimonial->quote }}"</p>
                                <p class="mt-3 text-xs font-bold uppercase text-agency-gray">
                                    {{ $testimonial->project?->title ?: $testimonial->product?->title ?: 'General feedback' }}
                                </p>
                            </div>
                        @empty
                            <p class="rounded-2xl bg-agency-cream p-5 text-sm font-semibold text-agency-gray">
                                Your submitted feedback will appear here.
                            </p>
                        @endforelse
                    </div>
                </x-card>
            </div>

            <aside class="space-y-8">
                <x-card>
                    <h2 class="text-2xl font-black text-agency-dark">Downloads</h2>
                    <p class="mt-1 text-sm text-agency-gray">Paid files that are currently available to this account.</p>

                    <div class="mt-6 space-y-4">
                        @forelse ($downloads as $download)
                            <div class="rounded-2xl border border-agency-border p-4">
                                <p class="font-black text-agency-dark">{{ $download->productFile?->product?->title ?: $download->productFile?->file_name }}</p>
                                <p class="mt-1 text-sm text-agency-gray">
                                    {{ $download->productFile?->file_name }}
                                    @if ($download->expires_at)
                                        · Expires {{ $download->expires_at->format('M j, Y') }}
                                    @endif
                                </p>
                                <x-button :href="route('downloads.show', $download->token)" class="mt-4 w-full" label="portal_download">Download</x-button>
                            </div>
                        @empty
                            <p class="rounded-2xl bg-agency-cream p-5 text-sm font-semibold text-agency-gray">
                                Paid download links will appear here after payment is confirmed.
                            </p>
                        @endforelse
                    </div>
                </x-card>

                <x-card>
                    <h2 class="text-2xl font-black text-agency-dark">Free resources</h2>
                    <p class="mt-1 text-sm text-agency-gray">Resource requests and download pages connected to your portal email.</p>

                    <div class="mt-6 space-y-4">
                        @forelse ($resourceDownloads as $resourceDownload)
                            <div class="rounded-2xl border border-agency-border p-4">
                                <p class="font-black text-agency-dark">{{ $resourceDownload->freeResource?->title ?: 'Free resource' }}</p>
                                <p class="mt-1 text-sm text-agency-gray">
                                    Requested {{ $resourceDownload->created_at->format('M j, Y') }}
                                    @if ($resourceDownload->downloaded_at)
                                        · Downloaded {{ $resourceDownload->downloaded_at->format('M j, Y') }}
                                    @endif
                                </p>
                                <x-button :href="route('resources.delivery', $resourceDownload)" variant="dark" class="mt-4 w-full">Open resource</x-button>
                            </div>
                        @empty
                            <p class="rounded-2xl bg-agency-cream p-5 text-sm font-semibold text-agency-gray">
                                Free resources you request while using this email will appear here.
                            </p>
                        @endforelse
                    </div>

                    <x-button :href="route('resources.index')" variant="dark" class="mt-5 w-full">Browse resources</x-button>
                </x-card>

                <x-card>
                    <h2 class="text-2xl font-black text-agency-dark">Membership</h2>
                    <p class="mt-1 text-sm text-agency-gray">Manual member access grants attached to this account.</p>

                    <div class="mt-6 space-y-4">
                        @forelse ($memberships as $membership)
                            <div class="rounded-2xl border border-agency-border p-4">
                                <p class="font-black text-agency-dark">{{ $membership->plan?->name ?: 'Membership' }}</p>
                                <p class="mt-1 text-sm text-agency-gray">
                                    {{ str($membership->status)->headline() }}
                                    @if ($membership->ends_at)
                                        · Ends {{ $membership->ends_at->format('M j, Y') }}
                                    @endif
                                </p>
                            </div>
                        @empty
                            <p class="rounded-2xl bg-agency-cream p-5 text-sm font-semibold text-agency-gray">
                                Member access will appear here when it is granted by admin.
                            </p>
                        @endforelse
                    </div>

                    <x-button :href="route('templates.index')" variant="dark" class="mt-5 w-full">Browse templates</x-button>
                </x-card>

                <x-card>
                    <h2 class="text-2xl font-black text-agency-dark">Courses</h2>
                    <p class="mt-1 text-sm text-agency-gray">Courses you have started from the learning area.</p>

                    <div class="mt-6 space-y-4">
                        @forelse ($courseEnrollments as $enrollment)
                            <div class="rounded-2xl border border-agency-border p-4">
                                <p class="font-black text-agency-dark">{{ $enrollment->course?->title ?: 'Course' }}</p>
                                <p class="mt-1 text-sm text-agency-gray">{{ str($enrollment->status)->headline() }}</p>
                                @if ($enrollment->course)
                                    <x-button :href="route('courses.show', $enrollment->course)" variant="dark" class="mt-4 w-full">Continue course</x-button>
                                @endif
                            </div>
                        @empty
                            <p class="rounded-2xl bg-agency-cream p-5 text-sm font-semibold text-agency-gray">
                                Started courses will appear here.
                            </p>
                        @endforelse
                    </div>

                    <x-button :href="route('courses.index')" variant="dark" class="mt-5 w-full">Browse courses</x-button>
                </x-card>

                <x-card>
                    <h2 class="text-2xl font-black text-agency-dark">Referrals</h2>
                    <p class="mt-1 text-sm text-agency-gray">Share your link. When a referred client buys, both accounts can receive a discount reward for a future purchase.</p>

                    <div class="mt-5 rounded-2xl bg-agency-cream p-4">
                        <p class="text-xs font-black uppercase text-agency-gray">Your referral link</p>
                        <p class="mt-2 break-all text-sm font-bold text-agency-dark">{{ route('referrals.track', $referralProfile->code) }}</p>
                        <p class="mt-2 text-sm text-agency-gray">Code: <strong class="text-agency-dark">{{ $referralProfile->code }}</strong></p>
                    </div>

                    <div class="mt-6 space-y-4">
                        @forelse ($referralRewards as $reward)
                            <div class="rounded-2xl border border-agency-border p-4">
                                <p class="font-black text-agency-dark">{{ $reward->discount_percent }}% {{ str($reward->beneficiary_type)->headline() }} reward</p>
                                <p class="mt-1 text-sm text-agency-gray">
                                    {{ str($reward->status)->headline() }}
                                    @if ($reward->sourceOrder)
                                        · {{ $reward->sourceOrder->order_number }}
                                    @endif
                                </p>
                            </div>
                        @empty
                            <p class="rounded-2xl bg-agency-cream p-5 text-sm font-semibold text-agency-gray">
                                Referral rewards will appear here after a referred customer completes a paid order.
                            </p>
                        @endforelse
                    </div>
                </x-card>

                <x-card>
                    <h2 class="text-2xl font-black text-agency-dark">AI tools</h2>
                    <p class="mt-1 text-sm text-agency-gray">Generate saved drafts for brand briefs, content ideas, campaign planning, and related workflows.</p>
                    <x-button :href="route('ai-tools.index')" variant="dark" class="mt-5 w-full">Open AI tools</x-button>
                </x-card>

                <x-card class="bg-agency-cream">
                    <h2 class="text-2xl font-black text-agency-dark">Next in Phase 2</h2>
                    <p class="mt-3 text-sm leading-6 text-agency-gray">
                        Membership resources, template collections, courses, referrals, and AI tools will build on this portal foundation.
                    </p>
                    <x-button :href="route('contact.create')" variant="dark" class="mt-5 w-full">Request support</x-button>
                </x-card>
            </aside>
        </div>
    </section>
</x-layout>

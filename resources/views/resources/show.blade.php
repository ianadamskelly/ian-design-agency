<x-layout
    :title="$resource->seo_title ?: $resource->title"
    :description="$resource->seo_description ?: $resource->description"
>
    <section class="bg-agency-dark py-20 text-white sm:py-24">
        <div class="mx-auto grid max-w-[1200px] items-center gap-10 px-4 sm:px-6 lg:grid-cols-[1fr_0.8fr] lg:px-8">
            <div>
                <p class="mb-4 text-sm font-bold uppercase tracking-normal text-agency-primary">{{ $resource->resource_type }}</p>
                <h1 class="text-4xl font-extrabold leading-tight sm:text-5xl">{{ $resource->title }}</h1>
                <p class="mt-5 text-lg leading-8 text-white/75">{{ $resource->description }}</p>
            </div>
            <form method="post" action="{{ route('resources.download', $resource) }}" data-event="resource_download" data-label="{{ str($resource->title)->slug('_') }}" class="rounded-[20px] border border-agency-border bg-white p-6 text-agency-dark shadow-agency-card">
                @csrf
                <x-honeypot />
                <h2 class="font-heading text-2xl font-extrabold">Get the resource</h2>
                <p class="mt-2 text-sm leading-6 text-agency-gray">
                    @auth
                        We will send the download link to your portal email and open the download page next.
                    @else
                        Enter your details and we will record your download request.
                    @endauth
                </p>
                <div class="mt-5 grid gap-4">
                    <x-input label="Name" name="name" value="{{ old('name', $portalCustomer?->name) }}" required />
                    <x-input label="Email" name="email" type="email" value="{{ old('email', $portalCustomer?->email) }}" required />
                    <x-input label="WhatsApp" name="phone" value="{{ old('phone', $portalCustomer?->phone) }}" />
                    <label class="flex gap-3 rounded-2xl border border-agency-border bg-agency-cream p-4 text-sm leading-6 text-agency-gray">
                        <input type="checkbox" name="newsletter_opt_in" value="1" class="mt-1 rounded border-agency-border text-agency-primary" @checked(old('newsletter_opt_in'))>
                        <span>Send me occasional practical emails about branding, websites, school marketing, and useful resources.</span>
                    </label>
                </div>
                @if ($errors->any())
                    <div class="mt-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">Please check your details and try again.</div>
                @endif
                <x-button type="submit" class="mt-5 w-full">Download Resource</x-button>
            </form>
        </div>
    </section>

    <x-section tone="cream" title="Best next step">
        <div class="grid gap-5 md:grid-cols-2">
            @if ($resource->relatedService)
                <x-service-card :service="$resource->relatedService" />
            @endif
            @if ($resource->relatedPackage)
                <x-package-card :package="$resource->relatedPackage" />
            @endif
            @if (! $resource->relatedService && ! $resource->relatedPackage)
                <x-card>
                    <h2 class="font-heading text-2xl font-extrabold">Use it as a starting point</h2>
                    <p class="mt-3 leading-7 text-agency-gray">This resource helps clarify what is missing. When you are ready, a focused strategy call can turn the insight into a practical plan.</p>
                </x-card>
            @endif
        </div>
    </x-section>
</x-layout>

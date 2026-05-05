<x-layout title="Download {{ $resource->title }}">
    <section class="bg-agency-dark py-20 text-white sm:py-24">
        <div class="mx-auto max-w-[900px] px-4 sm:px-6 lg:px-8">
            <p class="mb-4 text-sm font-bold uppercase tracking-normal text-agency-primary">Resource ready</p>
            <h1 class="text-4xl font-extrabold leading-tight sm:text-5xl">{{ $resource->title }}</h1>
            <p class="mt-5 text-lg leading-8 text-white/75">
                {{ session('status') ?: ($fileAvailable ? 'Your resource request has been received. Use the link below to download it.' : 'Your resource request has been received. The final file is not uploaded yet, so we will follow up when it is ready.') }}
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                @if ($fileAvailable)
                    <x-button href="{{ route('resources.file', $download) }}" data-event="resource_file_download" data-label="{{ str($resource->title)->slug('_') }}">Download File</x-button>
                @else
                    <x-button href="{{ route('book-call.create') }}">Book a Call</x-button>
                @endif
                <x-button href="{{ route('resources.show', $resource) }}" variant="secondary">Back to Resource</x-button>
            </div>
        </div>
    </section>

    <x-section tone="cream" title="Use this as a starting point">
        <div class="grid gap-5 md:grid-cols-2">
            @if ($resource->relatedService)
                <x-service-card :service="$resource->relatedService" />
            @endif
            @if ($resource->relatedPackage)
                <x-package-card :package="$resource->relatedPackage" />
            @endif
            @if (! $resource->relatedService && ! $resource->relatedPackage)
                <x-card>
                    <h2 class="font-heading text-2xl font-extrabold">Need help applying it?</h2>
                    <p class="mt-3 leading-7 text-agency-gray">A resource can show the gaps. A focused strategy call can turn those gaps into a practical plan.</p>
                    <x-button href="{{ route('book-call.create') }}" class="mt-5">Book a Call</x-button>
                </x-card>
            @endif
        </div>
    </x-section>
</x-layout>
